<?php 
// /views/fiche_produit.php

if (!isset($product)) {
    echo "<p>Erreur critique : Aucune donnée produit n'est disponible.</p>";
    return;
}

?>

<div class="product-detail">
    
    <h2><?php echo htmlspecialchars($product['nom']); ?></h2>

    <p class="price" style="font-size: 1.8em; color: var(--error-color);">
        Prix : <?php echo number_format($product['prix'], 2, ',', ' '); ?> €
    </p>

    <h3>Description Complète</h3>
    <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
    
    <p style="font-weight: bold; font-size: 1.1em; color: <?php echo ($product['stock'] > 0 ? 'var(--secondary-color)' : 'var(--error-color)'); ?>">
        Statut : <?php echo ($product['stock'] > 0 ? 'En stock (' . $product['stock'] . ' unités restantes)' : 'Rupture de stock'); ?>
    </p>
    
    <div style="display: flex; gap: 15px; align-items: center; margin-top: 25px; border-top: 1px solid #eee; padding-top: 25px;">
        
        <?php if ($product['stock'] > 0): ?>
            <form action="index.php?controller=cart&action=add" method="POST">
                <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                
                <div style="display: flex; align-items: center; gap: 10px;">
                    <label for="quantity" style="font-weight: 600;">Quantité :</label>
                    <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>" required style="width: 80px;">
                    
                    <button type="submit" class="button primary">Ajouter au Panier</button>
                </div>
            </form>
        <?php endif; ?>
        
        <?php 
        // Bouton visible UNIQUEMENT si l'utilisateur est admin
        if (isset($_SESSION['user']) && ($_SESSION['user']['is_admin'] ?? 0) == 1): 
        ?>
            <form action="index.php?controller=product&action=delete&id=<?php echo $product['id']; ?>" method="POST"
                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ? Cette action est irréversible.');"
                  style="margin-left: auto;">
                <button type="submit" class="button" style="background-color: var(--error-color); color: white; border: none;">Supprimer le Produit</button>
            </form>
        <?php endif; ?>
        
    </div>

    <div style="margin-top: 20px;">
        <a href="index.php?controller=product&action=catalogue" class="button">Retour au Catalogue</a>
    </div>
</div>