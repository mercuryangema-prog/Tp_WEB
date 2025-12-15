<?php
// /app/views/layout/header.php
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon E-commerce MVC</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { width: 80%; margin: 20px auto; background: #fff; padding: 20px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        header { background: #333; color: white; padding: 1em; text-align: center; }
        header a { color: white; text-decoration: none; margin: 0 15px; }
        .product-card { border: 1px solid #ccc; padding: 15px; margin-bottom: 15px; border-radius: 5px; }
        .product-card h3 { color: #007bff; }
        .price { font-weight: bold; color: green; }
    </style>
</head>
<body>
    <header>
        <a href="/index.php?controller=Product&action=listProducts">Accueil | Produits</a>
        <a href="#">Panier (0)</a>
        <a href="#">Connexion</a>
    </header>
    <div class="container">