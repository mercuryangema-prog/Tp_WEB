<?php
// app/views/layout/header.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../controllers/CartController.php';
$cartCount = CartController::getCartCount();

$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? $_SESSION['user_name'] : '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon E-commerce MVC</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <header>
        <nav>
            <a href="/index.php?controller=Product&action=listProducts">🏠 Accueil | Produits</a>
            <a href="/index.php?controller=Cart&action=viewCart">🛒 Panier (<?php echo $cartCount; ?>)</a>
            
            <?php if ($isLoggedIn): ?>
                <span style="color: #4CAF50;">👤 <?php echo htmlspecialchars($userName); ?></span>
                <a href="/index.php?controller=Auth&action=logout">🚪 Déconnexion</a>
            <?php else: ?>
                <a href="/index.php?controller=Auth&action=showLogin">🔐 Connexion</a>
                <a href="/index.php?controller=Auth&action=showRegister">📝 Inscription</a>
            <?php endif; ?>
        </nav>
    </header>
    <div class="container">