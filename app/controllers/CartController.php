<?php

require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Order.php';

class CartController {
    private $productModel;
    private $orderModel;

    public function __construct() {
        $this->productModel = new ProductModel();
        $this->orderModel = new OrderModel();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    public function viewCart() {
        $cartItems = [];
        $total = 0;

        foreach ($_SESSION['cart'] as $productId => $quantity) {
            $product = $this->productModel->getProductById($productId);
            if ($product) {
                $product['quantity'] = $quantity;
                $product['subtotal'] = $product['price'] * $quantity;
                $total += $product['subtotal'];
                $cartItems[] = $product;
            }
        }

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/cart.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    public function addToCart() {
        if (isset($_GET['id'])) {
            $productId = (int)$_GET['id'];
            
            if (isset($_SESSION['cart'][$productId])) {
                $_SESSION['cart'][$productId]++;
            } else {
                $_SESSION['cart'][$productId] = 1;
            }
            
            $_SESSION['success'] = 'Produit ajouté au panier !';
        }
        
        header('Location: /index.php?controller=Product&action=listProducts');
        exit();
    }
    public function removeFromCart() {
        if (isset($_GET['id'])) {
            $productId = (int)$_GET['id'];
            unset($_SESSION['cart'][$productId]);
            $_SESSION['success'] = 'Produit retiré du panier';
        }
        
        header('Location: /index.php?controller=Cart&action=viewCart');
        exit();
    }

    public function updateQuantity() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'], $_POST['quantity'])) {
            $productId = (int)$_POST['product_id'];
            $quantity = (int)$_POST['quantity'];
            
            if ($quantity > 0) {
                $_SESSION['cart'][$productId] = $quantity;
            } else {
                unset($_SESSION['cart'][$productId]);
            }
        }
        
        header('Location: /index.php?controller=Cart&action=viewCart');
        exit();
    }
    public function checkout() {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'Vous devez être connecté pour passer commande';
            header('Location: /index.php?controller=Auth&action=showLogin');
            exit();
        }

        if (empty($_SESSION['cart'])) {
            $_SESSION['error'] = 'Votre panier est vide';
            header('Location: /index.php?controller=Cart&action=viewCart');
            exit();
        }

        $orderId = $this->orderModel->createOrder($_SESSION['user_id'], $_SESSION['cart']);
        
        if ($orderId) {
            $_SESSION['cart'] = [];
            $_SESSION['success'] = 'Commande validée avec succès ! Numéro de commande : ' . $orderId;
            header('Location: /index.php?controller=Product&action=listProducts');
        } else {
            $_SESSION['error'] = 'Erreur lors de la validation de la commande';
            header('Location: /index.php?controller=Cart&action=viewCart');
        }
        exit();
    }

    public static function getCartCount() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
    }
}