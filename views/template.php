<?php 
// /views/template.php
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hardware Shop - TP E-commerce MVC</title>
    <link rel="stylesheet" href="/ecommerce_tp/public/style.css"> 
</head>
<body>

    <header>
        <div class="container">
            <h1>Hardware Shop</h1>
            <nav>
                <a href="index.php?controller=product&action=catalogue">Catalogue</a> 
                <a href="index.php?controller=cart&action=view">Panier</a> 
                
                <?php if (isset($_SESSION['user'])): ?>
                    
                    <?php 
                    if (($_SESSION['user']['is_admin'] ?? 0) == 1): 
                    ?>
                        <a href="index.php?controller=product&action=addForm" class="button-action" style="background-color: var(--primary-color-dark);">Ajouter Produit</a>
                    <?php endif; ?>
                    
                    <a href="index.php?controller=user&action=history" class="button-action" style="background-color: var(--secondary-color);">Suivi de commande</a>

                    <a href="index.php?controller=user&action=logout" class="button-action logout-btn">Déconnexion</a>
                <?php else: ?>
                    <a href="index.php?controller=user&action=login" class="button-action">Connexion / Inscription</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <div class="container">
        <?php 
        $msg = isset($_GET['msg']) ? htmlspecialchars($_GET['msg']) : '';
        if ($msg): 
        ?>
            <p class="alert-info"><?php echo $msg; ?></p>
        <?php endif; ?>

        <?php echo $content; ?>
    </div>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date("Y"); ?> TP E-commerce MVC</p>
        </div>
    </footer>

</body>
</html>