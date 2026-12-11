<?php
session_start();

$_SESSION = [];          // nettoie les variables
session_unset();

if (ini_get('session.use_cookies')) {   // supprime aussi le cookie de session
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();

header('Location: login.php?logout=1');
exit;
