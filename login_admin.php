<?php

require 'includes/db.php';
require 'includes/auth.php';

// Vérification de la session administrateur
if (!empty($_SESSION['user_id']) && $_SESSION['role'] === 'admin') {

    header('Location: dashboard_admin.php');
    exit;
}

$error = '';

// Traitement du formulaire de connexion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $pdo->prepare(
        "SELECT * FROM users WHERE email=? AND role='admin'"
    );

    $stmt->execute([trim($_POST['email'] ?? '')]);

    $u = $stmt->fetch();

    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $u['id'];
        $_SESSION['role'] = 'admin';
        $_SESSION['prenom'] = $u['prenom'];

        header('Location: dashboard_admin.php');
        exit;

    } else {

        $error = 'Identifiants administrateur incorrects.';
    }
}

$page_title = 'Connexion Admin';

include 'includes/header.php';

?>

<div class="auth-wrap">

    <div class="auth-card">

        <p class="eyebrow">Accès privé</p>

        <h1 class="mb-2">Administration</h1>

        <p class="text-secondary mb-4">
            Connectez-vous à votre espace de gestion.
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

                <label class="form-label">
                    Email administrateur
                </label>

                <input
                    class="form-control"
                    type="email"
                    name="email"
                    required
                >

            </div>

            <div class="mb-4">

                <label class="form-label">
                    Mot de passe
                </label>

                <input
                    class="form-control"
                    type="password"
                    name="password"
                    required
                >

            </div>
            

            <button class="btn btn-olive w-100 py-2">
                Se connecter
            </button>
            <div class="text-end mb-3">
    <a href="forgot_password.php" class="small text-secondary">
        Mot de passe oublié ?
    </a>
</div>

        </form>

        <!-- Retour à l'accueil -->
        <div class="text-center mt-3">

            <a href="index.php" class="small text-secondary">
                Retour à l'accueil
            </a>

        </div>

    </div>

</div>

<?php include 'includes/footer.php'; ?>