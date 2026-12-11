<?php
// GET  api.php        -> JSON des N derniers messages (ordre chronologique)
// POST api.php        -> enregistre un message (pseudo pris en session)
session_start();
require __DIR__ . '/../config/db.php';
header('Content-Type: application/json; charset=utf-8');

const N_MESSAGES = 50;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo  = $_SESSION['pseudo'] ?? '';
    $contenu = trim($_POST['contenu'] ?? '');

    if ($pseudo === '') {
        http_response_code(403);
        echo json_encode(['error' => 'Choisissez un pseudo avant d\'envoyer un message.']);
        exit;
    }
    if ($contenu === '' || mb_strlen($contenu) > 500) {
        http_response_code(422);
        echo json_encode(['error' => 'Message vide ou trop long (500 caractères max).']);
        exit;
    }
    $stmt = db()->prepare('INSERT INTO messages (pseudo, contenu) VALUES (:p, :c)');
    $stmt->execute(['p' => $pseudo, 'c' => $contenu]);
    echo json_encode(['ok' => true]);
    exit;
}

// Les N plus récents, puis remis dans l'ordre chronologique
$stmt = db()->query('SELECT pseudo, contenu, created_at FROM messages ORDER BY id DESC LIMIT ' . N_MESSAGES);
echo json_encode(array_reverse($stmt->fetchAll()));
