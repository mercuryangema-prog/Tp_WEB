<?php
// app/controllers/ProductController.php

require_once __DIR__ . '/../models/Product.php';

class ProductController {
    private $productModel;

    public function __construct() {
        $this->productModel = new ProductModel();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Affiche la liste de tous les produits
     */
    public function listProducts() {
        $products = $this->productModel->getAllProducts();

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/products/list.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    /**
     * Affiche les détails d'un produit (optionnel pour extension)
     */
    public function showProduct() {
        if (!isset($_GET['id'])) {
            header('Location: /index.php?controller=Product&action=listProducts');
            exit();
        }

        $productId = (int)$_GET['id'];
        $product = $this->productModel->getProductById($productId);

        if (!$product) {
            $_SESSION['error'] = 'Produit introuvable';
            header('Location: /index.php?controller=Product&action=listProducts');
            exit();
        }

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/products/details.php';
        require __DIR__ . '/../views/layout/footer.php';
    }
}