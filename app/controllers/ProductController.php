<?php

require_once __DIR__ . '/../models/ProductModel.php';

class ProductController {
    private $productModel;

    public function __construct() {
        $this->productModel = new ProductModel();
    }

    public function listProducts() {
        $products = $this->productModel->getAllProducts();

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/products/list.php';
        require __DIR__ . '/../views/layout/footer.php';
    }
}