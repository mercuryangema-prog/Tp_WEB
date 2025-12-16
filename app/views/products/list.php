<?php
// app/views/products/list.php
// Variable disponible : $products
?>

<h1>Liste des Produits</h1>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success">
        <?php echo htmlspecialchars($_SESSION['success']); ?>
        <?php unset($_SESSION['success']); ?>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-error">
        <?php echo htmlspecialchars($_SESSION['error']); ?>
        <?php unset($_SESSION['error']); ?>
    </div>
<?php endif; ?>

<?php if (empty($products)): ?>
    <div class="empty-products">
        <p>Aucun produit disponible pour le moment.</p>
    </div>
<?php else: ?>
    <div class="products-grid">
        <?php foreach ($products as $product): ?>
            <div class="product-card">
                <?php if ($product['image']): ?>
                    <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                         class="product-image">
                <?php else: ?>
                    <div class="product-image-placeholder">📦</div>
                <?php endif; ?>
                
                <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                
                <div class="product-footer">
                    <p class="price"><?php echo number_format($product['price'], 2, ',', ' '); ?> €</p>
                    
                    <?php if ($product['stock'] > 0): ?>
                        <p class="stock">Stock : <?php echo $product['stock']; ?></p>
                        <a href="/index.php?controller=Cart&action=addToCart&id=<?php echo $product['id']; ?>" 
                           class="btn btn-primary">
                            Ajouter au panier
                        </a>
                    <?php else: ?>
                        <p class="out-of-stock">Rupture de stock</p>
                        <button class="btn btn-disabled" disabled>Indisponible</button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>