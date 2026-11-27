<?php

require 'includes/db.php';
require 'includes/auth.php';

$count = (int)$pdo->query(
    "SELECT COUNT(*) FROM users WHERE role='admin'"
)->fetchColumn();

$error = '';

if ($count > 0) {

    $blocked = true;

} else {

    $blocked = false;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm'] ?? '';

        if (
            !$nom ||
            !$prenom ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($password) < 8 ||
            $password !== $confirm
        ) {

            $error = 'Vérifiez les champs et choisissez un mot de passe d\'au moins 8 caractères.';

        } else {

            $stmt = $pdo->prepare(
                "INSERT INTO users(nom,prenom,email,password,role)
                 VALUES(?,?,?,?,'admin')"
            );

            $stmt->execute([
                $nom,
                $prenom,
                $email,
                password_hash($password, PASSWORD_DEFAULT)
            ]);

            $blocked = true;
        }
    }
}

$page_title = 'Installation Admin';

include 'includes/header.php';

?>

<div class="auth-wrap">

    <div class="auth-card">

        <p class="eyebrow">
            Configuration initiale
        </p>

        <h1>Créer le compte Admin</h1>

        <?php if ($blocked): ?>

            <div class="alert alert-success">

                Le compte administrateur existe déjà (ou vient d'être créé).
                Supprimez ce fichier <code>create_admin.php</code> de votre projet pour plus de sécurité.

            </div>

            <a href="login_admin.php" class="btn btn-olive w-100">
                Connexion Admin
            </a>

        <?php else: ?>

            <?php if ($error): ?>

                <div class="alert alert-danger">
                    <?= h($error) ?>
                </div>

            <?php endif; ?>

            <p class="text-secondary">
                Utilisez cette page une seule fois pour créer le premier compte administrateur.
            </p>

            <form method="post">

                <div class="mb-3">

                    <label class="form-label">Nom</label>

                    <input
                        name="nom"
                        class="form-control"
                        required
                    >

                </div>

                <div class="mb-3">

                    <label class="form-label">Prénom</label>

                    <input
                        name="prenom"
                        class="form-control"
                        required
                    >

                </div>

                <div class="mb-3">

                    <label class="form-label">Email admin</label>

                    <input
                        name="email"
                        type="email"
                        class="form-control"
                        required
                    >

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Mot de passe (8 caractères minimum)
                    </label>

                    <input
                        name="password"
                        type="password"
                        minlength="8"
                        class="form-control"
                        required
                    >

                </div>

                <div class="mb-4">

                    <label class="form-label">
                        Confirmer le mot de passe
                    </label>

                    <input
                        name="confirm"
                        type="password"
                        minlength="8"
                        class="form-control"
                        required
                    >

                </div>

                <button class="btn btn-olive w-100">
                    Créer Admin
                </button>

            </form>

        <?php endif; ?>

    </div>

</div>

<?php include 'includes/footer.php'; ?>