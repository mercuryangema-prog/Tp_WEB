<?php
// /app/controllers/UserController.php

require_once ROOT_PATH . 'app/models/UserModel.php';
require_once ROOT_PATH . 'app/models/OrderModel.php';
require_once ROOT_PATH . 'config/Database.php';

class UserController {
    private $userModel;
    private $orderModel;

    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->userModel = new UserModel($db);
        $this->orderModel = new OrderModel($db);
    }

    public function login() {
        $error = '';
        
        if (isset($_SESSION['user'])) {
            header('Location: index.php?controller=user&action=history'); 
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                $error = "Veuillez remplir tous les champs.";
            } else {
                $user = $this->userModel->login($email, $password);

                if ($user) {
                    $_SESSION['user'] = $user;
                    
                    $redirect_url = 'index.php?controller=user&action=history'; 
                    
                    if (isset($_SESSION['intended_redirect'])) {
                        $redirect_url = $_SESSION['intended_redirect'];
                        unset($_SESSION['intended_redirect']); 
                    }
                    
                    header('Location: ' . $redirect_url);
                    exit;
                } else {
                    $error = "Email ou mot de passe incorrect.";
                }
            }
        }
        
        ob_start();
        require_once ROOT_PATH . 'views/login.php';
        $content = ob_get_clean();
        
        require_once ROOT_PATH . 'views/template.php';
    }

    public function logout() {
        $_SESSION = [];
        session_destroy();
        header('Location: index.php?controller=product&action=catalogue&msg=' . urlencode('Vous avez été déconnecté.'));
        exit;
    }
    
    public function register() {
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nom = trim($_POST['nom'] ?? '');
            $prenom = trim($_POST['prenom'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $password_confirm = $_POST['password_confirm'] ?? '';

            if (empty($nom) || empty($prenom) || empty($email) || empty($password) || empty($password_confirm)) {
                $error = "Veuillez remplir tous les champs obligatoires.";
            } elseif ($password !== $password_confirm) {
                $error = "Les mots de passe ne correspondent pas.";
            } elseif (strlen($password) < 6) {
                $error = "Le mot de passe doit contenir au moins 6 caractères.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                 $error = "Le format de l'email est invalide.";
            } else {
                if ($this->userModel->register($nom, $prenom, $email, $password)) {
                    header('Location: index.php?controller=user&action=login&msg=' . urlencode('Compte créé avec succès ! Vous pouvez maintenant vous connecter.'));
                    exit;
                } else {
                    $error = "Erreur lors de l'inscription. L'email est peut-être déjà utilisé.";
                }
            }
        }

        ob_start();
        require_once ROOT_PATH . 'views/register.php';
        $content = ob_get_clean();
        
        require_once ROOT_PATH . 'views/template.php';
    }
    
    public function history() {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?controller=user&action=login&msg=' . urlencode('Veuillez vous connecter pour voir votre historique.'));
            exit;
        }

        $userId = $_SESSION['user']['id'];
        $orderHistory = $this->orderModel->getOrderHistoryByUserId($userId);

        ob_start();
        require_once ROOT_PATH . 'views/order_history.php';
        $content = ob_get_clean();

        require_once ROOT_PATH . 'views/template.php';
    }
}