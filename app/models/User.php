<?php
// /app/models/User.php

require_once __DIR__ . '/../config/Database.php';

class UserModel {
    private $conn;
    private $table = 'users';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Authentifie un utilisateur
     */
    public function authenticate($email, $password) {
        $query = "SELECT id, name, email, password FROM {$this->table} WHERE email = :email LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch();
            
            if (password_verify($password, $user['password'])) {
                return [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email']
                ];
            }
        }
        
        return false;
    }

    /**
     * Récupère un utilisateur par son ID
     */
    public function getUserById($id) {
        $query = "SELECT id, name, email FROM {$this->table} WHERE id = :id LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetch();
        }
        
        return null;
    }

    /**
     * Crée un nouvel utilisateur
     */
    public function createUser($name, $email, $password) {
        // Vérifie si l'email existe déjà
        $checkQuery = "SELECT id FROM {$this->table} WHERE email = :email LIMIT 1";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->bindParam(':email', $email);
        $checkStmt->execute();

        if ($checkStmt->rowCount() > 0) {
            return false; // Email déjà utilisé
        }

        // Insertion du nouvel utilisateur
        $query = "INSERT INTO {$this->table} (name, email, password) VALUES (:name, :email, :password)";
        
        $stmt = $this->conn->prepare($query);
        
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashedPassword);

        if ($stmt->execute()) {
            return true;
        }
        
        return false;
    }

    /**
     * Récupère tous les utilisateurs
     */
    public function getAllUsers() {
        $query = "SELECT id, name, email, created_at FROM {$this->table} ORDER BY created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Met à jour un utilisateur
     */
    public function updateUser($id, $name, $email) {
        $query = "UPDATE {$this->table} SET name = :name, email = :email WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);

        return $stmt->execute();
    }

    /**
     * Supprime un utilisateur
     */
    public function deleteUser($id) {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }
}