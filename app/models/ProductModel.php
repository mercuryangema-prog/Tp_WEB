<?php
// /app/models/ProductModel.php

require_once ROOT_PATH . 'config/Database.php';

class ProductModel {
    private $conn;
    private $table_name = "Produits";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll() {
        $query = "SELECT id, nom, description, prix, stock FROM " . $this->table_name . " ORDER BY nom";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function readOne($id) {
        $query = "SELECT id, nom, description, prix, stock FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();
        return $stmt->fetch();
    }
    
    public function create($data) {
        $query = "INSERT INTO " . $this->table_name . "
                  (nom, description, prix, stock) 
                  VALUES (:nom, :description, :prix, :stock)";

        $stmt = $this->conn->prepare($query);

        $nom = htmlspecialchars(strip_tags($data['nom']));
        $description = htmlspecialchars(strip_tags($data['description']));
        $prix = (float)$data['prix'];
        $stock = (int)$data['stock'];

        $stmt->bindParam(':nom', $nom);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':prix', $prix);
        $stmt->bindParam(':stock', $stock);

        try {
            if ($stmt->execute()) {
                return $this->conn->lastInsertId();
            }
            return false;
        } catch (PDOException $e) {
            error_log("Erreur d'insertion produit : " . $e->getMessage());
            return false;
        }
    }
    
    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $id = (int)$id;

        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        
        try {
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erreur de suppression produit : " . $e->getMessage());
            return false;
        }
    }
}