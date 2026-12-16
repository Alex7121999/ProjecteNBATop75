
<?php

session_start();

require_once __DIR__ . '/../models/Usuari.php';

// Comprovar que el formulari s'ha enviat per POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../login.php');
    exit;
}

// Recollir les dades del formulari
$nomUsuari = trim($_POST['user'] ?? '');
$contrasenya = $_POST['password'] ?? '';

// Comprovar que els camps no estiguin buits
if ($nomUsuari === '' || $contrasenya === '') {
    header('Location: ../login.php?error=camps_buits');
    exit;
}

// Buscar l'usuari a la base de dades
$usuariModel = new Usuari();
$usuari = $usuariModel->obtenirPerNomUsuari($nomUsuari);

// Comprovar que existeixi i que la contrasenya sigui correcta
if (!$usuari || !password_verify($contrasenya, $usuari['contrasenya_hash'])) {
    header('Location: ../login.php?error=credencials_incorrectes');
    exit;
}

// Crear una sessió segura per a l'usuari
session_regenerate_id(true);

$_SESSION['usuari_id'] = $usuari['id'];
$_SESSION['nom_usuari'] = $usuari['nom_usuari'];

// Redirigir a la pàgina principal
header('Location: ../Inici.php');
exit;

?>
