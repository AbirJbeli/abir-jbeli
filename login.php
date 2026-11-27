<?php

require 'includes/db.php';
require 'includes/auth.php';

// Redirection selon le rôle
if (!empty($_SESSION['user_id'])) {

    if ($_SESSION['role'] === 'createur') {
        header('Location: dashboard_createur.php');
        exit;
    }

    if ($_SESSION['role'] === 'visiteur') {
        header('Location: dashboard_visiteur.php');
        exit;
    }
}

$error = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    $stmt = $pdo->prepare(
        "SELECT * FROM users
         WHERE email = ?
         AND role IN ('createur','visiteur')"
    );

    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Vérification des identifiants
    if ($user && password_verify($pass, $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['prenom'] = $user['prenom'];

        header('Location: ' . (
            $user['role'] === 'createur'
            ? 'dashboard_createur.php'
            : 'dashboard_visiteur.php'
        ));

        exit;
    }

    $error = 'Email ou mot de passe incorrect.';
}

$page_title = 'Connexion Utilisateur';

include 'includes/header.php';

?>

<div class="auth-wrap">

    <div class="auth-card">

        <p class="eyebrow">Palais Borj Bacchoche</p>

        <h1 class="mb-2">Bienvenue</h1>

        <p class="text-secondary mb-4">
            Connectez-vous pour découvrir les événements.
        </p>

        <!-- Message d'erreur -->
        <?php if ($error): ?>

            <div class="alert alert-danger">
                <?= h($error) ?>
            </div>

        <?php endif; ?>

        <!-- Formulaire de connexion -->
        <form method="post">

            <div class="mb-3">

                <label class="form-label">Email</label>

                <input
                    class="form-control"
                    type="email"
                    name="email"
                    required
                    autocomplete="email"
                >

            </div>

            <div class="mb-4">

                <label class="form-label">Mot de passe</label>

                <input
                    class="form-control"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                >

            </div>

            <button class="btn btn-olive w-100 py-2">
                Se connecter
            </button>

        </form>

        <!-- Inscription -->
        <div class="text-center mt-4">

            pas encore de compte ?

            <a href="register.php">Inscription</a>

        </div>

        <!-- Mot de passe oublié -->
        <div class="text-end mb-3 mt-3">

            <a href="forgot_password.php" class="small text-secondary">
                Mot de passe oublié ?
            </a>

        </div>

        <!-- Retour à l'accueil -->
        <div class="text-center mt-3">

            <a class="small text-secondary" href="index.php">
                Retour à l'accueil
            </a>

        </div>

    </div>

</div>

<?php include 'includes/footer.php'; ?>