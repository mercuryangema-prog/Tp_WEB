<?php
// /app/controllers/CartController.php

require_once ROOT_PATH . 'app/models/ProductModel.php';
require_once ROOT_PATH . 'config/Database.php';

class CartController {
    private $productModel;

    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->productModel = new ProductModel($db);
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    public function view() {
        ob_start();
        require_once ROOT_PATH . 'views/panier.php';
        $content = ob_get_clean();

        require_once ROOT_PATH . 'views/template.php';
    }

    public function add() {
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

    public function remove() {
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