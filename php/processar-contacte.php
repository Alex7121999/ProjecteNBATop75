
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Carreguem les classes de PHPMailer.
require __DIR__ . '/../PHPMailer-master/src/Exception.php';
require __DIR__ . '/../PHPMailer-master/src/PHPMailer.php';
require __DIR__ . '/../PHPMailer-master/src/SMTP.php';

// Carreguem la configuració SMTP.
require __DIR__ . '/configuracio.php';

// Comprovem que el formulari s'hagi enviat mitjançant POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../contacte.php');
    exit;
}

// Recollim les dades del formulari.
$dades = [
    'nom' => trim($_POST['nom'] ?? ''),
    'correu' => trim($_POST['correu'] ?? ''),
    'missatge' => trim($_POST['missatge'] ?? '')
];

// Inicialitzem el llistat d'errors.
$errors = [];

// Comprovem que tots els camps estiguin emplenats.
foreach ($dades as $camp => $valor) {
    if ($valor === '') {
        $errors[] = "El camp $camp és obligatori.";
    }
}

// Validem la longitud dels camps.
if (strlen($dades['nom']) > 100) {
    $errors[] = "El nom no pot superar els 100 caràcters.";
}

if (strlen($dades['correu']) > 254) {
    $errors[] = "El correu electrònic no pot superar els 254 caràcters.";
}

if (strlen($dades['missatge']) > 3000) {
    $errors[] = "El missatge no pot superar els 3000 caràcters.";
}

// Validem el nom.
if ($dades['nom'] !== '' && preg_match('/[\r\n<>]/', $dades['nom'])) {
    $errors[] = "El nom conté caràcters no permesos.";
}

// Validem el correu electrònic.
if ($dades['correu'] !== '' && !filter_var($dades['correu'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = "L'adreça de correu electrònic no és vàlida.";
}

// Comprovem que el missatge no contingui caràcters nuls.
if ($dades['missatge'] !== '' && strpos($dades['missatge'], "\0") !== false) {
    $errors[] = "El missatge conté caràcters no permesos.";
}

// Si hi ha errors, tornem a mostrar el formulari.
if (!empty($errors)) {
    require __DIR__ . '/../contacte.php';
    exit;
}

// Configurem i enviem el correu.
$mail = new PHPMailer(true);

try {
    // Configuració SMTP de Gmail.
    $mail->isSMTP();
    $mail->Host = SMTP_HOST;
    $mail->SMTPAuth = true;
    $mail->Username = SMTP_USER;
    $mail->Password = SMTP_PASS;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = SMTP_PORT;

    // Configuració del remitent i destinatari.
    $mail->setFrom(SMTP_USER, 'NBA Top 75');
    $mail->addAddress(CORREU_DESTINACIO);

    // Afegim el correu de la persona que ha omplert el formulari.
    $mail->addReplyTo($dades['correu'], $dades['nom']);

    // Contingut del missatge.
    $mail->isHTML(false);
    $mail->Subject = 'Nou missatge del formulari NBA Top 75';
    $mail->Body =
        "Nom: {$dades['nom']}\n" .
        "Correu: {$dades['correu']}\n\n" .
        "Missatge:\n{$dades['missatge']}";

    // Enviem el correu.
    $mail->send();

    $missatgeInfo = 'El missatge s’ha enviat correctament.';

} catch (Exception $e) {
    $missatgeInfo = 'No s’ha pogut enviar el missatge. Revisa la configuració SMTP.';
}

// Tornem al formulari amb el resultat.
require __DIR__ . '/../contacte.php';
exit;