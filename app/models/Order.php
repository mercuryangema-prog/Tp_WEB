<?php
// /app/models/Order.php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/Product.php';

class OrderModel
{
    private $conn;
    private $table = 'orders';
    private $itemsTable = 'order_items';
    private $productModel;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->productModel = new ProductModel();
    }

    public function createOrder($userId, $cartItems)
    {
        try {
            $this->conn->beginTransaction();

            $total = 0;
            $orderItems = [];

            foreach ($cartItems as $productId => $quantity) {
                $product = $this->productModel->getProductById($productId);

                if (!$product) {
                    throw new Exception("Produit {$productId} introuvable");
                }

                if ($product['stock'] < $quantity) {
                    throw new Exception("Stock insuffisant pour {$product['name']}");
                }

                $orderItems[] = [
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'price' => $product['price']
                ];

                $total += $product['price'] * $quantity;
            }

            $query = "INSERT INTO {$this->table} (user_id, total, status) 
                      VALUES (:user_id, :total, 'en cours')";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_id', $userId);
            $stmt->bindParam(':total', $total);
            $stmt->execute();

            $orderId = $this->conn->lastInsertId();

            $itemQuery = "INSERT INTO {$this->itemsTable} (order_id, product_id, quantity, price) 
                          VALUES (:order_id, :product_id, :quantity, :price)";
            $itemStmt = $this->conn->prepare($itemQuery);

            foreach ($orderItems as $item) {
                $itemStmt->bindParam(':order_id', $orderId);
                $itemStmt->bindParam(':product_id', $item['product_id']);
                $itemStmt->bindParam(':quantity', $item['quantity']);
                $itemStmt->bindParam(':price', $item['price']);
                $itemStmt->execute();

                $this->productModel->updateStock($item['product_id'], -$item['quantity']);
            }

            $this->conn->commit();

            return $orderId;
        } catch (Exception $e) {
            $this->conn->rollBack();
            error_log("Erreur création commande: " . $e->getMessage());
            return false;
        }
    }
    public function getOrderById($orderId)
    {
        $query = "SELECT o.*, u.name as user_name, u.email as user_email
                  FROM {$this->table} o
                  INNER JOIN users u ON o.user_id = u.id
                  WHERE o.id = :id LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $orderId);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $order = $stmt->fetch();

            // Récupérer les articles de la commande
            $order['items'] = $this->getOrderItems($orderId);

            return $order;
        }

        return null;
    }

    /**
     * Récupère les articles d'une commande
     */
    public function getOrderItems($orderId)
    {
        $query = "SELECT oi.*, p.name as product_name, p.description as product_description
                  FROM {$this->itemsTable} oi
                  INNER JOIN products p ON oi.product_id = p.id
                  WHERE oi.order_id = :order_id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':order_id', $orderId);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Récupère toutes les commandes d'un utilisateur
     */
    public function getOrdersByUserId($userId)
    {
        $query = "SELECT * FROM {$this->table} 
                  WHERE user_id = :user_id 
                  ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();

        $orders = $stmt->fetchAll();

        // Ajouter les articles pour chaque commande
        foreach ($orders as &$order) {
            $order['items'] = $this->getOrderItems($order['id']);
        }

        return $orders;
    }

    /**
     * Met à jour le statut d'une commande
     */
    public function updateOrderStatus($orderId, $status)
    {
        $validStatuses = ['en cours', 'confirmé', 'expédié', 'livré', 'annulé'];

        if (!in_array($status, $validStatuses)) {
            return false;
        }

        $query = "UPDATE {$this->table} SET status = :status WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $orderId);
        $stmt->bindParam(':status', $status);

        return $stmt->execute();
    }

    /**
     * Récupère toutes les commandes
     */
    public function getAllOrders()
    {
        $query = "SELECT o.*, u.name as user_name, u.email as user_email
                  FROM {$this->table} o
                  INNER JOIN users u ON o.user_id = u.id
                  ORDER BY o.created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Annule une commande et restaure les stocks
     */
    public function cancelOrder($orderId)
    {
        try {
            $this->conn->beginTransaction();

            // Récupérer les articles de la commande
            $items = $this->getOrderItems($orderId);

            // Restaurer les stocks
            foreach ($items as $item) {
                $this->productModel->updateStock($item['product_id'], $item['quantity']);
            }

            // Mettre à jour le statut
            $this->updateOrderStatus($orderId, 'annulé');

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            error_log("Erreur annulation commande: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Récupère les statistiques des commandes
     */
    public function getOrderStats()
    {
        $query = "SELECT 
                    COUNT(*) as total_orders,
                    SUM(CASE WHEN status != 'annulé' THEN total ELSE 0 END) as total_revenue,
                    AVG(CASE WHEN status != 'annulé' THEN total ELSE NULL END) as average_order
                  FROM {$this->table}";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetch();
    }
}
