
<?php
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
    require '../contacte.php';
    exit;
}

// Si tot és correcte, mostrem un missatge de confirmació.
$missatgeInfo = 'Les dades s’han validat correctament. L’enviament del correu encara està pendent de configurar.';

require '../contacte.php';
exit;
