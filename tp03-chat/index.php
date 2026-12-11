<?php
session_start();
require __DIR__ . '/../config/db.php';

$erreur = null;

if (isset($_GET['quitter'])) {
    unset($_SESSION['pseudo']);
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pseudo'])) {
    $pseudo = trim($_POST['pseudo']);
    if (preg_match('/^[\p{L}0-9_\- ]{2,30}$/u', $pseudo)) {
        $_SESSION['pseudo'] = $pseudo;
        header('Location: index.php');
        exit;
    }
    $erreur = "Pseudo invalide (2 à 30 caractères : lettres, chiffres, espace, _ ou -).";
}
$pseudo = $_SESSION['pseudo'] ?? null;
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>TP03 - Chat</title><link rel="stylesheet" href="style.css"></head>
<body>
<h1>Salon de discussion</h1>

<?php if (!$pseudo): ?>
    <?php if ($erreur): ?><div class="error"><?= e($erreur) ?></div><?php endif; ?>
    <form method="post">
        <input name="pseudo" placeholder="Votre pseudonyme" required maxlength="30">
        <button>Entrer dans le salon</button>
    </form>
<?php else: ?>
    <p>Connecté en tant que <b><?= e($pseudo) ?></b> — <a href="?quitter=1">changer de pseudo</a></p>
    <div id="box"></div>
    <div id="err" class="error" hidden></div>
    <form id="form">
        <input id="contenu" placeholder="Votre message…" maxlength="500" autocomplete="off" required>
        <button>Envoyer</button>
        <button type="button" id="refresh">↻</button>
    </form>

<script>
const box = document.getElementById('box');
const err = document.getElementById('err');
const input = document.getElementById('contenu');

async function charger() {
    try {
        const res = await fetch('api.php', {cache: 'no-store'});
        const msgs = await res.json();
        const bas = box.scrollTop + box.clientHeight >= box.scrollHeight - 30;
        box.innerHTML = '';
        for (const m of msgs) {
            const div = document.createElement('div');
            div.className = 'msg';
            const meta = document.createElement('span');
            meta.className = 'meta';
            meta.textContent = '[' + m.created_at + '] ';
            const auteur = document.createElement('b');
            auteur.textContent = m.pseudo;
            const texte = document.createTextNode(' : ' + m.contenu); // textContent : pas de XSS
            div.append(meta, auteur, texte);
            box.appendChild(div);
        }
        if (bas) box.scrollTop = box.scrollHeight;
    } catch (e) { /* on réessaiera au prochain tick */ }
}

document.getElementById('form').addEventListener('submit', async (ev) => {
    ev.preventDefault();
    const res = await fetch('api.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: new URLSearchParams({contenu: input.value})
    });
    const data = await res.json();
    err.hidden = !data.error;
    err.textContent = data.error || '';
    if (data.ok) { input.value = ''; await charger(); box.scrollTop = box.scrollHeight; }
});

document.getElementById('refresh').addEventListener('click', charger);
charger();
setInterval(charger, 3000); // actualisation automatique toutes les 3 s
</script>
<?php endif; ?>
</body>
</html>
