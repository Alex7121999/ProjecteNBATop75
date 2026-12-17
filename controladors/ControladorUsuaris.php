
<?php

require_once __DIR__ . '/../models/Usuari.php';
require_once __DIR__ . '/../php/configuracio.php';

// Només permetre peticions POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../register.php');
    exit;
}

// Recuperar les dades del formulari.
$nomUsuari = trim($_POST['user'] ?? '');
$correu = trim($_POST['email'] ?? '');
$contrasenya = $_POST['password'] ?? '';
$repetirContrasenya = $_POST['repeat-password'] ?? '';

// Validar que tots els camps estiguin informats.
if (
    $nomUsuari === '' ||
    $correu === '' ||
    $contrasenya === '' ||
    $repetirContrasenya === ''
) {
    header('Location: ../register.php?error=camps_buits');
    exit;
}

// Validar la longitud del nom d'usuari.
if (strlen($nomUsuari) < 3 || strlen($nomUsuari) > 50) {
    header('Location: ../register.php?error=usuari_invalid');
    exit;
}

// Validar el format del correu.
if (!filter_var($correu, FILTER_VALIDATE_EMAIL)) {
    header('Location: ../register.php?error=correu_invalid');
    exit;
}

// Validar la longitud de la contrasenya.
if (strlen($contrasenya) < 8) {
    header('Location: ../register.php?error=contrasenya_curta');
    exit;
}

// Comprovar que les contrasenyes coincideixin.
if ($contrasenya !== $repetirContrasenya) {
    header('Location: ../register.php?error=contrasenyes_diferents');
    exit;
}

// ==========================================
// VERIFICACIÓ GOOGLE reCAPTCHA v2
// ==========================================

$recaptchaResposta = $_POST['g-recaptcha-response'] ?? '';

if ($recaptchaResposta === '') {
    header('Location: ../register.php?error=recaptcha');
    exit;
}

$recaptchaDades = [
    'secret' => RECAPTCHA_SECRET_KEY,
    'response' => $recaptchaResposta,
    'remoteip' => $_SERVER['REMOTE_ADDR'] ?? ''
];

$opcions = [
    'http' => [
        'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
        'method' => 'POST',
        'content' => http_build_query($recaptchaDades),
        'timeout' => 10
    ]
];

$context = stream_context_create($opcions);

$respostaGoogle = @file_get_contents(
    'https://www.google.com/recaptcha/api/siteverify',
    false,
    $context
);

if ($respostaGoogle === false) {
    error_log('No s’ha pogut contactar amb el servei de Google reCAPTCHA.');
    header('Location: ../register.php?error=recaptcha');
    exit;
}

$resultatGoogle = json_decode($respostaGoogle, true);

if (
    !is_array($resultatGoogle) ||
    empty($resultatGoogle['success'])
) {
    header('Location: ../register.php?error=recaptcha');
    exit;
}

// ==========================================
// REGISTRE DE L'USUARI
// ==========================================

try {

    $modelUsuari = new Usuari();

    // Comprovar si l'usuari o el correu ja existeixen.
    if ($modelUsuari->existeixUsuari($nomUsuari, $correu)) {
        header('Location: ../register.php?error=usuari_existent');
        exit;
    }

    // Registrar l'usuari.
    $modelUsuari->registrar(
        $nomUsuari,
        $correu,
        $contrasenya
    );

    // Redirigir al login quan el registre sigui correcte.
    header('Location: ../login.php?registre=correcte');
    exit;

} catch (PDOException $e) {

    // Gestionar possibles duplicats de la base de dades.
    if ($e->getCode() === '23000') {
        header('Location: ../register.php?error=usuari_existent');
        exit;
    }

    // Error general.
    error_log($e->getMessage());

    header('Location: ../register.php?error=general');
    exit;
}

?>
