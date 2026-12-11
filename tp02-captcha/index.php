<?php
session_start();
require __DIR__ . '/../config/db.php'; // pour la fonction e()

$message = null;
$erreur  = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $saisie   = trim($_POST['captcha'] ?? '');
    $attendu  = $_SESSION['captcha'] ?? '';
    unset($_SESSION['captcha']); // un code ne sert qu'une seule fois

    // Comparaison stricte, sensible à la casse, en temps constant
    if ($attendu !== '' && hash_equals($attendu, $saisie)) {
        $nom = trim($_POST['nom'] ?? '');
        $message = "CAPTCHA valide ✔ Merci " . $nom . ", votre message a été traité.";
    } else {
        $erreur = "Code incorrect. Un nouveau code a été généré.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>TP02 - CAPTCHA</title><link rel="stylesheet" href="style.css"></head>
<body>
<h1>Formulaire protégé</h1>

<?php if ($message): ?><div class="ok"><?= e($message) ?></div><?php endif; ?>
<?php if ($erreur): ?><div class="error"><?= e($erreur) ?></div><?php endif; ?>

<form method="post">
    <label>Nom<br><input name="nom" required value="<?= e($_POST['nom'] ?? '') ?>"></label><br>
    <label>Message<br><textarea name="msg" rows="3" cols="40"><?= e($_POST['msg'] ?? '') ?></textarea></label>

    <p>Recopiez le code (majuscules/minuscules respectées) :</p>
    <div class="row">
        <img id="captcha-img" src="captcha.php?t=<?= time() ?>" alt="CAPTCHA" width="180" height="56">
        <button type="button" onclick="document.getElementById('captcha-img').src='captcha.php?t='+Date.now()">↻ Nouveau code</button>
    </div>
    <input name="captcha" autocomplete="off" required placeholder="Code">
    <br><button>Envoyer</button>
</form>
</body>
</html>
