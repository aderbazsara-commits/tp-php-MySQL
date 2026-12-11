<?php
session_start();
require __DIR__ . '/../config/db.php'; // fonction e()
require __DIR__ . '/config.php';

$errors = [];

// ---- UPLOAD ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'upload') {
    $f = $_FILES['fichier'] ?? null;

    if (!$f || $f['error'] !== UPLOAD_ERR_OK) {
        $errors[] = UPLOAD_ERRORS[$f['error'] ?? UPLOAD_ERR_NO_FILE] ?? "Erreur d'envoi inconnue.";
    } else {
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));

        if (!isset(ALLOWED[$ext])) {
            $errors[] = "Extension non autorisée (" . implode(', ', array_keys(ALLOWED)) . ").";
        }
        if ($f['size'] > MAX_SIZE) {
            $errors[] = "Fichier trop volumineux (max " . (MAX_SIZE / 1024 / 1024) . " Mo).";
        }
        if (!$errors) {
            // Type MIME réel, détecté à partir du contenu (et non celui envoyé par le navigateur)
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
            if (!in_array($mime, ALLOWED[$ext], true)) {
                $errors[] = "Le contenu du fichier ne correspond pas à son extension ($mime).";
            }
        }
        if (!$errors) {
            // Nom unique : évite tout écrasement et neutralise le nom d'origine
            $nouveau = date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
            if (move_uploaded_file($f['tmp_name'], UPLOAD_DIR . $nouveau)) {
                $_SESSION['flash'] = "Fichier « " . basename($f['name']) . " » envoyé avec succès.";
                header('Location: index.php');
                exit;
            }
            $errors[] = "Impossible d'enregistrer le fichier sur le serveur.";
        }
    }
}

// ---- SUPPRESSION ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    $nom = basename((string) ($_POST['fichier'] ?? '')); // basename : empêche ../
    $chemin = UPLOAD_DIR . $nom;
    if ($nom !== '' && $nom[0] !== '.' && is_file($chemin) && unlink($chemin)) {
        $_SESSION['flash'] = "Fichier supprimé.";
    } else {
        $_SESSION['flash'] = "Suppression impossible.";
    }
    header('Location: index.php');
    exit;
}

// ---- LISTE ----
$fichiers = [];
foreach (scandir(UPLOAD_DIR) as $nom) {
    if ($nom[0] === '.' || !is_file(UPLOAD_DIR . $nom)) continue;
    $fichiers[] = [
        'nom'   => $nom,
        'ext'   => strtolower(pathinfo($nom, PATHINFO_EXTENSION)),
        'taille'=> filesize(UPLOAD_DIR . $nom),
        'date'  => filemtime(UPLOAD_DIR . $nom),
    ];
}
usort($fichiers, fn($a, $b) => $b['date'] <=> $a['date']);

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

function taille(int $o): string {
    return $o >= 1048576 ? round($o / 1048576, 2) . ' Mo' : round($o / 1024, 1) . ' Ko';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>TP06 - Upload</title><link rel="stylesheet" href="style.css"></head>
<body>
<h1>Gestionnaire de fichiers</h1>

<?php if ($flash): ?><div class="ok"><?= e($flash) ?></div><?php endif; ?>
<?php foreach ($errors as $err): ?><div class="error"><?= e($err) ?></div><?php endforeach; ?>

<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="action" value="upload">
    <input type="hidden" name="MAX_FILE_SIZE" value="<?= MAX_SIZE ?>">
    <input type="file" name="fichier" required>
    <button>Téléverser</button>
    <small>Max <?= MAX_SIZE / 1024 / 1024 ?> Mo — <?= e(implode(', ', array_keys(ALLOWED))) ?></small>
</form>

<h2>Fichiers (<?= count($fichiers) ?>)</h2>
<div class="grid">
<?php foreach ($fichiers as $f): $url = 'uploads/' . rawurlencode($f['nom']); ?>
    <div class="item">
        <?php if (in_array($f['ext'], ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)): ?>
            <a href="<?= e($url) ?>" target="_blank"><img src="<?= e($url) ?>" alt=""></a>
        <?php else: ?>
            <div class="doc"><?= $f['ext'] === 'pdf' ? '📄' : '📝' ?></div>
        <?php endif; ?>
        <div><?= e($f['nom']) ?></div>
        <div><?= e(taille($f['taille'])) ?></div>
        <p>
            <a class="btn" href="<?= e($url) ?>" download>Télécharger</a>
            <form method="post" style="display:inline" onsubmit="return confirm('Supprimer ce fichier ?');">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="fichier" value="<?= e($f['nom']) ?>">
                <button class="danger">Supprimer</button>
            </form>
        </p>
    </div>
<?php endforeach; ?>
<?php if (!$fichiers): ?><p>Aucun fichier pour le moment.</p><?php endif; ?>
</div>
</body>
</html>
