<?php
// /app/views/register.php
?>

<h1>Créer un compte</h1>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-error">
        <?php echo htmlspecialchars($_SESSION['error']); ?>
        <?php unset($_SESSION['error']); ?>
    </div>
<?php endif; ?>

<div class="form-container">
    <form method="POST" action="/index.php?controller=Auth&action=register">
        <div class="form-group">
            <label for="name">Nom complet :</label>
            <input type="text" id="name" name="name" required placeholder="Jean Dupont">
        </div>

        <div class="form-group">
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" required placeholder="exemple@email.com">
        </div>

        <div class="form-group">
            <label for="password">Mot de passe :</label>
            <input type="password" id="password" name="password" required placeholder="Au moins 6 caractères" minlength="6">
        </div>

        <button type="submit" class="btn btn-primary">S'inscrire</button>
    </form>

    <p style="margin-top: 20px; text-align: center;">
        Déjà un compte ? 
        <a href="/index.php?controller=Auth&action=showLogin">Se connecter</a>
    </p>
</div>