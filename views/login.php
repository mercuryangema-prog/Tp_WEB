<?php 
// /views/login.php

?>

<h2>Connexion Utilisateur</h2>

<?php 
if (isset($error) && $error): ?>
    <p class="alert-info" style="background-color: #f8d7da; color: #721c24; border-color: #f5c6cb;">
        <?php echo htmlspecialchars($error); ?>
    </p>
<?php endif; ?>

<div class="login-form-container">
    <form method="POST" action="index.php?controller=user&action=login">
        
        <div class="form-group">
            <label for="email">Adresse Email :</label>
            <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($email ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="password">Mot de passe :</label>
            <input type="password" id="password" name="password" required>
        </div>
        
        <button type="submit" class="button primary">Se connecter</button>
    </form>
    
    <p style="margin-top: 20px;">Pas encore de compte ? <a href="index.php?controller=user&action=register">Créer un compte</a></p>
</div>