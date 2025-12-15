<?php
// /app/controllers/ProductController.php

require_once __DIR__ . '/../models/ProductModel.php';

class ProductController {
    private $productModel;

    public function __construct() {
        $this->productModel = new ProductModel();
    }

    /**
     * Affiche la liste de tous les produits.
     */
    public function listProducts() {
        // 1. Appel au Modèle (Récupération des données)
        $products = $this->productModel->getAllProducts();

        // 2. Affichage de la Vue
        // Note: Nous utilisons le dossier /layout/ pour les éléments de structure.
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/products/list.php';
        require __DIR__ . '/../views/layout/footer.php';
    }
}