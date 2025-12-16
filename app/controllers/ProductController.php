<?php
// /app/controllers/ProductController.php

require_once ROOT_PATH . 'app/models/ProductModel.php';
require_once ROOT_PATH . 'config/Database.php';

class ProductController {
    private $productModel;

    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->productModel = new ProductModel($db);
    }
    
    /**
     * Vérifie si l'utilisateur est connecté et est administrateur.
     * @return bool
     */
    private function isAdmin() {
        return isset($_SESSION['user']) && ($_SESSION['user']['is_admin'] ?? false) == 1;
    }

    public function catalogue() {
        $products = $this->productModel->readAll();

        ob_start();
        require_once ROOT_PATH . 'views/catalogue.php';
        $content = ob_get_clean();

        require_once ROOT_PATH . 'views/template.php';
    }

    public function detail() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        
        if ($id <= 0) {
            $content = "<p class='alert-info' style='background-color: var(--error-color); color: white;'>ID de produit manquant ou invalide.</p>";
            require_once ROOT_PATH . 'views/template.php';
            return;
        }
        
        $product = $this->productModel->readOne($id);

        if (!$product) {
            $content = "<p class='alert-info' style='background-color: var(--error-color); color: white;'>Produit introuvable.</p>";
            require_once ROOT_PATH . 'views/template.php';
            return;
        }

        ob_start();
        require_once ROOT_PATH . 'views/fiche_produit.php';
        $content = ob_get_clean();

        require_once ROOT_PATH . 'views/template.php';
    }
    
    public function addForm() {
        // VÉRIFICATION DE L'ADMIN
        if (!$this->isAdmin()) {
            header('Location: index.php?controller=user&action=login&msg=' . urlencode('Accès refusé : Seuls les administrateurs peuvent ajouter des produits.'));
            exit;
        }
        
        $error = '';
        $productData = [];

        ob_start();
        require_once ROOT_PATH . 'views/product_add_form.php';
        $content = ob_get_clean();

        require_once ROOT_PATH . 'views/template.php';
    }

    public function add() {
        // VÉRIFICATION DE L'ADMIN
        if (!$this->isAdmin()) {
            header('Location: index.php?controller=user&action=login&msg=' . urlencode('Accès refusé : Seuls les administrateurs peuvent ajouter des produits.'));
            exit;
        }
        
        $error = '';
        $productData = [];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            
            $productData['nom'] = trim($_POST['nom'] ?? '');
            $productData['description'] = trim($_POST['description'] ?? '');
            $productData['prix'] = trim($_POST['prix'] ?? '');
            $productData['stock'] = trim($_POST['stock'] ?? '');

            if (empty($productData['nom']) || empty($productData['prix']) || !is_numeric($productData['prix']) || (int)$productData['stock'] < 0) {
                $error = "Veuillez vérifier le nom, le prix (doit être un nombre) et le stock (doit être >= 0).";
            } else {
                
                $id = $this->productModel->create($productData);
                
                if ($id) {
                    header('Location: index.php?controller=product&action=detail&id=' . $id . '&msg=' . urlencode('Produit ajouté avec succès !'));
                    exit;
                } else {
                    $error = "Erreur critique lors de l'enregistrement du produit en base de données.";
                }
            }
        }
        
        ob_start();
        require_once ROOT_PATH . 'views/product_add_form.php';
        $content = ob_get_clean();

        require_once ROOT_PATH . 'views/template.php';
    }

    public function delete() {
        // VÉRIFICATION DE L'ADMIN
        if (!$this->isAdmin()) {
            header('Location: index.php?controller=user&action=login&msg=' . urlencode('Accès refusé : Seuls les administrateurs peuvent supprimer des produits.'));
            exit;
        }

        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        
        if ($id <= 0) {
            header('Location: index.php?controller=product&action=catalogue&msg=' . urlencode('ID de produit manquant ou invalide pour la suppression.'));
            exit;
        }
        
        if ($this->productModel->delete($id)) {
            header('Location: index.php?controller=product&action=catalogue&msg=' . urlencode('Le produit a été supprimé avec succès.'));
            exit;
        } else {
            header('Location: index.php?controller=product&action=catalogue&msg=' . urlencode('Erreur lors de la suppression du produit (il est peut-être lié à une commande existante).'));
            exit;
        }
    }
}