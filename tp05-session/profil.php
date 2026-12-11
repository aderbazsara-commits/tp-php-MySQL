<?php
require __DIR__ . '/auth.php';

$stmt = db()->prepare('SELECT username, nom_complet, email, created_at FROM users WHERE id = :id');
$stmt->execute(['id' => $_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) { // compte supprimé entre-temps
    header('Location: logout.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Espace membre</title><link rel="stylesheet" href="style.css"></head>
<body>
<h1>Bienvenue, <?= e($user['nom_complet']) ?> 👋</h1>
<div class="card">
    <p><b>Identifiant :</b> <?= e($user['username']) ?></p>
    <p><b>E-mail :</b> <?= e($user['email']) ?></p>
    <p><b>Membre depuis :</b> <?= e($user['created_at']) ?></p>
</div>
<p><a class="btn" href="logout.php">Se déconnecter</a></p>
</body>
</html>
