<?php
// /app/controllers/OrderController.php

require_once ROOT_PATH . 'app/models/OrderModel.php';
require_once ROOT_PATH . 'config/Database.php';

class OrderController {
    private $orderModel;

    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->orderModel = new OrderModel($db);
    }

    public function placeOrder() {
        if (!isset($_SESSION['user'])) {
            $_SESSION['intended_redirect'] = 'index.php?controller=order&action=placeOrder';
            header('Location: index.php?controller=user&action=login&msg=' . urlencode('Veuillez vous connecter pour finaliser votre commande.'));
            exit;
        }

        $userId = $_SESSION['user']['id'];
        
        if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
            header('Location: index.php?controller=cart&action=view&msg=' . urlencode('Votre panier est vide. Impossible de passer une commande.'));
            exit;
        }
        
        $cart = $_SESSION['cart'];

        $orderId = $this->orderModel->createOrderFromCart($userId, $cart);

        if ($orderId) {
            unset($_SESSION['cart']);
            header('Location: index.php?controller=user&action=history&msg=' . urlencode('Votre commande #' . $orderId . ' a été passée avec succès !'));
            exit;
        } else {
            header('Location: index.php?controller=cart&action=view&msg=' . urlencode('Erreur critique lors du traitement de la commande. Veuillez vérifier la console du serveur pour les détails.'));
            exit;
        }
    }
}