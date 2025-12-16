<?php
// app/views/login.php
?>

<h1>Connexion</h1>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-error">
        <?php echo htmlspecialchars($_SESSION['error']); ?>
        <?php unset($_SESSION['error']); ?>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success">
        <?php echo htmlspecialchars($_SESSION['success']); ?>
        <?php unset($_SESSION['success']); ?>
    </div>
<?php endif; ?>

<div class="form-container">
    <form method="POST" action="/index.php?controller=Auth&action=login">
        <div class="form-group">
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" required placeholder="exemple@email.com">
        </div>

        <div class="form-group">
            <label for="password">Mot de passe :</label>
            <input type="password" id="password" name="password" required placeholder="Votre mot de passe">
        </div>

        <button type="submit" class="btn btn-primary">Se connecter</button>
    </form>

    <p class="text-center">
        Pas encore de compte ? 
        <a href="/index.php?controller=Auth&action=showRegister">S'inscrire</a>
    </p>

    <div class="info-box">
        <h4>Compte de démonstration :</h4>
        <p><strong>Email :</strong> jean@example.com</p>
        <p><strong>Mot de passe :</strong> password123</p>
    </div>
</div>