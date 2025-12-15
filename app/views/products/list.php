<?php
// /app/views/products/list.php
// $products est disponible ici.
?>

<h1>Liste des Produits</h1>

<?php foreach ($products as $product): ?>
    <div class="product-card">
        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
        <p><?php echo htmlspecialchars($product['description']); ?></p>
        <p class="price"><?php echo number_format($product['price'], 2, ',', ' '); ?> €</p>
        <button onclick="alert('Ajout de <?php echo htmlspecialchars($product['name']); ?> au panier')">Ajouter au panier</button>
    </div>
<?php endforeach; ?>