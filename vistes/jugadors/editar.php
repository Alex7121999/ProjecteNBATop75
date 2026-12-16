<?php

require_once __DIR__ . '/../../controladors/ControladorJugadors.php';

if (!$jugador) {
    die("Jugador no trobat.");
}

// Obtenir els identificadors dels equips del jugador
$equipsSeleccionats = array_map('intval', array_column($jugador['equips'], 'id'));

?>

<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar jugador - NBA Top 75</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Oswald', sans-serif;
            background-color: #F4F4F4;
            color: #384964;
        }

        .capcalera {
            background-color: #D2D2D2;
            border-bottom: 4px solid #17408B;
        }

        .seccio {
            background-color: white;
            border: 1px solid #D2D2D2;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.06);
        }

        .camp {
            width: 100%;
            background-color: #F4F4F4;
            border: 1px solid #D2D2D2;
            border-radius: 8px;
            padding: 12px;
            color: #384964;
            outline: none;
        }

        .camp:focus {
            border-color: #17408B;
            box-shadow: 0 0 0 2px rgba(23, 64, 139, 0.12);
        }

        .etiqueta {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #384964;
        }

        .titol-seccio {
            color: #17408B;
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .desplegable-equips summary {
            cursor: pointer;
            background-color: #F4F4F4;
            border: 1px solid #D2D2D2;
            border-radius: 8px;
            padding: 12px;
            color: #384964;
            font-weight: 500;
        }

        .desplegable-equips[open] summary {
            border-color: #17408B;
            border-radius: 8px 8px 0 0;
        }

        .llista-equips {
            background-color: white;
            border: 1px solid #17408B;
            border-top: none;
            border-radius: 0 0 8px 8px;
            padding: 12px;
            max-height: 220px;
            overflow-y: auto;
        }

        .equip-checkbox {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px;
            border-radius: 6px;
            cursor: pointer;
        }

        .equip-checkbox:hover {
            background-color: #F4F4F4;
        }

        .equip-checkbox input {
            accent-color: #17408B;
            width: 17px;
            height: 17px;
        }

        .boto-principal {
            background-color: #17408B;
            color: white;
            padding: 12px 22px;
            border-radius: 8px;
            font-weight: 600;
            transition: background-color 0.2s;
        }

        .boto-principal:hover {
            background-color: #3A6AA7;
        }

        .boto-secundari {
            background-color: #D2D2D2;
            color: #384964;
            padding: 12px 22px;
            border-radius: 8px;
            font-weight: 600;
            transition: background-color 0.2s;
        }

        .boto-secundari:hover {
            background-color: #C0C0C0;
        }
    </style>
</head>

<body class="min-h-screen">

    <header class="capcalera px-6 py-5">
        <div class="max-w-5xl mx-auto flex items-center gap-4">

            <img src="../../img/images.jpg"
                 alt="NBA Top 75"
                 class="w-14 h-14 object-contain">

            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-[#17408B]">
                    NBA TOP 75
                </h1>

                <p class="text-sm text-[#384964]">
                    Gestió de jugadors
                </p>
            </div>

        </div>
    </header>

    <main class="max-w-5xl mx-auto px-5 py-10">

        <div class="mb-8">

            <h2 class="text-3xl md:text-4xl font-bold text-[#17408B] mb-2">
                Editar jugador
            </h2>

            <p class="text-[#384964]">
                Modifica la informació del jugador seleccionat.
            </p>

        </div>

        <?php if (isset($_GET['error'])): ?>

            <div class="mb-6 rounded-lg border border-[#FF002F] bg-red-50 p-4 text-[#D90028]">

                <?php if ($_GET['error'] === 'ordre_duplicat'): ?>

                    <p class="font-semibold">
                        Aquest ordre alfabètic ja està assignat a un altre jugador.
                        Introdueix un número diferent.
                    </p>

                <?php else: ?>

                    <p class="font-semibold">
                        S'ha produït un error en modificar el jugador.
                        Torna-ho a provar.
                    </p>

                <?php endif; ?>

            </div>

        <?php endif; ?>

        <form action="../../controladors/ControladorJugadors.php"
              method="POST"
              class="space-y-6">

            <input type="hidden" name="id"
                   value="<?= (int) $jugador['id'] ?>">

            <!-- INFORMACIÓ PERSONAL -->

            <section class="seccio">

                <h3 class="titol-seccio">
                    Informació personal
                </h3>

                <div class="grid md:grid-cols-2 gap-5">

                    <div>
                        <label for="nom" class="etiqueta">Nom</label>

                        <input type="text" id="nom" name="nom"
                               value="<?= htmlspecialchars($jugador['nom']) ?>"
                               required class="camp">
                    </div>

                    <div>
                        <label for="cognoms" class="etiqueta">Cognoms</label>

                        <input type="text" id="cognoms" name="cognoms"
                               value="<?= htmlspecialchars($jugador['cognoms']) ?>"
                               required class="camp">
                    </div>

                    <div>
                        <label for="posicio" class="etiqueta">Posició</label>

                        <select id="posicio" name="posicio" required class="camp">

                            <?php
                            $posicions = ['Base', 'Escorta', 'Aler', 'Ala-pivot', 'Pivot'];

                            foreach ($posicions as $posicio):
                            ?>

                                <option value="<?= htmlspecialchars($posicio) ?>"
                                    <?= $jugador['posicio'] === $posicio ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($posicio) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div>
                        <label for="any_naixement" class="etiqueta">
                            Any de naixement
                        </label>

                        <input type="number" id="any_naixement"
                               name="any_naixement"
                               value="<?= htmlspecialchars($jugador['any_naixement'] ?? '') ?>"
                               min="1900" max="2100" class="camp">
                    </div>

                    <div>
                        <label for="nacionalitat" class="etiqueta">
                            Nacionalitat
                        </label>

                        <input type="text" id="nacionalitat"
                               name="nacionalitat"
                               value="<?= htmlspecialchars($jugador['nacionalitat'] ?? '') ?>"
                               class="camp">
                    </div>

                    <div>
                        <label for="ordre_alfabetic" class="etiqueta">
                            Ordre alfabètic
                        </label>

                        <input type="number" id="ordre_alfabetic"
                               name="ordre_alfabetic"
                               value="<?= (int) $jugador['ordre_alfabetic'] ?>"
                               min="1" max="76" required class="camp">
                    </div>

                </div>

                <div class="mt-5">
                    <label for="biografia" class="etiqueta">
                        Biografia
                    </label>

                    <textarea id="biografia" name="biografia" rows="5"
                              class="camp resize-y"><?= htmlspecialchars($jugador['biografia'] ?? '') ?></textarea>
                </div>

                <div class="mt-5">
                    <label for="imatge" class="etiqueta">
                        Ruta de la fotografia
                    </label>

                    <input type="text" id="imatge" name="imatge"
                           value="<?= htmlspecialchars($jugador['imatge'] ?? '') ?>"
                           class="camp">
                </div>

                <div class="mt-5">
                    <label for="video_url" class="etiqueta">
                        URL dels highlights de YouTube
                    </label>

                    <input type="url" id="video_url" name="video_url"
                           value="<?= htmlspecialchars($jugador['video_url'] ?? '') ?>"
                           class="camp">
                </div>

            </section>

            <!-- EQUIPS -->

            <section class="seccio">

                <h3 class="titol-seccio">
                    Equips on ha jugat
                </h3>

                <p class="text-sm text-[#384964] mb-3">
                    Els equips actualment seleccionats apareixen marcats.
                    Pots afegir-ne o treure'n.
                </p>

                <details class="desplegable-equips">

                    <summary>
                        Selecciona els equips
                    </summary>

                    <div class="llista-equips">

                        <?php foreach ($equips as $equip): ?>

                            <?php
                            $equipId = (int) $equip['id'];
                            $seleccionat = in_array($equipId, $equipsSeleccionats, true);
                            ?>

                            <label class="equip-checkbox">

                                <input type="checkbox"
                                       name="equips[]"
                                       value="<?= $equipId ?>"
                                       <?= $seleccionat ? 'checked' : '' ?>>

                                <span>
                                    <?= htmlspecialchars($equip['nom']) ?>
                                </span>

                            </label>

                        <?php endforeach; ?>

                    </div>

                </details>

            </section>

            <!-- PALMARÈS -->

            <section class="seccio">

                <h3 class="titol-seccio">
                    Palmarès
                </h3>

                <div class="grid md:grid-cols-2 gap-5">

                    <?php
                    $palmares = [
                        'anells' => 'Anells guanyats',
                        'mvps' => 'MVPs guanyats',
                        'all_stars' => 'Participacions All-Star'
                    ];

                    foreach ($palmares as $camp => $etiqueta):
                    ?>

                        <div>
                            <label for="<?= $camp ?>" class="etiqueta">
                                <?= $etiqueta ?>
                            </label>

                            <input type="number" id="<?= $camp ?>"
                                   name="<?= $camp ?>"
                                   value="<?= (int) $jugador[$camp] ?>"
                                   min="0" class="camp">
                        </div>

                    <?php endforeach; ?>

                    <div class="flex items-center gap-3 mt-2">

                        <input type="checkbox" id="salo_fama"
                               name="salo_fama" value="1"
                               <?= $jugador['salo_fama'] ? 'checked' : '' ?>
                               class="w-5 h-5 accent-[#17408B]">

                        <label for="salo_fama">
                            Pertany al Saló de la Fama
                        </label>

                    </div>

                </div>

            </section>

            <!-- ESTADÍSTIQUES -->

            <section class="seccio">

                <h3 class="titol-seccio">
                    Estadístiques totals de carrera
                </h3>

                <div class="grid md:grid-cols-2 gap-5">

                    <?php
                    $estadistiques = [
                        'partits_jugats' => 'Partits jugats',
                        'punts' => 'Punts',
                        'rebots' => 'Rebots',
                        'assistencies' => 'Assistències',
                        'robatoris' => 'Robatoris',
                        'taps' => 'Taps',
                        'dobles_dobles' => 'Dobles-dobles',
                        'triples_dobles' => 'Triples-dobles'
                    ];

                    foreach ($estadistiques as $camp => $etiqueta):
                    ?>

                        <div>
                            <label for="<?= $camp ?>" class="etiqueta">
                                <?= $etiqueta ?>
                            </label>

                            <input type="number" id="<?= $camp ?>"
                                   name="<?= $camp ?>"
                                   value="<?= (int) $jugador[$camp] ?>"
                                   min="0" class="camp">
                        </div>

                    <?php endforeach; ?>

                </div>

            </section>

            <!-- BOTONS -->

            <div class="flex flex-wrap gap-3 pt-2">

                <button type="submit" name="modificar"
                        class="boto-principal">
                    Guardar canvis
                </button>

                <a href="index.php" class="boto-secundari">
                    Cancel·lar
                </a>

            </div>

        </form>

    </main>

</body>
</html>