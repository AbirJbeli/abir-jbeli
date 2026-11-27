
<?php
require 'includes/db.php';

$message = '';
$success = false;
$token = $_GET['token'] ?? '';

if (empty($token)) {
    die("Lien invalide.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['token'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($password !== $confirm) {
        $message = "Les mots de passe ne correspondent pas.";
    } elseif (strlen($password) < 8) {
        $message = "Le mot de passe doit contenir au moins 8 caractères.";
    } else {

        $stmt = $pdo->prepare(
            "SELECT id FROM users
             WHERE reset_token = ?
             AND reset_expires > NOW()"
        );

        $stmt->execute([$token]);
        $user = $stmt->fetch();

        if ($user) {

            $newPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "UPDATE users
                 SET password = ?,
                     reset_token = NULL,
                     reset_expires = NULL
                 WHERE id = ?"
            );

            $stmt->execute([$newPassword, $user['id']]);

            $message = "Votre mot de passe a été modifié avec succès.";
            $success = true;

        } else {
            $message = "Lien invalide ou expiré.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Réinitialisation du mot de passe</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    min-height: 100vh;
    background: linear-gradient(135deg, #eee6d8, #ffffff, #ffffff);
}

.reset-card {
    max-width: 460px;
    border: none;
    border-radius: 20px;
    background: #fff;
}

.brand {
    letter-spacing: 4px;
    color: #9b815b;
    font-size: 13px;
}

.title {
    color: #3c3329;
}

.subtitle {
    color: #7d7469;
}

.form-control {
    border-radius: 10px;
    padding: 12px;
}

.form-control:focus {
    border-color: #9b815b;
    box-shadow: 0 0 0 0.2rem rgba(155,129,91,0.15);
}

.btn-borj {
    background-color: #786347;
    color: white;
    border-radius: 10px;
    padding: 12px;
    border: none;
}

.btn-borj:hover {
    background-color: #5f4d37;
    color: white;
}

.login-link {
    color: #786347;
    text-decoration: none;
}

.login-link:hover {
    text-decoration: underline;
}
</style>
</head>

<body>

<div class="container min-vh-100 d-flex justify-content-center align-items-center py-4">

    <div class="card reset-card shadow-lg w-100">

        <div class="card-body p-4 p-md-5">

            <div class="text-center mb-4">

                

                <h2 class="title fw-bold mb-3">
                    Réinitialisation
                </h2>

                <p class="subtitle">
                    Créez un nouveau mot de passe
                    pour accéder à votre compte.
                </p>

            </div>

            <?php if (!empty($message)): ?>

                <div class="alert <?= $success ? 'alert-success' : 'alert-danger' ?> text-center">
                    <?= htmlspecialchars($message) ?>
                </div>

            <?php endif; ?>

            <?php if (!$success): ?>

            <form method="POST">

                <input type="hidden" name="token"
                value="<?= htmlspecialchars($token) ?>">

                <div class="mb-3">

                    <label class="form-label">
                        Nouveau mot de passe
                    </label>

                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Minimum 8 caractères"
                           minlength="8"
                           required>

                </div>

                <div class="mb-4">

                    <label class="form-label">
                        Confirmer le mot de passe
                    </label>

                    <input type="password"
                           name="confirm_password"
                           class="form-control"
                           placeholder="Confirmer votre mot de passe"
                           minlength="8"
                           required>

                </div>

                <button type="submit"
                        class="btn btn-borj w-100">
                    Modifier le mot de passe
                </button>

            </form>

            <?php else: ?>

                <div class="text-center mt-3">

                    <a href="login.php"
                       class="btn btn-borj w-100">
                        Se connecter maintenant
                    </a>

                </div>

            <?php endif; ?>

            <div class="text-center mt-4">

                <a href="login.php" class="login-link small">
                    Retour à la connexion
                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>
