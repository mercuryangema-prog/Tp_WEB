<?php
// app/controllers/AuthController.php

require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Affiche le formulaire de connexion
     */
    public function showLogin() {
        // Si déjà connecté, rediriger vers l'accueil
        if (isset($_SESSION['user_id'])) {
            header('Location: /index.php?controller=Product&action=listProducts');
            exit();
        }

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/login.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    /**
     * Traite la connexion
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /index.php?controller=Auth&action=showLogin');
            exit();
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // Validation basique
        if (empty($email) || empty($password)) {
            $_SESSION['error'] = 'Veuillez remplir tous les champs';
            header('Location: /index.php?controller=Auth&action=showLogin');
            exit();
        }

        // Tentative d'authentification
        $user = $this->userModel->authenticate($email, $password);

        if ($user) {
            // Connexion réussie
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            
            $_SESSION['success'] = 'Connexion réussie ! Bienvenue ' . $user['name'];
            header('Location: /index.php?controller=Product&action=listProducts');
        } else {
            // Échec de la connexion
            $_SESSION['error'] = 'Email ou mot de passe incorrect';
            header('Location: /index.php?controller=Auth&action=showLogin');
        }
        exit();
    }

    /**
     * Affiche le formulaire d'inscription
     */
    public function showRegister() {
        // Si déjà connecté, rediriger vers l'accueil
        if (isset($_SESSION['user_id'])) {
            header('Location: /index.php?controller=Product&action=listProducts');
            exit();
        }

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/register.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    /**
     * Traite l'inscription
     */
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /index.php?controller=Auth&action=showRegister');
            exit();
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // Validation
        if (empty($name) || empty($email) || empty($password)) {
            $_SESSION['error'] = 'Veuillez remplir tous les champs';
            header('Location: /index.php?controller=Auth&action=showRegister');
            exit();
        }

        if (strlen($password) < 6) {
            $_SESSION['error'] = 'Le mot de passe doit contenir au moins 6 caractères';
            header('Location: /index.php?controller=Auth&action=showRegister');
            exit();
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'Email invalide';
            header('Location: /index.php?controller=Auth&action=showRegister');
            exit();
        }

        // Tentative de création
        $result = $this->userModel->createUser($name, $email, $password);

        if ($result) {
            $_SESSION['success'] = 'Inscription réussie ! Vous pouvez maintenant vous connecter';
            header('Location: /index.php?controller=Auth&action=showLogin');
        } else {
            $_SESSION['error'] = 'Cet email est déjà utilisé';
            header('Location: /index.php?controller=Auth&action=showRegister');
        }
        exit();
    }

    /**
     * Déconnexion
     */
    public function logout() {
        // Détruire toutes les variables de session
        $_SESSION = [];

        // Détruire le cookie de session si existant
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }

        // Détruire la session
        session_destroy();

        // Rediriger vers la page de connexion
        header('Location: /index.php?controller=Auth&action=showLogin');
        exit();
    }
}