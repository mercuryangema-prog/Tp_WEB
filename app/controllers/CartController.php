<?php

require_once ROOT_PATH . 'app/models/ProductModel.php';
require_once ROOT_PATH . 'app/models/OrderModel.php';
require_once ROOT_PATH . 'config/Database.php';

class CartController
{
    private $productModel;
    private $orderModel;
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->productModel = new ProductModel($this->db);
        $this->orderModel = new OrderModel($this->db);

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    public function view()
    {
        ob_start();
        require_once ROOT_PATH . 'views/panier.php';
        $content = ob_get_clean();
        require_once ROOT_PATH . 'views/template.php';
    }

    public function checkout()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?controller=user&action=login&msg=' . urlencode('Vous devez être connecté pour commander.'));
            exit;
        }

        if (empty($_SESSION['cart'])) {
            header('Location: index.php?controller=cart&action=view&msg=' . urlencode('Votre panier est vide.'));
            exit;
        }

        $userId = $_SESSION['user']['id'];
        $cart = $_SESSION['cart'];

        $orderId = $this->orderModel->createOrderFromCart($userId, $cart);

        if ($orderId) {
            $_SESSION['cart'] = [];
            header('Location: index.php?controller=user&action=history&msg=' . urlencode('Commande validée avec succès !'));
            exit;
        } else {
            header('Location: index.php?controller=cart&action=view&msg=' . urlencode('Erreur lors de la validation de la commande.'));
            exit;
        }
    }


    public function add()
    {
        $id = isset($_POST['id']) ? (int)$_POST['id'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0);
        $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

        if ($id <= 0 || $quantity <= 0) {
            header('Location: index.php?controller=product&action=catalogue&msg=' . urlencode('Quantité ou ID de produit invalide.'));
            exit;
        }

        $product = $this->productModel->readOne($id);

        if ($product) {
            if (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]['quantity'] += $quantity;
            } else {
                $_SESSION['cart'][$id] = [
                    'name' => $product['nom'],
                    'price' => $product['prix'],
                    'quantity' => $quantity,
                    'stock' => $product['stock']
                ];
            }
            header('Location: index.php?controller=cart&action=view&msg=' . urlencode('Produit ajouté au panier !'));
            exit;
        }
        header('Location: index.php?controller=product&action=catalogue&msg=' . urlencode('Produit non trouvé.'));
        exit;
    }

    public function remove()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
            header('Location: index.php?controller=cart&action=view&msg=' . urlencode('Produit retiré du panier.'));
            exit;
        }
        header('Location: index.php?controller=cart&action=view');
        exit;
    }
}
