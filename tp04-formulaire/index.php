<?php
require __DIR__ . '/../config/db.php'; // fonction e()

$errors = [];
$values = ['nom' => '', 'email' => '', 'telephone' => '', 'age' => '', 'message' => ''];
$recap  = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Assainissement : trim + suppression des caractères de contrôle
    $clean = fn(string $k): string => trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', (string) filter_input(INPUT_POST, $k, FILTER_UNSAFE_RAW)));

    $nom       = $clean('nom');
    $email     = $clean('email');
    $telephone = $clean('telephone');
    $age       = $clean('age');
    $message   = $clean('message');
    $password  = (string) ($_POST['password'] ?? '');
    $confirm   = (string) ($_POST['confirm'] ?? '');

    // Valeurs valides conservées (le mot de passe n'est jamais ré-affiché)
    $values = compact('nom', 'email', 'telephone', 'age', 'message');

    // Nom
    if ($nom === '') {
        $errors['nom'] = "Le nom est obligatoire.";
    } elseif (!preg_match('/^[\p{L}][\p{L}\' \-]{1,59}$/u', $nom)) {
        $errors['nom'] = "Nom invalide (2 à 60 lettres, espaces, apostrophes ou tirets).";
    }

    // E-mail
    if ($email === '') {
        $errors['email'] = "L'e-mail est obligatoire.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Format d'e-mail invalide.";
    }

    // Téléphone (optionnel) : format marocain ou international simple
    if ($telephone !== '' && !preg_match('/^(\+212|0)[5-7][0-9]{8}$/', $telephone)) {
        $errors['telephone'] = "Format attendu : 0612345678 ou +212612345678.";
    }

    // Âge (optionnel)
    if ($age !== '' && filter_var($age, FILTER_VALIDATE_INT, ['options' => ['min_range' => 16, 'max_range' => 120]]) === false) {
        $errors['age'] = "L'âge doit être un entier entre 16 et 120.";
    }

    // Mot de passe robuste
    if ($password === '') {
        $errors['password'] = "Le mot de passe est obligatoire.";
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/', $password)) {
        $errors['password'] = "Au moins 8 caractères avec majuscule, minuscule, chiffre et caractère spécial.";
    }
    if ($confirm !== $password) {
        $errors['confirm'] = "Les mots de passe ne correspondent pas.";
    }

    // Message
    if ($message === '') {
        $errors['message'] = "Le message est obligatoire.";
    } elseif (mb_strlen($message) < 10 || mb_strlen($message) > 1000) {
        $errors['message'] = "Le message doit contenir entre 10 et 1000 caractères.";
    }

    if (!$errors) {
        // Ici : en production, enregistrer en base avec password_hash() + requête préparée.
        $recap = $values;
        $values = ['nom' => '', 'email' => '', 'telephone' => '', 'age' => '', 'message' => ''];
    }
}

function champErreur(array $errors, string $k): string {
    return isset($errors[$k]) ? '<div class="err">' . e($errors[$k]) . '</div>' : '';
}
function classe(array $errors, string $k): string {
    return isset($errors[$k]) ? ' class="invalid"' : '';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>TP04 - Formulaire</title><link rel="stylesheet" href="style.css"></head>
<body>
<h1>Inscription / Contact</h1>

<?php if ($recap): ?>
    <div class="recap">
        <h2>Inscription validée ✔</h2>
        <p><b>Nom :</b> <?= e($recap['nom']) ?></p>
        <p><b>E-mail :</b> <?= e($recap['email']) ?></p>
        <p><b>Téléphone :</b> <?= e($recap['telephone'] ?: '—') ?></p>
        <p><b>Âge :</b> <?= e($recap['age'] ?: '—') ?></p>
        <p><b>Message :</b><br><?= nl2br(e($recap['message'])) ?></p>
    </div>
    <p><a href="index.php">Nouveau formulaire</a></p>
<?php else: ?>
<form method="post" novalidate>
    <label for="nom">Nom complet *</label>
    <input id="nom" name="nom"<?= classe($errors, 'nom') ?> value="<?= e($values['nom']) ?>">
    <?= champErreur($errors, 'nom') ?>

    <label for="email">E-mail *</label>
    <input id="email" name="email" type="email"<?= classe($errors, 'email') ?> value="<?= e($values['email']) ?>">
    <?= champErreur($errors, 'email') ?>

    <label for="telephone">Téléphone</label>
    <input id="telephone" name="telephone"<?= classe($errors, 'telephone') ?> value="<?= e($values['telephone']) ?>">
    <?= champErreur($errors, 'telephone') ?>

    <label for="age">Âge</label>
    <input id="age" name="age"<?= classe($errors, 'age') ?> value="<?= e($values['age']) ?>">
    <?= champErreur($errors, 'age') ?>

    <label for="password">Mot de passe *</label>
    <input id="password" name="password" type="password"<?= classe($errors, 'password') ?>>
    <?= champErreur($errors, 'password') ?>

    <label for="confirm">Confirmer le mot de passe *</label>
    <input id="confirm" name="confirm" type="password"<?= classe($errors, 'confirm') ?>>
    <?= champErreur($errors, 'confirm') ?>

    <label for="message">Message *</label>
    <textarea id="message" name="message" rows="4" style="width:100%;box-sizing:border-box"><?= e($values['message']) ?></textarea>
    <?= champErreur($errors, 'message') ?>

    <button>Envoyer</button>
</form>
<?php endif; ?>
</body>
</html>
