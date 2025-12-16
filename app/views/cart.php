<?php
// app/views/cart.php
// Variables disponibles : $cartItems, $total
?>

<h1>Mon Panier</h1>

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

<?php if (empty($cartItems)): ?>
    <div class="empty-cart">
        <p>Votre panier est vide</p>
        <a href="/index.php?controller=Product&action=listProducts" class="btn btn-primary">
            Continuer mes achats
        </a>
    </div>
<?php else: ?>
    <div class="cart-container">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Prix unitaire</th>
                    <th>Quantité</th>
                    <th>Sous-total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cartItems as $item): ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                            <br>
                            <small><?php echo htmlspecialchars($item['description']); ?></small>
                        </td>
                        <td class="price"><?php echo number_format($item['price'], 2, ',', ' '); ?> €</td>
                        <td>
                            <form method="POST" action="/index.php?controller=Cart&action=updateQuantity" class="quantity-form">
                                <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" 
                                       min="0" max="<?php echo $item['stock']; ?>" class="quantity-input">
                                <button type="submit" class="btn-small">Mettre à jour</button>
                            </form>
                        </td>
                        <td class="price"><strong><?php echo number_format($item['subtotal'], 2, ',', ' '); ?> €</strong></td>
                        <td>
                            <a href="/index.php?controller=Cart&action=removeFromCart&id=<?php echo $item['id']; ?>" 
                               class="btn-remove"
                               onclick="return confirm('Voulez-vous vraiment retirer ce produit ?')">
                                Retirer
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="cart-summary">
            <div class="total-section">
                <h2>Total : <span class="total-amount"><?php echo number_format($total, 2, ',', ' '); ?> €</span></h2>
            </div>

            <div class="cart-actions">
                <a href="/index.php?controller=Product&action=listProducts" class="btn btn-secondary">
                    Continuer mes achats
                </a>
                <a href="/index.php?controller=Cart&action=checkout" class="btn btn-success">
                    Valider ma commande
                </a>
            </div>
        </div>
    </div>
<?php endif; ?>