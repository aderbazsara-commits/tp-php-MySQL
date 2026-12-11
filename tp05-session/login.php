<?php
session_start();
require __DIR__ . '/../config/db.php';

// Déjà connecté -> espace membre
if (!empty($_SESSION['user_id'])) {
    header('Location: profil.php');
    exit;
}

$erreur   = null;
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    $stmt = db()->prepare('SELECT id, username, nom_complet, password_hash FROM users WHERE username = :u');
    $stmt->execute(['u' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true); // protège contre la fixation de session
        $_SESSION['user_id']  = (int) $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nom']      = $user['nom_complet'];
        header('Location: profil.php');
        exit;
    }
    $erreur = "Identifiant ou mot de passe incorrect."; // message volontairement générique
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>TP05 - Connexion</title><link rel="stylesheet" href="style.css"></head>
<body>
<h1>Connexion</h1>
<?php if (isset($_GET['logout'])): ?><div class="ok">Vous avez été déconnecté.</div><?php endif; ?>
<?php if ($erreur): ?><div class="error"><?= e($erreur) ?></div><?php endif; ?>
<form method="post">
    <label>Identifiant<input name="username" required value="<?= e($username) ?>"></label>
    <label>Mot de passe<input name="password" type="password" required></label>
    <button>Se connecter</button>
</form>
<p><small>Compte de test : <code>admin</code> / <code>Admin@123</code></small></p>
</body>
</html>
