<?php
session_start();
require __DIR__ . '/../config/db.php';

$errors = [];

// CREATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    $nom      = trim($_POST['nom'] ?? '');
    $prix     = filter_var($_POST['prix'] ?? '', FILTER_VALIDATE_FLOAT);
    $quantite = filter_var($_POST['quantite'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);

    if ($nom === '' || mb_strlen($nom) > 100) $errors[] = "Nom obligatoire (100 caractères max).";
    if ($prix === false || $prix < 0)         $errors[] = "Prix invalide.";
    if ($quantite === false)                  $errors[] = "Quantité invalide.";

    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO produits (nom, prix, quantite) VALUES (:nom, :prix, :q)');
        $stmt->execute(['nom' => $nom, 'prix' => $prix, 'q' => $quantite]);
        $_SESSION['flash'] = "Produit « " . $nom . " » ajouté avec succès.";
        header('Location: index.php');
        exit;
    }
}

// READ + recherche + tri
$colonnes = ['id', 'nom', 'prix', 'quantite', 'created_at'];
$tri   = in_array($_GET['tri'] ?? '', $colonnes, true) ? $_GET['tri'] : 'id';
$ordre = ($_GET['ordre'] ?? 'asc') === 'desc' ? 'DESC' : 'ASC';
$q     = trim($_GET['q'] ?? '');

$stmt = db()->prepare("SELECT * FROM produits WHERE nom LIKE :q ORDER BY $tri $ordre");
$stmt->execute(['q' => "%$q%"]);
$produits = $stmt->fetchAll();

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

function lienTri(string $col, string $tri, string $ordre, string $q): string {
    $o = ($tri === $col && $ordre === 'ASC') ? 'desc' : 'asc';
    return '?' . http_build_query(['q' => $q, 'tri' => $col, 'ordre' => $o]);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>TP01 - CRUD</title><link rel="stylesheet" href="style.css"></head>
<body>
<h1>Gestion des produits</h1>

<?php if ($flash): ?><div class="flash"><?= e($flash) ?></div><?php endif; ?>
<?php foreach ($errors as $err): ?><div class="error"><?= e($err) ?></div><?php endforeach; ?>

<h2>Ajouter un produit</h2>
<form method="post">
    <input type="hidden" name="action" value="add">
    <input name="nom" placeholder="Nom" required value="<?= e($_POST['nom'] ?? '') ?>">
    <input name="prix" type="number" step="0.01" min="0" placeholder="Prix" required value="<?= e($_POST['prix'] ?? '') ?>">
    <input name="quantite" type="number" min="0" placeholder="Quantité" required value="<?= e($_POST['quantite'] ?? '') ?>">
    <button>Ajouter</button>
</form>

<h2>Liste</h2>
<form method="get">
    <input name="q" placeholder="Rechercher par nom…" value="<?= e($q) ?>">
    <button>Rechercher</button>
    <?php if ($q !== ''): ?><a href="index.php">Réinitialiser</a><?php endif; ?>
</form>

<table>
    <tr>
        <?php foreach (['id' => 'ID', 'nom' => 'Nom', 'prix' => 'Prix', 'quantite' => 'Quantité', 'created_at' => 'Créé le'] as $c => $label): ?>
            <th><a href="<?= e(lienTri($c, $tri, $ordre, $q)) ?>"><?= e($label) ?><?= $tri === $c ? ($ordre === 'ASC' ? ' ▲' : ' ▼') : '' ?></a></th>
        <?php endforeach; ?>
        <th>Actions</th>
    </tr>
    <?php foreach ($produits as $p): ?>
    <tr>
        <td><?= (int) $p['id'] ?></td>
        <td><?= e($p['nom']) ?></td>
        <td><?= e(number_format((float) $p['prix'], 2, ',', ' ')) ?></td>
        <td><?= (int) $p['quantite'] ?></td>
        <td><?= e($p['created_at']) ?></td>
        <td>
            <a class="btn" href="edit.php?id=<?= (int) $p['id'] ?>">Modifier</a>
            <form class="inline" method="post" action="delete.php"
                  onsubmit="return confirm('Supprimer ce produit ?');">
                <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                <button class="danger">Supprimer</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$produits): ?><tr><td colspan="6">Aucun produit.</td></tr><?php endif; ?>
</table>
</body>
</html>
