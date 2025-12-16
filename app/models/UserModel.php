<?php
// /app/models/UserModel.php

require_once ROOT_PATH . 'config/Database.php';

class UserModel {
    private $conn;
    private $table_name = "Utilisateurs";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function login($email, $password) {
        $query = "SELECT id, nom, prenom, email, mot_de_passe, is_admin 
                  FROM " . $this->table_name . " 
                  WHERE email = :email 
                  LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['mot_de_passe'])) {
            unset($user['mot_de_passe']);
            return $user;
        }
        return false;
    }

    public function register($nom, $prenom, $email, $password) {
        $check_query = "SELECT id FROM " . $this->table_name . " WHERE email = :email LIMIT 1";
        $check_stmt = $this->conn->prepare($check_query);
        $check_stmt->bindParam(':email', $email);
        $check_stmt->execute();

        if ($check_stmt->rowCount() > 0) {
            return false;
        }

        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO " . $this->table_name . "
                  (nom, prenom, email, mot_de_passe) 
                  VALUES (:nom, :prenom, :email, :mot_de_passe)";

        $stmt = $this->conn->prepare($query);

        $nom = htmlspecialchars(strip_tags($nom));
        $prenom = htmlspecialchars(strip_tags($prenom));
        $email = htmlspecialchars(strip_tags($email));

        $stmt->bindParam(':nom', $nom);
        $stmt->bindParam(':prenom', $prenom);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':mot_de_passe', $password_hash);

        try {
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erreur d'enregistrement : " . $e->getMessage());
            return false;
        }
    }
}