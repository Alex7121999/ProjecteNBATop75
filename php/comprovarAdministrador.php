
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/connexio.php';

// Comprovar que l'usuari ha iniciat sessió.
if (!isset($_SESSION['usuari_id'])) {
    header('Location: ../login.php');
    exit;
}

// Comprovar el rol actual directament a la base de dades.
$consulta = $connexio->prepare(
    "SELECT rol FROM usuaris WHERE id = :id"
);

$consulta->execute([
    ':id' => $_SESSION['usuari_id']
]);

$usuari = $consulta->fetch(PDO::FETCH_ASSOC);

// Permetre l'accés només als administradors.
if (!$usuari || $usuari['rol'] !== 'administrador') {
    http_response_code(403);
    exit('Accés denegat. No tens permisos d\'administrador.');
}

// Actualitzar el rol de la sessió.
$_SESSION['rol'] = $usuari['rol'];

