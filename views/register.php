<?php 
// /views/register.php

?>

<h2>Créer un Compte</h2>

<?php 
if (isset($error) && $error): ?>
    <p class="alert-info" style="background-color: #f8d7da; color: #721c24; border-color: #f5c6cb;">
        <?php echo htmlspecialchars($error); ?>
    </p>
<?php endif; ?>

<div class="login-form-container">
    <form method="POST" action="index.php?controller=user&action=register">
        
        <div class="form-group">
            <label for="prenom">Prénom :</label>
            <input type="text" id="prenom" name="prenom" required 
                   value="<?php echo htmlspecialchars($prenom ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" required 
                   value="<?php echo htmlspecialchars($nom ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="email">Adresse Email :</label>
            <input type="email" id="email" name="email" required 
                   value="<?php echo htmlspecialchars($email ?? ''); ?>">
        </div>
        
        <div class="form-group">
            <label for="password">Mot de passe (min. 6 caractères) :</label>
            <input type="password" id="password" name="password" required>
        </div>
        
        <div class="form-group">
            <label for="password_confirm">Confirmer le mot de passe :</label>
            <input type="password" id="password_confirm" name="password_confirm" required>
        </div>
        
        <button type="submit" class="button primary">S'inscrire</button>
    </form>
    
    <p style="margin-top: 20px;">Déjà un compte ? <a href="index.php?controller=user&action=login">Se connecter</a></p>
</div>