
<?php

require_once __DIR__ . '/../models/Jugador.php';

$modelJugador = new Jugador();

// Consultar tots els jugadors
$jugadors = $modelJugador->obtenirTots();

// Consultar tots els equips disponibles
$equips = $modelJugador->obtenirTotsElsEquips();

// Consultar un jugador concret
$jugador = null;

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $jugador = $modelJugador->obtenirPerId($id);
}


// CREAR UN JUGADOR
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear'])) {

    $dades = [
        'nom' => trim($_POST['nom'] ?? ''),
        'cognoms' => trim($_POST['cognoms'] ?? ''),
        'posicio' => trim($_POST['posicio'] ?? ''),
        'any_naixement' => ($_POST['any_naixement'] ?? '') ?: null,
        'nacionalitat' => trim($_POST['nacionalitat'] ?? ''),
        'biografia' => trim($_POST['biografia'] ?? ''),
        'imatge' => trim($_POST['imatge'] ?? ''),
        'video_url' => trim($_POST['video_url'] ?? ''),
        'ordre_alfabetic' => (int) ($_POST['ordre_alfabetic'] ?? 0),
        'anells' => (int) ($_POST['anells'] ?? 0),
        'mvps' => (int) ($_POST['mvps'] ?? 0),
        'all_stars' => (int) ($_POST['all_stars'] ?? 0),
        'salo_fama' => isset($_POST['salo_fama']) ? 1 : 0,
        'partits_jugats' => (int) ($_POST['partits_jugats'] ?? 0),
        'punts' => (int) ($_POST['punts'] ?? 0),
        'rebots' => (int) ($_POST['rebots'] ?? 0),
        'assistencies' => (int) ($_POST['assistencies'] ?? 0),
        'robatoris' => (int) ($_POST['robatoris'] ?? 0),
        'taps' => (int) ($_POST['taps'] ?? 0),
        'dobles_dobles' => (int) ($_POST['dobles_dobles'] ?? 0),
        'triples_dobles' => (int) ($_POST['triples_dobles'] ?? 0)
    ];

    $equipsIds = $_POST['equips'] ?? [];

    if (
        $dades['nom'] !== '' &&
        $dades['cognoms'] !== '' &&
        $dades['posicio'] !== '' &&
        $dades['ordre_alfabetic'] > 0
    ) {

        try {

            $modelJugador->crear($dades, $equipsIds);

            header('Location: ../vistes/jugadors/index.php');
            exit;

        } catch (PDOException $e) {

            if (isset($e->errorInfo[1]) && $e->errorInfo[1] == 1062) {

                header('Location: ../vistes/jugadors/crear.php?error=ordre_duplicat');
                exit;

            } else {

                header('Location: ../vistes/jugadors/crear.php?error=general');
                exit;

            }
        }
    }
}


// MODIFICAR UN JUGADOR
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modificar'])) {

    $id = (int) ($_POST['id'] ?? 0);

    $dades = [
        'nom' => trim($_POST['nom'] ?? ''),
        'cognoms' => trim($_POST['cognoms'] ?? ''),
        'posicio' => trim($_POST['posicio'] ?? ''),
        'any_naixement' => ($_POST['any_naixement'] ?? '') ?: null,
        'nacionalitat' => trim($_POST['nacionalitat'] ?? ''),
        'biografia' => trim($_POST['biografia'] ?? ''),
        'imatge' => trim($_POST['imatge'] ?? ''),
        'video_url' => trim($_POST['video_url'] ?? ''),
        'ordre_alfabetic' => (int) ($_POST['ordre_alfabetic'] ?? 0),
        'anells' => (int) ($_POST['anells'] ?? 0),
        'mvps' => (int) ($_POST['mvps'] ?? 0),
        'all_stars' => (int) ($_POST['all_stars'] ?? 0),
        'salo_fama' => isset($_POST['salo_fama']) ? 1 : 0,
        'partits_jugats' => (int) ($_POST['partits_jugats'] ?? 0),
        'punts' => (int) ($_POST['punts'] ?? 0),
        'rebots' => (int) ($_POST['rebots'] ?? 0),
        'assistencies' => (int) ($_POST['assistencies'] ?? 0),
        'robatoris' => (int) ($_POST['robatoris'] ?? 0),
        'taps' => (int) ($_POST['taps'] ?? 0),
        'dobles_dobles' => (int) ($_POST['dobles_dobles'] ?? 0),
        'triples_dobles' => (int) ($_POST['triples_dobles'] ?? 0)
    ];

    $equipsIds = $_POST['equips'] ?? [];

    if (
        $id > 0 &&
        $dades['nom'] !== '' &&
        $dades['cognoms'] !== '' &&
        $dades['posicio'] !== '' &&
        $dades['ordre_alfabetic'] > 0
    ) {

        try {

            $modelJugador->modificar($id, $dades, $equipsIds);

            header('Location: ../vistes/jugadors/index.php');
            exit;

        } catch (PDOException $e) {

            if (isset($e->errorInfo[1]) && $e->errorInfo[1] == 1062) {

                header('Location: ../vistes/jugadors/editar.php?id=' . $id . '&error=ordre_duplicat');
                exit;

            } else {

                header('Location: ../vistes/jugadors/editar.php?id=' . $id . '&error=general');
                exit;

            }
        }
    }
}


// ELIMINAR UN JUGADOR
if (isset($_GET['eliminar'])) {

    $id = (int) $_GET['eliminar'];

    if ($id > 0) {
        $modelJugador->eliminar($id);
    }

    header('Location: ../vistes/jugadors/index.php');
    exit;
}

?>
