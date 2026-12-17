
<?php

session_start();

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../php/connexio.php';
require_once __DIR__ . '/../php/configuracio.php';

try {

    // Comprovar les credencials de GitHub.
    if (GITHUB_CLIENT_ID === '' || GITHUB_CLIENT_SECRET === '') {
        throw new Exception('Falten les credencials de GitHub OAuth.');
    }

    // Configurar el proveïdor GitHub.
    $github = new \Hybridauth\Provider\GitHub([
        'callback' => GITHUB_CALLBACK_URL,
        'keys' => [
            'id' => GITHUB_CLIENT_ID,
            'secret' => GITHUB_CLIENT_SECRET
        ],
        'scope' => 'user:email'
    ]);

    // Iniciar o completar l'autenticació.
    $github->authenticate();

    // Obtenir les dades del perfil.
    $perfil = $github->getUserProfile();

    $idGitHub = $perfil->identifier;
    $correu = $perfil->email;

    if (empty($idGitHub) || empty($correu)) {
        throw new Exception('GitHub no ha retornat les dades necessàries. Comprova la configuració del correu del compte.');
    }

    // Buscar si el compte de GitHub ja està vinculat.
    $consulta = $connexio->prepare(
        "SELECT u.id, u.nom_usuari, u.rol
         FROM usuaris_socials s
         INNER JOIN usuaris u ON u.id = s.usuari_id
         WHERE s.proveidor = :proveidor
         AND s.id_proveidor = :id_proveidor"
    );

    $consulta->execute([
        ':proveidor' => 'GitHub',
        ':id_proveidor' => $idGitHub
    ]);

    $usuari = $consulta->fetch(PDO::FETCH_ASSOC);

    if (!$usuari) {

        // Evitar vincular automàticament comptes existents.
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
            $baseUsuari = 'github';
        }

        $nomUsuari = substr($baseUsuari, 0, 40)
            . '_' . bin2hex(random_bytes(4));

        // Crear l'usuari i vincular el compte GitHub.
        $connexio->beginTransaction();

        $consulta = $connexio->prepare(
            "INSERT INTO usuaris
             (nom_usuari, correu, contrasenya_hash, social_provider, rol)
             VALUES (:nom, :correu, NULL, 'GitHub', 'usuari')"
        );

        $consulta->execute([
            ':nom' => $nomUsuari,
            ':correu' => $correu
        ]);

        $usuariId = $connexio->lastInsertId();

        $consulta = $connexio->prepare(
            "INSERT INTO usuaris_socials
             (usuari_id, proveidor, id_proveidor)
             VALUES (:usuari_id, 'GitHub', :id_proveidor)"
        );

        $consulta->execute([
            ':usuari_id' => $usuariId,
            ':id_proveidor' => $idGitHub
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

    error_log('Error GitHub OAuth: ' . $e->getMessage());

    header('Location: ../login.php?error=github');
    exit;
}

?>
