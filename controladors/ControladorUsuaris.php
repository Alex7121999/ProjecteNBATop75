
<?php

require_once __DIR__ . '/../models/Usuari.php';

// Només permetre peticions POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../register.php');
    exit;
}

// Recuperar les dades del formulari
$nomUsuari = trim($_POST['user'] ?? '');
$correu = trim($_POST['email'] ?? '');
$contrasenya = $_POST['password'] ?? '';
$repetirContrasenya = $_POST['repeat-password'] ?? '';

// Validar que tots els camps estiguin informats
if (
    $nomUsuari === '' ||
    $correu === '' ||
    $contrasenya === '' ||
    $repetirContrasenya === ''
) {
    header('Location: ../register.php?error=camps_buits');
    exit;
}

// Validar la longitud del nom d'usuari
if (strlen($nomUsuari) < 3 || strlen($nomUsuari) > 50) {
    header('Location: ../register.php?error=usuari_invalid');
    exit;
}

// Validar el format del correu
if (!filter_var($correu, FILTER_VALIDATE_EMAIL)) {
    header('Location: ../register.php?error=correu_invalid');
    exit;
}

// Validar la longitud de la contrasenya
if (strlen($contrasenya) < 8) {
    header('Location: ../register.php?error=contrasenya_curta');
    exit;
}

// Comprovar que les contrasenyes coincideixin
if ($contrasenya !== $repetirContrasenya) {
    header('Location: ../register.php?error=contrasenyes_diferents');
    exit;
}

try {

    $modelUsuari = new Usuari();

    // Comprovar si l'usuari o el correu ja existeixen
    if ($modelUsuari->existeixUsuari($nomUsuari, $correu)) {
        header('Location: ../register.php?error=usuari_existent');
        exit;
    }

    // Registrar l'usuari
    $modelUsuari->registrar(
        $nomUsuari,
        $correu,
        $contrasenya
    );

    // Redirigir al login quan el registre sigui correcte
    header('Location: ../login.php?registre=correcte');
    exit;

} catch (PDOException $e) {

    // Gestionar possibles duplicats de la base de dades
    if ($e->getCode() === '23000') {
        header('Location: ../register.php?error=usuari_existent');
        exit;
    }

    // Error general
    error_log($e->getMessage());

    header('Location: ../register.php?error=general');
    exit;
}

?>
