
<?php

session_start();

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../php/connexio.php';
require_once __DIR__ . '/../php/configuracio.php';

try {

    // Comprovar que les credencials estan configurades.
    if (GOOGLE_CLIENT_ID === '' || GOOGLE_CLIENT_SECRET === '') {
        throw new Exception('Falten les credencials de Google OAuth.');
    }

    // Configurar el proveïdor Google.
    $google = new \Hybridauth\Provider\Google([
        'callback' => GOOGLE_CALLBACK_URL,
        'keys' => [
            'id' => GOOGLE_CLIENT_ID,
            'secret' => GOOGLE_CLIENT_SECRET
        ],
        'scope' => 'openid email profile'
    ]);

    // Iniciar o completar l'autenticació.
    $google->authenticate();

    // Obtenir les dades del perfil.
    $perfil = $google->getUserProfile();

    $idGoogle = $perfil->identifier;
    $correu = $perfil->email;

    // Comprovar que Google ha verificat el correu.
    if (
        empty($idGoogle) ||
        empty($correu) ||
        empty($perfil->emailVerified)
    ) {
        throw new Exception('Google no ha retornat un correu verificat.');
    }

    // Buscar si aquest compte de Google ja està vinculat.
    $consulta = $connexio->prepare(
        "SELECT u.id, u.nom_usuari, u.rol
         FROM usuaris_socials s
         INNER JOIN usuaris u ON u.id = s.usuari_id
         WHERE s.proveidor = :proveidor
         AND s.id_proveidor = :id_proveidor"
    );

    $consulta->execute([
        ':proveidor' => 'Google',
        ':id_proveidor' => $idGoogle
    ]);

    $usuari = $consulta->fetch(PDO::FETCH_ASSOC);

    if (!$usuari) {

        // No vincular automàticament comptes amb el mateix correu.
        $consulta = $connexio->prepare(
            "SELECT id FROM usuaris WHERE correu = :correu"
        );

        $consulta->execute([':correu' => $correu]);

        if ($consulta->fetch()) {
            header('Location: ../login.php?error=compte_existent');
            exit;
        }

        // Crear un nom d'usuari únic.
        $baseUsuari = strtolower(
            preg_replace('/[^a-zA-Z0-9_]/', '', explode('@', $correu)[0])
        );

        if ($baseUsuari === '') {
            $baseUsuari = 'google';
        }

        $nomUsuari = substr($baseUsuari, 0, 40)
            . '_' . bin2hex(random_bytes(4));

        // Crear l'usuari i vincular el compte social.
        $connexio->beginTransaction();

        $consulta = $connexio->prepare(
            "INSERT INTO usuaris
             (nom_usuari, correu, contrasenya_hash, social_provider, rol)
             VALUES (:nom, :correu, NULL, 'Google', 'usuari')"
        );

        $consulta->execute([
            ':nom' => $nomUsuari,
            ':correu' => $correu
        ]);

        $usuariId = $connexio->lastInsertId();

        $consulta = $connexio->prepare(
            "INSERT INTO usuaris_socials
             (usuari_id, proveidor, id_proveidor)
             VALUES (:usuari_id, 'Google', :id_proveidor)"
        );

        $consulta->execute([
            ':usuari_id' => $usuariId,
            ':id_proveidor' => $idGoogle
        ]);

        $connexio->commit();

        $usuari = [
            'id' => $usuariId,
            'nom_usuari' => $nomUsuari,
            'rol' => 'usuari'
        ];
    }

    // Iniciar la sessió pròpia de NBA Top 75.
    session_regenerate_id(true);

    $_SESSION['usuari_id'] = $usuari['id'];
    $_SESSION['nom_usuari'] = $usuari['nom_usuari'];
    $_SESSION['rol'] = $usuari['rol'];

    header('Location: ../Inici.php');
    exit;

} catch (Throwable $e) {

    if (isset($connexio) && $connexio->inTransaction()) {
        $connexio->rollBack();
    }

    error_log('Error Google OAuth: ' . $e->getMessage());

    header('Location: ../login.php?error=google');
    exit;
}
