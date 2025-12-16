<?php 
// /views/product_add_form.php

// Les variables $error et $productData sont passées par le contrôleur
$nom = htmlspecialchars($productData['nom'] ?? '');
$description = htmlspecialchars($productData['description'] ?? '');
$prix = htmlspecialchars($productData['prix'] ?? '');
$stock = htmlspecialchars($productData['stock'] ?? 1); 

?>

<h2>Ajouter un Nouveau Produit</h2>

<?php 
if (isset($error) && $error): ?>
    <p class="alert-info" style="background-color: #f8d7da; color: #721c24; border-color: #f5c6cb;">
        <?php echo $error; ?>
    </p>
<?php endif; ?>

<div class="login-form-container" style="max-width: 600px;">
    <form method="POST" action="index.php?controller=product&action=add">
        
        <div class="form-group">
            <label for="nom">Nom du Produit :</label>
            <input type="text" id="nom" name="nom" required value="<?php echo $nom; ?>">
        </div>
        
        <div class="form-group">
            <label for="description">Description :</label>
            <textarea id="description" name="description" rows="5" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;"><?php echo $description; ?></textarea>
        </div>
        
        <div style="display: flex; gap: 20px;">
            <div class="form-group" style="flex: 1;">
                <label for="prix">Prix (€) :</label>
                <input type="number" step="0.01" min="0" id="prix" name="prix" required value="<?php echo $prix; ?>">
            </div>
            
            <div class="form-group" style="flex: 1;">
                <label for="stock">Stock Initial :</label>
                <input type="number" min="0" id="stock" name="stock" required value="<?php echo $stock; ?>">
            </div>
        </div>
        
        <button type="submit" class="button primary" style="width: 100%;">Enregistrer le Produit</button>
    </form>
    
    <div style="margin-top: 20px; text-align: center;">
        <a href="index.php?controller=product&action=catalogue" class="button">Annuler et Retourner au Catalogue</a>
    </div>
</div>