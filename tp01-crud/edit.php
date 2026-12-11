<?php
session_start();
require __DIR__ . '/../config/db.php';

$id = filter_var($_GET['id'] ?? $_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) { header('Location: index.php'); exit; }

$stmt = db()->prepare('SELECT * FROM produits WHERE id = :id');
$stmt->execute(['id' => $id]);
$produit = $stmt->fetch();
if (!$produit) { $_SESSION['flash'] = "Produit introuvable."; header('Location: index.php'); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom      = trim($_POST['nom'] ?? '');
    $prix     = filter_var($_POST['prix'] ?? '', FILTER_VALIDATE_FLOAT);
    $quantite = filter_var($_POST['quantite'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);

    if ($nom === '' || mb_strlen($nom) > 100) $errors[] = "Nom obligatoire (100 caractères max).";
    if ($prix === false || $prix < 0)         $errors[] = "Prix invalide.";
    if ($quantite === false)                  $errors[] = "Quantité invalide.";

    if (!$errors) {
        $stmt = db()->prepare('UPDATE produits SET nom = :nom, prix = :prix, quantite = :q WHERE id = :id');
        $stmt->execute(['nom' => $nom, 'prix' => $prix, 'q' => $quantite, 'id' => $id]);
        $_SESSION['flash'] = "Produit mis à jour.";
        header('Location: index.php');
        exit;
    }
    $produit = ['nom' => $_POST['nom'] ?? '', 'prix' => $_POST['prix'] ?? '', 'quantite' => $_POST['quantite'] ?? ''];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Modifier un produit</title><link rel="stylesheet" href="style.css"></head>
<body>
<h1>Modifier le produit #<?= (int) $id ?></h1>
<?php foreach ($errors as $err): ?><div class="error"><?= e($err) ?></div><?php endforeach; ?>
<form method="post">
    <input type="hidden" name="id" value="<?= (int) $id ?>">
    <input name="nom" required value="<?= e($produit['nom']) ?>">
    <input name="prix" type="number" step="0.01" min="0" required value="<?= e($produit['prix']) ?>">
    <input name="quantite" type="number" min="0" required value="<?= e($produit['quantite']) ?>">
    <button>Enregistrer</button>
    <a href="index.php">Annuler</a>
</form>
</body>
</html>
