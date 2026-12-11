<?php
const UPLOAD_DIR = __DIR__ . '/uploads/';
const MAX_SIZE   = 2 * 1024 * 1024; // 2 Mo

// extension => types MIME acceptés
const ALLOWED = [
    'jpg'  => ['image/jpeg'],
    'jpeg' => ['image/jpeg'],
    'png'  => ['image/png'],
    'gif'  => ['image/gif'],
    'webp' => ['image/webp'],
    'pdf'  => ['application/pdf'],
    'txt'  => ['text/plain'],
];

const UPLOAD_ERRORS = [
    UPLOAD_ERR_INI_SIZE   => "Le fichier dépasse upload_max_filesize (php.ini).",
    UPLOAD_ERR_FORM_SIZE  => "Le fichier dépasse la taille maximale du formulaire.",
    UPLOAD_ERR_PARTIAL    => "Le fichier n'a été que partiellement envoyé.",
    UPLOAD_ERR_NO_FILE    => "Aucun fichier n'a été sélectionné.",
    UPLOAD_ERR_NO_TMP_DIR => "Dossier temporaire manquant sur le serveur.",
    UPLOAD_ERR_CANT_WRITE => "Échec d'écriture sur le disque.",
    UPLOAD_ERR_EXTENSION  => "Envoi bloqué par une extension PHP.",
];
