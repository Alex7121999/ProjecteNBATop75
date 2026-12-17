
<?php

session_start();

require_once __DIR__ . '/../models/Usuari.php';
require_once __DIR__ . '/../php/configuracio.php';

// Comprovar que el formulari s'ha enviat per POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../login.php');
    exit;
}

// Recollir les dades del formulari.
$nomUsuari = trim($_POST['user'] ?? '');
$contrasenya = $_POST['password'] ?? '';
$recordar = isset($_POST['recordar']) && $_POST['recordar'] === '1';

// Comprovar que els camps no estiguin buits.
if ($nomUsuari === '' || $contrasenya === '') {
    header('Location: ../login.php?error=camps_buits');
    exit;
}

// ==========================================
// VERIFICACIÓ GOOGLE reCAPTCHA v2
// ==========================================

$recaptchaResposta = $_POST['g-recaptcha-response'] ?? '';

if ($recaptchaResposta === '') {
    header('Location: ../login.php?error=recaptcha');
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
    header('Location: ../login.php?error=recaptcha');
    exit;
}

$resultatGoogle = json_decode($respostaGoogle, true);

if (
    !is_array($resultatGoogle) ||
    empty($resultatGoogle['success'])
) {
    header('Location: ../login.php?error=recaptcha');
    exit;
}

// ==========================================
// COMPROVACIÓ DE L'USUARI
// ==========================================

$usuariModel = new Usuari();

$usuari = $usuariModel->obtenirPerNomUsuari($nomUsuari);

// Comprovar que l'usuari existeixi.
if (!$usuari) {
    header('Location: ../login.php?error=credencials_incorrectes');
    exit;
}

// Comprovar si és un compte d'autenticació social.
if (!empty($usuari['social_provider'])) {
    header(
        'Location: ../login.php?error=login_social&proveidor=' .
            urlencode($usuari['social_provider'])
    );
    exit;
}

// Comprovar la contrasenya dels comptes tradicionals.
if (
    empty($usuari['contrasenya_hash']) ||
    !password_verify($contrasenya, $usuari['contrasenya_hash'])
) {
    header('Location: ../login.php?error=credencials_incorrectes');
    exit;
}

// ==========================================
// CREAR UNA SESSIÓ SEGURA
// ==========================================

session_regenerate_id(true);

$_SESSION['usuari_id'] = $usuari['id'];
$_SESSION['nom_usuari'] = $usuari['nom_usuari'];
$_SESSION['rol'] = $usuari['rol'];

// ==========================================
// GESTIONAR L'OPCIÓ RECORDAR-ME
// ==========================================

if ($recordar) {

    // Generar un token aleatori.
    $token = bin2hex(random_bytes(32));

    // Guardar només el hash del token a la base de dades.
    $tokenHash = hash('sha256', $token);

    // Data d'expiració: 30 dies.
    $expiracio = time() + (30 * 24 * 60 * 60);

    $dataExpiracio = date('Y-m-d H:i:s', $expiracio);

    // Guardar el token associat a l'usuari.
    $usuariModel->guardarTokenRecordar(
        $usuari['id'],
        $tokenHash,
        $dataExpiracio
    );

    // Crear la cookie.
    setcookie('recordar_token', $token, [
        'expires' => $expiracio,
        'path' => '/NBATOP75/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
} else {

    // Si no es marca Recordar-me, eliminar la cookie anterior.
    if (isset($_COOKIE['recordar_token'])) {

        $tokenHash = hash('sha256', $_COOKIE['recordar_token']);

        $usuariModel->eliminarTokenRecordar($tokenHash);
    }

    setcookie('recordar_token', '', [
        'expires' => time() - 3600,
        'path' => '/NBATOP75/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}

// Redirigir a la pàgina principal.
header('Location: ../Inici.php');
exit;

?>
