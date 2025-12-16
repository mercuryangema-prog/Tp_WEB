<?php
// /app/models/OrderModel.php

require_once ROOT_PATH . 'config/Database.php';

class OrderModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getOrderHistoryByUserId($userId) {
        $query = "
            SELECT 
                c.id AS commande_id,
                c.date_commande,
                c.statut,
                c.total_commande,
                lc.quantite,
                lc.prix_unitaire,
                p.nom AS nom_produit
            FROM 
                Commandes c
            JOIN 
                Lignes_Commande lc ON c.id = lc.id_commande
            JOIN 
                Produits p ON lc.id_produit = p.id
            WHERE 
                c.id_utilisateur = :userId
            ORDER BY 
                c.date_commande DESC, c.id DESC
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        $stmt->execute();
        
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $history = [];
        foreach ($results as $row) {
            $commandeId = $row['commande_id'];
            
            if (!isset($history[$commandeId])) {
                $history[$commandeId] = [
                    'id' => $commandeId,
                    'date' => $row['date_commande'],
                    'statut' => $row['statut'],
                    'total' => $row['total_commande'],
                    'articles' => []
                ];
            }
            
            $history[$commandeId]['articles'][] = [
                'nom' => $row['nom_produit'],
                'quantite' => $row['quantite'],
                'prix_unitaire' => $row['prix_unitaire']
            ];
        }
        
        return $history;
    }

    public function createOrderFromCart($userId, $cart) {
        $this->conn->beginTransaction();
        
        try {
            $total = 0;
            foreach ($cart as $item) {
                $total += (float)$item['price'] * (int)$item['quantity'];
            }
            
            $statut_initial = 'En cours de traitement';
            $query_order = "INSERT INTO Commandes (id_utilisateur, date_commande, total_commande, statut) 
                            VALUES (:userId, NOW(), :total, :statut)";
            
            $stmt_order = $this->conn->prepare($query_order);
            $stmt_order->bindParam(':userId', $userId, PDO::PARAM_INT);
            $stmt_order->bindParam(':total', $total);
            $stmt_order->bindParam(':statut', $statut_initial);
            
            if (!$stmt_order->execute()) {
                throw new Exception("Erreur d'insertion de la commande principale.");
            }
            
            $orderId = $this->conn->lastInsertId();
            
            $query_line = "INSERT INTO Lignes_Commande (id_commande, id_produit, quantite, prix_unitaire) 
                           VALUES (:orderId, :productId, :quantity, :price)";
            $stmt_line = $this->conn->prepare($query_line);
            
            foreach ($cart as $productId => $item) {
                $stmt_line->bindParam(':orderId', $orderId, PDO::PARAM_INT);
                $stmt_line->bindParam(':productId', $productId, PDO::PARAM_INT);
                $stmt_line->bindParam(':quantity', $item['quantity'], PDO::PARAM_INT);
                $stmt_line->bindParam(':price', $item['price']);
                
                if (!$stmt_line->execute()) {
                    throw new Exception("Erreur d'insertion d'une ligne de commande.");
                }
            }

            $this->conn->commit();
            
            return $orderId;

        } catch (Exception $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            error_log("Erreur de transaction de commande : " . $e->getMessage());
            return false;
        }
    }
}