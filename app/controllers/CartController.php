<?php
// app/controllers/CartController.php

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
        
        // Initialiser le panier s'il n'existe pas
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    /**
     * Affiche le panier
     */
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

    /**
     * Ajoute un produit au panier
     */
    public function addToCart() {
        if (!isset($_GET['id'])) {
            header('Location: /index.php?controller=Product&action=listProducts');
            exit();
        }

        $productId = (int)$_GET['id'];
        
        // Vérifier que le produit existe
        $product = $this->productModel->getProductById($productId);
        if (!$product) {
            $_SESSION['error'] = 'Produit introuvable';
            header('Location: /index.php?controller=Product&action=listProducts');
            exit();
        }

        // Vérifier le stock
        $currentQuantity = isset($_SESSION['cart'][$productId]) ? $_SESSION['cart'][$productId] : 0;
        if ($product['stock'] <= $currentQuantity) {
            $_SESSION['error'] = 'Stock insuffisant pour ce produit';
            header('Location: /index.php?controller=Product&action=listProducts');
            exit();
        }

        // Ajouter au panier
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId]++;
        } else {
            $_SESSION['cart'][$productId] = 1;
        }
        
        $_SESSION['success'] = 'Produit ajouté au panier !';
        header('Location: /index.php?controller=Product&action=listProducts');
        exit();
    }

    /**
     * Retire un produit du panier
     */
    public function removeFromCart() {
        if (isset($_GET['id'])) {
            $productId = (int)$_GET['id'];
            unset($_SESSION['cart'][$productId]);
            $_SESSION['success'] = 'Produit retiré du panier';
        }
        
        header('Location: /index.php?controller=Cart&action=viewCart');
        exit();
    }

    /**
     * Met à jour la quantité d'un produit
     */
    public function updateQuantity() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /index.php?controller=Cart&action=viewCart');
            exit();
        }

        if (isset($_POST['product_id'], $_POST['quantity'])) {
            $productId = (int)$_POST['product_id'];
            $quantity = (int)$_POST['quantity'];
            
            // Vérifier le stock disponible
            $product = $this->productModel->getProductById($productId);
            if ($product && $quantity > $product['stock']) {
                $_SESSION['error'] = 'Stock insuffisant pour ' . $product['name'];
                header('Location: /index.php?controller=Cart&action=viewCart');
                exit();
            }
            
            if ($quantity > 0) {
                $_SESSION['cart'][$productId] = $quantity;
                $_SESSION['success'] = 'Quantité mise à jour';
            } else {
                unset($_SESSION['cart'][$productId]);
                $_SESSION['success'] = 'Produit retiré du panier';
            }
        }
        
        header('Location: /index.php?controller=Cart&action=viewCart');
        exit();
    }

    /**
     * Valide la commande
     */
    public function checkout() {
        // Vérifier que l'utilisateur est connecté
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['error'] = 'Vous devez être connecté pour passer commande';
            header('Location: /index.php?controller=Auth&action=showLogin');
            exit();
        }

        // Vérifier que le panier n'est pas vide
        if (empty($_SESSION['cart'])) {
            $_SESSION['error'] = 'Votre panier est vide';
            header('Location: /index.php?controller=Cart&action=viewCart');
            exit();
        }

        // Créer la commande
        $orderId = $this->orderModel->createOrder($_SESSION['user_id'], $_SESSION['cart']);
        
        if ($orderId) {
            // Vider le panier
            $_SESSION['cart'] = [];
            $_SESSION['success'] = 'Commande validée avec succès ! Numéro de commande : ' . $orderId;
            header('Location: /index.php?controller=Product&action=listProducts');
        } else {
            $_SESSION['error'] = 'Erreur lors de la validation de la commande. Veuillez réessayer.';
            header('Location: /index.php?controller=Cart&action=viewCart');
        }
        exit();
    }

    /**
     * Retourne le nombre d'articles dans le panier
     * @return int
     */
    public static function getCartCount() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
    }
}