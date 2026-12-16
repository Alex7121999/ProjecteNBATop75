
<?php
require_once __DIR__ . '/../../controladors/ControladorJugadors.php';
?>

<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Afegir jugador | NBA Top 75</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="m-0 bg-[#F4F4F4] font-['Oswald'] text-[#384964]">

    <!-- CAPÇALERA -->
    <header class="border-b-[0.1875rem] border-[#17408B] bg-[#D2D2D2] shadow-sm">

        <div class="mx-auto flex max-w-[120rem] flex-wrap items-center justify-between gap-5 px-6 py-3">

            <a href="../../Inici.html" aria-label="Tornar a l'inici">
                <img src="../../img/images.jpg"
                    alt="Logotip NBA"
                    class="h-14 rounded-xl">
            </a>

            <nav class="flex flex-wrap items-center justify-center gap-6">

                <a href="../../Inici.html"
                    class="text-lg font-semibold text-[#384964] transition hover:text-[#FF002F]">
                    Inici
                </a>

                <a href="index.php"
                    class="text-lg font-semibold text-[#384964] transition hover:text-[#FF002F]">
                    Gestió de jugadors
                </a>

                <span class="text-lg font-bold text-[#FF002F]">
                    Afegir jugador
                </span>

            </nav>

            <a href="index.php"
                class="rounded-md bg-[#17408B] px-5 py-2 font-semibold text-white transition hover:bg-[#3A6AA7]">
                Tornar al llistat
            </a>

        </div>

    </header>


    <!-- CONTINGUT PRINCIPAL -->
    <main class="mx-auto min-h-screen max-w-[120rem] px-6 py-10">

        <!-- TÍTOL -->
        <section class="mb-9">

            <p class="mb-2 text-sm font-semibold uppercase tracking-[0.15rem] text-[#FF002F]">
                Administració
            </p>

            <h1 class="mb-3 text-4xl font-bold uppercase tracking-wide text-[#384964]">
                Afegir jugador
            </h1>

            <p class="max-w-2xl text-lg text-[#384964]/80">
                Introdueix la informació personal, els equips, el palmarès
                i les estadístiques del jugador.
            </p>

        </section>


        <!-- MISSATGES D'ERROR -->
        <?php if (isset($_GET['error'])): ?>

            <div class="mb-6 rounded-lg border border-[#FF002F] bg-red-50 p-4 text-[#D90028]">

                <?php if ($_GET['error'] === 'ordre_duplicat'): ?>

                    <p class="font-semibold">
                        Aquest ordre alfabètic ja està assignat a un altre jugador.
                        Introdueix un número diferent.
                    </p>

                <?php else: ?>

                    <p class="font-semibold">
                        S'ha produït un error en crear el jugador. Torna-ho a provar.
                    </p>

                <?php endif; ?>

            </div>

        <?php endif; ?>


        <!-- FORMULARI -->
        <form action="../../controladors/ControladorJugadors.php"
            method="POST"
            class="space-y-8">


            <!-- INFORMACIÓ PERSONAL -->
            <section class="rounded-xl border border-[#D2D2D2] bg-white p-6 shadow-sm">

                <div class="mb-6 border-b border-[#D2D2D2] pb-4">

                    <h2 class="text-2xl font-semibold text-[#17408B]">
                        Informació personal
                    </h2>

                    <p class="text-sm text-[#384964]/70">
                        Dades bàsiques i identificació del jugador.
                    </p>

                </div>

                <div class="grid gap-5 md:grid-cols-2">

                    <div>
                        <label for="nom" class="mb-2 block font-semibold">
                            Nom *
                        </label>

                        <input type="text" id="nom" name="nom" required
                            class="w-full rounded-md border border-[#D2D2D2] bg-[#F4F4F4] p-3 outline-none transition focus:border-[#17408B] focus:ring-2 focus:ring-[#17408B]/20">
                    </div>

                    <div>
                        <label for="cognoms" class="mb-2 block font-semibold">
                            Cognoms *
                        </label>

                        <input type="text" id="cognoms" name="cognoms" required
                            class="w-full rounded-md border border-[#D2D2D2] bg-[#F4F4F4] p-3 outline-none transition focus:border-[#17408B] focus:ring-2 focus:ring-[#17408B]/20">
                    </div>

                    <div>
                        <label for="posicio" class="mb-2 block font-semibold">
                            Posició de joc *
                        </label>

                        <select id="posicio" name="posicio" required
                            class="w-full rounded-md border border-[#D2D2D2] bg-[#F4F4F4] p-3 outline-none focus:border-[#17408B]">

                            <option value="">Selecciona una posició</option>
                            <option value="Base">Base</option>
                            <option value="Escorta">Escorta</option>
                            <option value="Aler">Aler</option>
                            <option value="Ala-pivot">Ala-pivot</option>
                            <option value="Pivot">Pivot</option>

                        </select>
                    </div>

                    <div>
                        <label for="any_naixement" class="mb-2 block font-semibold">
                            Any de naixement
                        </label>

                        <input type="number" id="any_naixement"
                            name="any_naixement" min="1900" max="2100"
                            class="w-full rounded-md border border-[#D2D2D2] bg-[#F4F4F4] p-3 outline-none focus:border-[#17408B]">
                    </div>

                    <div>
                        <label for="nacionalitat" class="mb-2 block font-semibold">
                            Nacionalitat
                        </label>

                        <input type="text" id="nacionalitat" name="nacionalitat"
                            class="w-full rounded-md border border-[#D2D2D2] bg-[#F4F4F4] p-3 outline-none focus:border-[#17408B]">
                    </div>

                    <div>
                        <label for="ordre_alfabetic" class="mb-2 block font-semibold">
                            Ordre alfabètic *
                        </label>

                        <input type="number" id="ordre_alfabetic"
                            name="ordre_alfabetic"
                            min="1" max="76" required
                            class="w-full rounded-md border border-[#D2D2D2] bg-[#F4F4F4] p-3 outline-none focus:border-[#17408B]">

                        <p class="mt-1 text-xs text-[#384964]/60">
                            Número d'ordre dins la llista alfabètica.
                        </p>
                    </div>

                </div>

                <div class="mt-5">

                    <label for="biografia" class="mb-2 block font-semibold">
                        Biografia
                    </label>

                    <textarea id="biografia" name="biografia" rows="5"
                        class="w-full rounded-md border border-[#D2D2D2] bg-[#F4F4F4] p-3 outline-none focus:border-[#17408B]"
                        placeholder="Escriu una breu biografia del jugador..."></textarea>

                </div>

                <div class="mt-5 grid gap-5 md:grid-cols-2">

                    <div>
                        <label for="imatge" class="mb-2 block font-semibold">
                            Ruta de la fotografia
                        </label>

                        <input type="text" id="imatge" name="imatge"
                            placeholder="img/jugadors/jordan.jpg"
                            class="w-full rounded-md border border-[#D2D2D2] bg-[#F4F4F4] p-3 outline-none focus:border-[#17408B]">
                    </div>

                    <div>
                        <label for="video_url" class="mb-2 block font-semibold">
                            URL dels highlights de YouTube
                        </label>

                        <input type="url" id="video_url" name="video_url"
                            placeholder="https://www.youtube.com/watch?v=..."
                            class="w-full rounded-md border border-[#D2D2D2] bg-[#F4F4F4] p-3 outline-none focus:border-[#17408B]">
                    </div>

                </div>

            </section>


            <!-- EQUIPS -->
            <section class="rounded-xl border border-[#D2D2D2] bg-white p-6 shadow-sm">

                <div class="mb-6 border-b border-[#D2D2D2] pb-4">

                    <h2 class="text-2xl font-semibold text-[#17408B]">
                        Equips on ha jugat
                    </h2>

                    <p class="text-sm text-[#384964]/70">
                        Selecciona tots els equips pels quals ha passat el jugador.
                    </p>

                </div>

                <div>

                    <label class="mb-2 block font-semibold">
                        Seleccionar equips
                    </label>

                    <details class="group relative">

                        <summary class="flex cursor-pointer list-none items-center justify-between rounded-md border border-[#D2D2D2] bg-[#F4F4F4] p-3 transition hover:border-[#17408B]">

                            <span class="text-[#384964]">
                                Selecciona els equips del jugador
                            </span>

                            <svg class="h-5 w-5 transition group-open:rotate-180"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="m19 9-7 7-7-7" />

                            </svg>

                        </summary>

                        <div class="mt-2 max-h-72 overflow-y-auto rounded-md border border-[#D2D2D2] bg-white p-3 shadow-lg">

                            <?php foreach ($equips as $equip): ?>

                                <label class="flex cursor-pointer items-center gap-3 rounded-md px-3 py-2 transition hover:bg-[#F4F4F4]">

                                    <input
                                        type="checkbox"
                                        name="equips[]"
                                        value="<?= (int) $equip['id'] ?>"
                                        class="h-4 w-4 accent-[#17408B]">

                                    <span>
                                        <?= htmlspecialchars($equip['nom']) ?>
                                    </span>

                                </label>

                            <?php endforeach; ?>

                        </div>

                    </details>

                    <p class="mt-2 text-sm text-[#384964]/60">
                        Pots desplegar la llista i marcar tots els equips que corresponguin.
                    </p>

                </div>

            </section>


            <!-- PALMARÈS -->
            <section class="rounded-xl border border-[#D2D2D2] bg-white p-6 shadow-sm">

                <div class="mb-6 border-b border-[#D2D2D2] pb-4">

                    <h2 class="text-2xl font-semibold text-[#17408B]">
                        Palmarès
                    </h2>

                    <p class="text-sm text-[#384964]/70">
                        Títols i reconeixements aconseguits durant la carrera.
                    </p>

                </div>

                <div class="grid gap-5 md:grid-cols-2">

                    <div>
                        <label for="anells" class="mb-2 block font-semibold">
                            Anells guanyats
                        </label>

                        <input type="number" id="anells" name="anells"
                            min="0" value="0"
                            class="w-full rounded-md border border-[#D2D2D2] bg-[#F4F4F4] p-3 outline-none focus:border-[#17408B]">
                    </div>

                    <div>
                        <label for="mvps" class="mb-2 block font-semibold">
                            MVPs guanyats
                        </label>

                        <input type="number" id="mvps" name="mvps"
                            min="0" value="0"
                            class="w-full rounded-md border border-[#D2D2D2] bg-[#F4F4F4] p-3 outline-none focus:border-[#17408B]">
                    </div>

                    <div>
                        <label for="all_stars" class="mb-2 block font-semibold">
                            Participacions All-Star
                        </label>

                        <input type="number" id="all_stars" name="all_stars"
                            min="0" value="0"
                            class="w-full rounded-md border border-[#D2D2D2] bg-[#F4F4F4] p-3 outline-none focus:border-[#17408B]">
                    </div>

                    <div class="flex items-center gap-3 rounded-md border border-[#D2D2D2] bg-[#F4F4F4] p-3">

                        <input type="checkbox" id="salo_fama" name="salo_fama"
                            class="h-5 w-5 accent-[#17408B]">

                        <label for="salo_fama" class="cursor-pointer font-semibold">
                            Pertany al Saló de la Fama
                        </label>

                    </div>

                </div>

            </section>


            <!-- ESTADÍSTIQUES -->
            <section class="rounded-xl border border-[#D2D2D2] bg-white p-6 shadow-sm">

                <div class="mb-6 border-b border-[#D2D2D2] pb-4">

                    <h2 class="text-2xl font-semibold text-[#17408B]">
                        Estadístiques totals de carrera
                    </h2>

                    <p class="text-sm text-[#384964]/70">
                        Registra les estadístiques acumulades del jugador.
                    </p>

                </div>

                <div class="grid gap-5 md:grid-cols-2">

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

                            <label for="<?= $camp ?>" class="mb-2 block font-semibold">
                                <?= $etiqueta ?>
                            </label>

                            <input type="number" id="<?= $camp ?>"
                                name="<?= $camp ?>" min="0" value="0"
                                class="w-full rounded-md border border-[#D2D2D2] bg-[#F4F4F4] p-3 outline-none focus:border-[#17408B]">

                        </div>

                    <?php endforeach; ?>

                </div>

            </section>


            <!-- BOTONS -->
            <div class="flex flex-wrap justify-end gap-3">

                <a href="index.php"
                    class="rounded-md border border-[#17408B] px-6 py-3 font-semibold text-[#17408B] transition hover:bg-[#17408B] hover:text-white">
                    Cancel·lar
                </a>

                <button type="submit" name="crear"
                    class="rounded-md bg-[#FF002F] px-6 py-3 font-semibold text-white shadow-sm transition hover:bg-[#D90028]">
                    + Afegir jugador
                </button>

            </div>

        </form>

    </main>


    <!-- PEU DE PÀGINA -->
    <footer class="border-t-[0.1875rem] border-[#17408B] bg-[#D2D2D2] px-6 py-5 text-center">

        <p class="font-semibold text-[#384964]">
            NBA TOP 75
        </p>

        <p class="text-sm text-[#384964]/70">
            Gestió i administració de jugadors
        </p>

    </footer>

</body>
</html>
