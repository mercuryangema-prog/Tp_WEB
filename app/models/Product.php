<?php
// /app/models/Product.php

require_once __DIR__ . '/../config/Database.php';

class ProductModel {
    private $conn;
    private $table = 'products';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Récupère tous les produits
     */
    public function getAllProducts() {
        $query = "SELECT * FROM {$this->table} ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Récupère un produit par son ID
     */
    public function getProductById($id) {
        $query = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetch();
        }
        
        return null;
    }

    /**
     * Recherche des produits par nom ou description
     */
    public function searchProducts($searchTerm) {
        $query = "SELECT * FROM {$this->table} 
                  WHERE name LIKE :search OR description LIKE :search
                  ORDER BY name ASC";
        
        $stmt = $this->conn->prepare($query);
        $searchParam = "%{$searchTerm}%";
        $stmt->bindParam(':search', $searchParam);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Crée un nouveau produit
     */
    public function createProduct($name, $description, $price, $image = null, $stock = 0) {
        $query = "INSERT INTO {$this->table} (name, description, price, image, stock) 
                  VALUES (:name, :description, :price, :image, :stock)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':image', $image);
        $stmt->bindParam(':stock', $stock);

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        
        return false;
    }

    /**
     * Met à jour un produit
     */
    public function updateProduct($id, $name, $description, $price, $image = null, $stock = 0) {
        $query = "UPDATE {$this->table} 
                  SET name = :name, description = :description, price = :price, 
                      image = :image, stock = :stock 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':image', $image);
        $stmt->bindParam(':stock', $stock);

        return $stmt->execute();
    }

    /**
     * Supprime un produit
     */
    public function deleteProduct($id) {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    /**
     * Met à jour le stock d'un produit
     */
    public function updateStock($id, $quantity) {
        $query = "UPDATE {$this->table} SET stock = stock + :quantity WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':quantity', $quantity);

        return $stmt->execute();
    }

    /**
     * Vérifie si un produit est en stock
     */
    public function checkStock($id, $requestedQuantity) {
        $query = "SELECT stock FROM {$this->table} WHERE id = :id LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $product = $stmt->fetch();
            return $product['stock'] >= $requestedQuantity;
        }
        
        return false;
    }
}