
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Carregar el model i PHPMailer.
require_once __DIR__ . '/../models/Usuari.php';

require_once __DIR__ . '/../PHPMailer-master/src/Exception.php';
require_once __DIR__ . '/../PHPMailer-master/src/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer-master/src/SMTP.php';

require_once __DIR__ . '/../php/configuracio.php';

session_start();

// Només acceptem peticions POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../recuperar_contrasenya.php');
    exit;
}

// Recollir i validar el correu.
$correu = trim($_POST['correu'] ?? '');

if (
    $correu === '' ||
    strlen($correu) > 254 ||
    !filter_var($correu, FILTER_VALIDATE_EMAIL)
) {
    $_SESSION['missatge_recuperacio'] =
        'Introdueix una adreça de correu electrònic vàlida.';

    header('Location: ../recuperar_contrasenya.php');
    exit;
}

$usuariModel = new Usuari();
$usuari = $usuariModel->obtenirPerCorreu($correu);

// Missatge genèric per no revelar si un correu està registrat.
$_SESSION['missatge_recuperacio'] =
    'Si el correu està associat a un compte, rebràs un missatge amb les instruccions de recuperació.';

// Només permetre la recuperació als comptes tradicionals.
if ($usuari && empty($usuari['social_provider'])) {

    try {

        // Generar un token aleatori.
        $token = bin2hex(random_bytes(32));

        // Guardar només el hash del token.
        $tokenHash = hash('sha256', $token);

        // El token caducarà al cap d'una hora.
        $dataExpiracio = date('Y-m-d H:i:s', time() + 3600);

        // Eliminar tokens de recuperació anteriors.
        $usuariModel->eliminarTokensRecuperacioUsuari($usuari['id']);

        // Guardar el nou token.
        $usuariModel->guardarTokenRecuperacio(
            $usuari['id'],
            $tokenHash,
            $dataExpiracio
        );

        // Crear l'enllaç de recuperació.
        $enllac = 'http://' . $_SERVER['HTTP_HOST']
            . '/NBATOP75/restablir_contrasenya.php?token='
            . urlencode($token);

        // Configurar PHPMailer.
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USER;
        $mail->Password = SMTP_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = SMTP_PORT;

        // Remitent i destinatari.
        $mail->setFrom(SMTP_USER, 'NBA Top 75');
        $mail->addAddress($usuari['correu']);

        // Contingut del correu.
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';
        $mail->Subject = 'Recuperació de contrasenya - NBA Top 75';

        $mail->Body = '
            <h2>Recuperació de contrasenya</h2>

            <p>Hola ' .
            htmlspecialchars($usuari['nom_usuari'], ENT_QUOTES, 'UTF-8') .
            ',</p>

            <p>Has sol·licitat recuperar la contrasenya del teu compte de NBA Top 75.</p>

            <p>
                <a href="' . htmlspecialchars($enllac, ENT_QUOTES, 'UTF-8') . '">
                    Recuperar la contrasenya
                </a>
            </p>

            <p>Aquest enllaç caducarà al cap d\'una hora.</p>

            <p>Si no has sol·licitat aquesta recuperació, pots ignorar aquest correu.</p>
        ';

        $mail->AltBody =
            "Per recuperar la contrasenya, visita aquest enllaç:\n"
            . $enllac
            . "\nL'enllaç caducarà al cap d'una hora.";

        $mail->send();
    } catch (Exception $e) {

        // Registrar l'error sense mostrar informació tècnica a l'usuari.
        error_log('Error enviant el correu de recuperació: ' . $e->getMessage());
    } catch (Throwable $e) {

        error_log('Error en la recuperació de contrasenya: ' . $e->getMessage());
    }
}

// Tornar al formulari.
header('Location: ../recuperar_contrasenya.php');
exit;

?>
