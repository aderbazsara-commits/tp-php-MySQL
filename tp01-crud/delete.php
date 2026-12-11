<?php
session_start();
require __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = db()->prepare('DELETE FROM produits WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $_SESSION['flash'] = $stmt->rowCount() ? "Produit supprimé." : "Produit introuvable.";
    }
}
header('Location: index.php');
exit;
