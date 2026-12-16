<?php

session_start();

require_once __DIR__ . '/models/Usuari.php';

$usuariModel = new Usuari();

// Eliminar el token de recordar-me de la base de dades
if (isset($_COOKIE['recordar_token'])) {

    $tokenHash = hash('sha256', $_COOKIE['recordar_token']);

    $usuariModel->eliminarTokenRecordar($tokenHash);
}

// Eliminar la cookie
setcookie('recordar_token', '', [
    'expires' => time() - 3600,
    'path' => '/NBATOP75/',
    'httponly' => true,
    'samesite' => 'Lax'
]);

// Eliminar les variables de sessió
$_SESSION = [];

// Destruir la sessió
session_destroy();

// Tornar al login
header('Location: login.php');
exit;

?>