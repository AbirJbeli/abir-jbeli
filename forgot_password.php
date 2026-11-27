
<?php
require 'includes/db.php';

function h($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

$message='Si cette adresse est associée à un compte, un lien de réinitialisation a été créé.';
$demoLink='';

if($_SERVER['REQUEST_METHOD']==='POST'){
 $email=trim($_POST['email']??'');
 $stmt=$pdo->prepare("SELECT id FROM users WHERE email=? AND role IN ('createur','visiteur')");
 $stmt->execute([$email]);
 $user=$stmt->fetch();

 if($user){
  $token=bin2hex(random_bytes(32));
  $hash=hash('sha256',$token);
  $expires=date('Y-m-d H:i:s',time()+3600);

  $pdo->prepare('DELETE FROM password_resets WHERE user_id=?')->execute([$user['id']]);

  $pdo->prepare('INSERT INTO password_resets (user_id, token_hash, expires_at) VALUES (?, ?, ?)')->execute([$user['id'],$hash,$expires]);

  // Mode local de démonstration : le lien s'affiche ici. En production, envoyer par email.
  $demoLink='reset_password.php?token='.$token;
 }
}

$page_title='Mot de passe oublié';
include 'includes/header.php';
?>

<div class="auth-wrap">
<div class="auth-card">
<p class="eyebrow">Palais Borj Bacchoche</p>
<h1 class="mb-2">Mot de passe oublié</h1>
<p class="text-secondary mb-4">Entrez votre email pour créer un nouveau mot de passe.</p>

<form method="post">
<div class="mb-3">
<label class="form-label">Email</label>
<input class="form-control" type="email" name="email" required>
</div>

<button class="btn btn-olive w-100 py-2">Envoyer le lien</button>
</form>

<?php if($_SERVER['REQUEST_METHOD']==='POST'):?>
<div class="alert alert-info mt-3"><?=h($message)?></div>

<?php if($demoLink):?>
<div class="alert alert-warning">
<strong>Mode local de test :</strong> cliquez sur le lien (en production, il sera envoyé par email).
<br>
<a href="<?=h($demoLink)?>">Réinitialiser mon mot de passe</a>
</div>
<?php endif;endif;?>

<div class="text-center mt-3">
<a href="login.php">Retour à la connexion</a>
</div>
</div>
</div>

<?php include 'includes/footer.php'; ?>
