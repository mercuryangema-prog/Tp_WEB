<?php 
// /views/panier.php

$cartItems = $_SESSION['cart'] ?? []; 

?>

<h2>Mon Panier d'Achat</h2>

<?php if (empty($cartItems)): ?>
    <p>Votre panier est vide. Visitez notre <a href="index.php?controller=product&action=catalogue">catalogue</a> pour ajouter des articles !</p>
<?php else: ?>
    
    <table class="cart-table">
        <thead>
            <tr>
                <th>Produit</th>
                <th>Prix Unitaire</th>
                <th>Quantité</th>
                <th>Total</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $grandTotal = 0;
            foreach ($cartItems as $id => $item): 
                $qty = (int)$item['quantity'];
                $price = (float)$item['price'];
                
                $lineTotal = $price * $qty;
                $grandTotal += $lineTotal;
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                    <td><?php echo number_format($price, 2, ',', ' '); ?> €</td>
                    <td>
                        <?php echo $qty; ?>
                    </td>
                    <td><?php echo number_format($lineTotal, 2, ',', ' '); ?> €</td>
                    <td>
                        <a href="index.php?controller=cart&action=remove&id=<?php echo $id; ?>" class="button remove-btn" style="background-color: var(--error-color);">Retirer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3"><strong>Total général :</strong></td>
                <td><strong><?php echo number_format($grandTotal, 2, ',', ' '); ?> €</strong></td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <div class="cart-actions">
        <a href="index.php?controller=product&action=catalogue" class="button">Continuer mes achats</a>
        
        <a href="index.php?controller=order&action=placeOrder" class="button primary">Passer la Commande</a>
    </div>

<?php endif; ?>