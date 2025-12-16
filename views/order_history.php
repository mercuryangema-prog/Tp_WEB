<?php 
// /views/order_history.php

$prenom = htmlspecialchars($_SESSION['user']['prenom'] ?? 'Client');
$nom = htmlspecialchars($_SESSION['user']['nom'] ?? '');

?>

<h2>Historique des Commandes de <?php echo $prenom . ' ' . $nom; ?></h2>

<?php if (empty($orderHistory)): ?>
    <div class="alert-info" style="background-color: #fff3cd; color: #856404; border-color: #ffeeba;">
        <p>Vous n'avez pas encore passé de commande. Visitez notre <a href="index.php?controller=product&action=catalogue">catalogue</a> pour commencer vos achats !</p>
    </div>
<?php else: ?>
    
    <?php foreach ($orderHistory as $commande): ?>
        <div class="order-card">
            <div class="order-header">
                <span class="order-id">Commande #<?php echo $commande['id']; ?></span>
                <span class="order-date">Passée le : <?php echo date('d/m/Y', strtotime($commande['date'])); ?></span>
                <span class="order-status status-<?php echo strtolower(str_replace(' ', '_', $commande['statut'])); ?>"><?php echo htmlspecialchars($commande['statut']); ?></span>
            </div>
            
            <ul class="order-items">
                <?php foreach ($commande['articles'] as $article): ?>
                    <li>
                        <?php echo htmlspecialchars($article['nom']); ?> 
                        (x<?php echo $article['quantite']; ?>) 
                        - <?php echo number_format($article['prix_unitaire'], 2, ',', ' '); ?> €/unité
                    </li>
                <?php endforeach; ?>
            </ul>
            
            <div class="order-footer">
                <strong>Total : <?php echo number_format($commande['total'], 2, ',', ' '); ?> €</strong>
            </div>
        </div>
    <?php endforeach; ?>

<?php endif; ?>