<?php 
// /views/catalogue.php

?>

<h2>Notre Catalogue de Produits</h2>

<div class="product-grid">
    <?php if (empty($products)): ?>
        <p class="alert-info">Aucun produit n'est disponible pour le moment.</p>
    <?php else: ?>
        <?php foreach ($products as $product): ?>
            <div class="product-card">
                <h3><?php echo htmlspecialchars($product['nom']); ?></h3>
                
                <p>
                    <?php 
                    $description_courte = substr(htmlspecialchars($product['description']), 0, 80);
                    if (strlen($product['description']) > 80) {
                        $description_courte .= '...';
                    }
                    echo $description_courte;
                    ?>
                </p>
                
                <p class="price">
                    <?php echo number_format($product['prix'], 2, ',', ' '); ?> €
                </p>
                
                <p style="font-size: 0.9em; color: <?php echo ($product['stock'] > 0 ? 'var(--secondary-color)' : 'var(--error-color)'); ?>;">
                    <?php echo ($product['stock'] > 0 ? 'En stock' : 'Rupture'); ?>
                </p>

                <div class="product-actions" style="display: flex; justify-content: space-between; align-items: center;">
                    
                    <a href="index.php?controller=product&action=detail&id=<?php echo $product['id']; ?>" class="button">Détails</a>
                    
                    <?php if ($product['stock'] > 0): ?>
                        <form action="index.php?controller=cart&action=add" method="POST" style="display: flex; gap: 5px; align-items: center;">
                            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                            <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" required style="width: 50px; text-align: center; height: 38px;">
                            <button type="submit" class="button primary" style="margin-top: 0;">Ajouter</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>