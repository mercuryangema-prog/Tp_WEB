<?php

require_once ROOT_PATH . 'app/models/ProductModel.php';
require_once ROOT_PATH . 'app/models/OrderModel.php'; // NE PAS OUBLIER CETTE INCLUSION
require_once ROOT_PATH . 'config/Database.php';

class CartController
{
    private $productModel;
    private $orderModel; // On ajoute le modèle de commande
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->productModel = new ProductModel($this->db);
        $this->orderModel = new OrderModel($this->db); // Initialisation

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

    // --- ACTION POUR VALIDER LA COMMANDE ---
    public function checkout()
    {
        // 1. Vérifier si l'utilisateur est connecté
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?controller=user&action=login&msg=' . urlencode('Vous devez être connecté pour commander.'));
            exit;
        }

        // 2. Vérifier si le panier n'est pas vide
        if (empty($_SESSION['cart'])) {
            header('Location: index.php?controller=cart&action=view&msg=' . urlencode('Votre panier est vide.'));
            exit;
        }

        // 3. Appeler le modèle pour créer la commande
        $userId = $_SESSION['user']['id'];
        $cart = $_SESSION['cart'];

        $orderId = $this->orderModel->createOrderFromCart($userId, $cart);

        if ($orderId) {
            // 4. Vider le panier après succès
            $_SESSION['cart'] = [];
            header('Location: index.php?controller=user&action=history&msg=' . urlencode('Commande validée avec succès !'));
            exit;
        } else {
            header('Location: index.php?controller=cart&action=view&msg=' . urlencode('Erreur lors de la validation de la commande.'));
            exit;
        }
    }

    // ... (tes méthodes add et remove restent identiques ici) ...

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
