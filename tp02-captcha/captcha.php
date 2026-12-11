<?php
// Génère une image CAPTCHA (extension GD requise) et stocke le code en session.
session_start();

$alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789'; // sans caractères ambigus (0/O, 1/l/I)
$code = '';
for ($i = 0; $i < 6; $i++) {
    $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
}
$_SESSION['captcha'] = $code;

$w = 180; $h = 56;
$img = imagecreatetruecolor($w, $h);
$bg = imagecolorallocate($img, 243, 244, 246);
imagefilledrectangle($img, 0, 0, $w, $h, $bg);

// Bruit : lignes et points
for ($i = 0; $i < 6; $i++) {
    $c = imagecolorallocate($img, random_int(120, 200), random_int(120, 200), random_int(120, 200));
    imageline($img, random_int(0, $w), random_int(0, $h), random_int(0, $w), random_int(0, $h), $c);
}
for ($i = 0; $i < 150; $i++) {
    $c = imagecolorallocate($img, random_int(100, 220), random_int(100, 220), random_int(100, 220));
    imagesetpixel($img, random_int(0, $w - 1), random_int(0, $h - 1), $c);
}

// Texte : police GD intégrée, taille 5, caractères décalés verticalement
$x = 14;
foreach (str_split($code) as $char) {
    $c = imagecolorallocate($img, random_int(0, 90), random_int(0, 90), random_int(0, 90));
    imagestring($img, 5, $x, random_int(10, 32), $char, $c);
    $x += 26;
}

header('Content-Type: image/png');
header('Cache-Control: no-store, no-cache, must-revalidate');
imagepng($img);
imagedestroy($img);
