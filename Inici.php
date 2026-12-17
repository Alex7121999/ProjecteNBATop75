<?php

session_start();

require_once __DIR__ . '/models/Usuari.php';

// Comprovar si hi ha una sessió activa
if (!isset($_SESSION['usuari_id']) && isset($_COOKIE['recordar_token'])) {

    $token = $_COOKIE['recordar_token'];

    // Validar el format del token
    if (preg_match('/^[a-f0-9]{64}$/', $token)) {

        $tokenHash = hash('sha256', $token);

        $usuariModel = new Usuari();

        // Buscar el token a la base de dades
        $usuari = $usuariModel->obtenirTokenRecordar($tokenHash);

        if ($usuari) {

            // Recuperar la sessió
            session_regenerate_id(true);

            $_SESSION['usuari_id'] = $usuari['usuari_id'];
            $_SESSION['nom_usuari'] = $usuari['nom_usuari'];
            $_SESSION['rol'] = $usuari['rol'];
        } else {

            // El token no és vàlid o ha caducat
            $usuariModel->eliminarTokenRecordar($tokenHash);

            setcookie('recordar_token', '', [
                'expires' => time() - 3600,
                'path' => '/NBATOP75/',
                'httponly' => true,
                'samesite' => 'Lax'
            ]);
        }
    }
}

?>


<?php

require_once __DIR__ . '/models/Jugador.php';

try {
    $modelJugador = new Jugador();

    // Quantitats disponibles de jugadors per pàgina
    $opcionsJugadors = [5, 10, 15, 20];

    // Obtenir la quantitat seleccionada
    $jugadorsPerPagina = filter_input(INPUT_GET, 'per_pagina', FILTER_VALIDATE_INT);

    // Si la quantitat no és vàlida, utilitzar 5 per defecte
    if (!in_array($jugadorsPerPagina, $opcionsJugadors, true)) {
        $jugadorsPerPagina = 5;
    }

    // Obtenir la pàgina actual
    $paginaActual = filter_input(INPUT_GET, 'pagina', FILTER_VALIDATE_INT);

    if (!$paginaActual || $paginaActual < 1) {
        $paginaActual = 1;
    }

    // Consultar el nombre total de jugadors
    $totalJugadors = $modelJugador->obtenirTotalJugadors();

    // Calcular el nombre total de pàgines
    $totalPagines = (int) ceil($totalJugadors / $jugadorsPerPagina);

    // Evitar accedir a una pàgina inexistent
    if ($totalPagines > 0 && $paginaActual > $totalPagines) {
        $paginaActual = $totalPagines;
    }

    // Calcular el desplaçament dels registres
    $offset = ($paginaActual - 1) * $jugadorsPerPagina;

    // Obtenir els jugadors de la pàgina actual
    $jugadors = $modelJugador->obtenirJugadorsPaginats(
        $jugadorsPerPagina,
        $offset
    );
} catch (PDOException $e) {
    die("Error en consultar els jugadors: " . $e->getMessage());
}

?>


<!DOCTYPE html>


<html lang="ca">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Descobreix els 76 jugadors seleccionats per formar part de l'NBA 75th Anniversary Team.">
    <title>NBA Top 75</title>


    <!-- Tipografia Oswald -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200;300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style>
        /* Enllaç per saltar directament al contingut */
        .skip-link {
            position: absolute;
            top: -5rem;
            left: 1rem;
            z-index: 100;
            padding: 0.75rem 1rem;
            background: #17408B;
            color: white;
            border-radius: 0.3125rem;
        }

        .skip-link:focus {
            top: 1rem;
        }

        /* Focus visible per a la navegació amb teclat */
        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        summary:focus-visible,
        select:focus-visible {
            outline: 0.1875rem solid #17408B;
            outline-offset: 0.1875rem;
        }

        /* Respectar la preferència de moviment reduït */
        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>

</head>


<body class="m-0 bg-white font-['Oswald'] text-black">


    <!-- Enllaç per saltar la navegació -->
    <a href="#contingut-principal" class="skip-link">
        Saltar al contingut principal
    </a>

    <!-- CAPÇALERA -->
    <header class="relative z-50 w-full border-b-[0.1875rem] border-[#17408B] bg-[#D2D2D2]">

        <div class="mx-auto flex max-w-[120rem] flex-wrap items-center justify-between gap-4 px-5 py-2">

            <!-- LOGO -->
            <a href="Inici.php" class="shrink-0" aria-label="Tornar a l'inici">
                <img src="img/images.jpg" alt="Logotip de l'NBA"
                    class="h-14 cursor-pointer rounded-[0.9375rem] transition-transform duration-300 hover:scale-105 max-[30rem]:h-12">
            </a>

            <!-- CERCADOR A L'ESQUERRA -->
            <form role="search" aria-label="Cercador de jugadors" action="Inici.php" method="get" class="shrink-0">
                <label for="cerca-jugadors" class="sr-only">
                    Cerca jugadors
                </label>

                <input id="cerca-jugadors" name="q" type="search" placeholder="Cerca jugadors..."
                    value="<?= htmlspecialchars($_GET['q'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    class="w-[11.875rem] max-w-full rounded-[0.3125rem] border-2 border-[#17408B] bg-white px-3 py-2 text-[0.9375rem] focus:border-[#FF002F]">
            </form>

            <!-- BARRA DE NAVEGACIÓ (ENLLAÇOS ORIGINALS) -->
            <nav class="min-w-0 flex-1" aria-label="Navegació principal">
                <ul class="m-0 flex list-none flex-wrap items-center justify-center gap-6 p-0 max-[75rem]:gap-4 max-[48rem]:gap-3">

                    <li>
                        <a href="#players-grid"
                            class="whitespace-nowrap text-[1.1875rem] font-bold text-[#384964] no-underline transition-colors hover:text-[#FF002F]">
                            Jugadors
                        </a>
                    </li>

                    <li>
                        <a href="#"
                            class="whitespace-nowrap text-[1.1875rem] font-bold text-[#384964] no-underline transition-colors hover:text-[#FF002F]">
                            Equips
                        </a>
                    </li>

                    <li>
                        <a href="#"
                            class="whitespace-nowrap text-[1.1875rem] font-bold text-[#384964] no-underline transition-colors hover:text-[#FF002F]">
                            Campionats (Anells)
                        </a>
                    </li>

                    <li>
                        <a href="#"
                            class="whitespace-nowrap text-[1.1875rem] font-bold text-[#384964] no-underline transition-colors hover:text-[#FF002F]">
                            MVPs
                        </a>
                    </li>

                    <li>
                        <a href="#"
                            class="whitespace-nowrap text-[1.1875rem] font-bold text-[#384964] no-underline transition-colors hover:text-[#FF002F]">
                            All Star
                        </a>
                    </li>

                    <li>
                        <a href="#"
                            class="whitespace-nowrap text-[1.1875rem] font-bold text-[#384964] no-underline transition-colors hover:text-[#FF002F]">
                            Saló de la Fama
                        </a>
                    </li>

                </ul>
            </nav>

            <!-- USUARI, MENÚ D'ADMINISTRACIÓ I SESSIÓ -->
            <div class="flex shrink-0 items-center gap-3">

                <?php if (isset($_SESSION['usuari_id'])): ?>

                    <span class="whitespace-nowrap font-bold text-[#384964]">
                        Hola, <?= htmlspecialchars($_SESSION['nom_usuari'], ENT_QUOTES, 'UTF-8') ?>
                    </span>

                    <?php if (($_SESSION['rol'] ?? '') === 'administrador'): ?>

                        <details class="relative">
                            <summary
                                class="flex cursor-pointer list-none items-center justify-center rounded-[0.3125rem] bg-[#17408B] px-3 py-2 text-2xl font-bold leading-none text-white transition-colors hover:bg-[#FF002F]"
                                aria-label="Obrir menú d'administració" title="Menú d'administració">
                                ☰
                            </summary>

                            <div class="absolute right-0 top-full z-[100] mt-2 w-60 overflow-hidden rounded-[0.5rem] border-2 border-[#17408B] bg-white shadow-lg">
                                <div class="bg-[#17408B] px-4 py-3">
                                    <p class="m-0 font-bold uppercase tracking-wide text-white">
                                        Administració
                                    </p>
                                </div>

                                <a href="administracio/index.php"
                                    class="block border-b border-[#D2D2D2] px-4 py-3 font-bold text-[#384964] no-underline transition-colors hover:bg-[#D2D2D2] hover:text-[#FF002F]">
                                    Administració
                                </a>

                                <a href="administracio/jugadors.php"
                                    class="block border-b border-[#D2D2D2] px-4 py-3 font-bold text-[#384964] no-underline transition-colors hover:bg-[#D2D2D2] hover:text-[#FF002F]">
                                    Gestionar jugadors
                                </a>

                                <a href="administracio/usuaris.php"
                                    class="block px-4 py-3 font-bold text-[#384964] no-underline transition-colors hover:bg-[#D2D2D2] hover:text-[#FF002F]">
                                    Veure usuaris registrats
                                </a>
                            </div>
                        </details>

                    <?php endif; ?>

                    <a href="logout.php"
                        class="whitespace-nowrap rounded-[0.3125rem] bg-[#FF002F] px-4 py-2 text-[0.9375rem] font-bold text-white no-underline transition-opacity hover:opacity-80">
                        Tanca la sessió
                    </a>

                <?php else: ?>

                    <a href="login.php"
                        class="whitespace-nowrap rounded-[0.3125rem] bg-[#17408B] px-4 py-2 text-[0.9375rem] font-bold text-white no-underline transition-opacity hover:opacity-80">
                        Iniciar sessió
                    </a>

                    <a href="register.php"
                        class="whitespace-nowrap rounded-[0.3125rem] bg-[#FF002F] px-4 py-2 text-[0.9375rem] font-bold text-white no-underline transition-opacity hover:opacity-80">
                        Registrar-se
                    </a>

                <?php endif; ?>

            </div>

        </div>
    </header>


    <!-- CONTINGUT PRINCIPAL -->
    <main id="contingut-principal" tabindex="-1" class="pb-[1.875rem]">

        <div
            class="mx-auto grid max-w-full grid-cols-[minmax(0,1fr)_12.5rem] items-start gap-5 px-6 max-[62rem]:grid-cols-1 max-[48rem]:px-5 max-[30rem]:px-3">

            <!-- SECCIÓ PRINCIPAL -->
            <section aria-labelledby="titol-principal"
                class="min-w-0 rounded-[0.625rem] bg-white px-[1.5625rem] pb-[1.875rem] pt-0 text-center max-[30rem]:px-2">

                <!-- TÍTOL PRINCIPAL -->
                <h1 id="titol-principal"
                    class="mb-4 mt-0 text-center text-[2.5rem] font-bold uppercase tracking-[0.125rem] text-[#384964] max-[30rem]:text-[1.75rem]">
                    Els 75 millors jugadors de la NBA
                </h1>

                <!-- TEXT INTRODUCTORI -->
                <div
                    class="mx-auto mb-[1.875rem] max-w-[65.625rem] text-center text-[1.125rem] leading-[1.8] text-[#384964]">

                    <p class="mb-4">
                        L'NBA és molt més que una lliga de bàsquet: és una competició que ha marcat la història
                        d'aquest esport i que ha vist jugar algunes de les figures més importants de tots els temps.
                        Amb motiu del seu 75è aniversari, l'any 2021 es va presentar l'NBA 75th Anniversary Team,
                        una selecció oficial de llegendes de la història de la lliga.
                    </p>

                    <p class="mb-4">
                        La selecció estava prevista per incloure 75 jugadors, però un empat en les votacions
                        va fer que finalment hi hagués 76 membres. La llista reuneix figures històriques com
                        Michael Jordan, Magic Johnson i Larry Bird, així com estrelles com LeBron James,
                        Stephen Curry i Kevin Durant.
                    </p>

                    <p class="mb-0 text-[1.375rem]">
                        <strong>
                            Les llegendes no s'obliden. La seva història es viu a través del joc.
                        </strong>
                    </p>

                </div>

                <!-- GRAELLA DE JUGADORS CARREGATS DES DE MYSQL -->
                <div id="players-grid"
                    class="mx-auto grid grid-cols-4 gap-5 px-5 max-[68.75rem]:grid-cols-3 max-[48rem]:grid-cols-2 max-[30rem]:grid-cols-1 max-[30rem]:px-2">

                    <?php if (!empty($jugadors)): ?>

                        <?php foreach ($jugadors as $jugador): ?>

                            <article
                                class="overflow-hidden rounded-[0.625rem] border-[0.1875rem] border-[#17408B] bg-[#D2D2D2] transition duration-200 hover:scale-[1.03] hover:border-[#FF002F]">

                                <a href="vistes/jugadors/detall.php?id=<?= (int) $jugador['id'] ?>"
                                    class="block text-[#384964] no-underline">

                                    <?php if (!empty($jugador['imatge'])): ?>

                                        <img
                                            src="<?= htmlspecialchars($jugador['imatge'], ENT_QUOTES, 'UTF-8') ?>"
                                            alt="<?= htmlspecialchars($jugador['nom'] . ' ' . $jugador['cognoms'], ENT_QUOTES, 'UTF-8') ?>"
                                            class="h-[12.5rem] w-full object-cover">

                                    <?php else: ?>

                                        <div
                                            class="flex h-[12.5rem] w-full items-center justify-center bg-[#384964] text-lg font-bold text-white">
                                            Sense fotografia
                                        </div>

                                    <?php endif; ?>

                                    <div class="p-3">

                                        <h2 class="text-xl font-bold">
                                            <?= htmlspecialchars($jugador['nom'] . ' ' . $jugador['cognoms'], ENT_QUOTES, 'UTF-8') ?>
                                        </h2>

                                        <p class="mt-1 text-base">
                                            <?= htmlspecialchars($jugador['posicio'], ENT_QUOTES, 'UTF-8') ?>
                                        </p>

                                    </div>

                                </a>
                            </article>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="col-span-full rounded-[0.625rem] border-2 border-[#17408B] bg-[#D2D2D2] p-8 text-center">

                            <p class="text-xl font-bold text-[#384964]">
                                Encara no hi ha jugadors registrats.
                            </p>

                            <p class="mt-2 text-base text-[#384964]">
                                Els jugadors apareixeran aquí quan s'hagin afegit a la base de dades.
                            </p>

                        </div>

                    <?php endif; ?>

                </div>

                <!-- PAGINACIÓ I SELECTOR DE JUGADORS -->
                <?php if ($totalJugadors > 0): ?>

                    <div class="mt-8 flex flex-wrap items-center justify-center gap-3">

                        <!-- BOTÓ ANTERIOR -->
                        <?php if ($totalPagines > 1): ?>

                            <?php if ($paginaActual > 1): ?>

                                <a href="?<?= htmlspecialchars(http_build_query(array_merge($_GET, ['pagina' => $paginaActual - 1])), ENT_QUOTES, 'UTF-8') ?>"
                                    class="rounded-[0.3125rem] bg-[#17408B] px-4 py-2 font-bold text-white no-underline transition-colors hover:bg-[#FF002F]">
                                    ← Anterior
                                </a>

                            <?php else: ?>

                                <span class="cursor-not-allowed rounded-[0.3125rem] bg-[#D2D2D2] px-4 py-2 font-bold text-[#384964]">
                                    ← Anterior
                                </span>

                            <?php endif; ?>

                            <!-- PÀGINA ACTUAL -->
                            <span class="text-base font-bold text-[#384964]">
                                Pàgina <?= $paginaActual ?> de <?= $totalPagines ?>
                            </span>

                            <!-- BOTÓ SEGÜENT -->
                            <?php if ($paginaActual < $totalPagines): ?>

                                <a href="?<?= htmlspecialchars(http_build_query(array_merge($_GET, ['pagina' => $paginaActual + 1])), ENT_QUOTES, 'UTF-8') ?>"
                                    class="rounded-[0.3125rem] bg-[#17408B] px-4 py-2 font-bold text-white no-underline transition-colors hover:bg-[#FF002F]">
                                    Següent →
                                </a>

                            <?php else: ?>

                                <span class="cursor-not-allowed rounded-[0.3125rem] bg-[#D2D2D2] px-4 py-2 font-bold text-[#384964]">
                                    Següent →
                                </span>

                            <?php endif; ?>

                        <?php endif; ?>

                        <!-- SELECTOR DE JUGADORS PER PÀGINA -->
                        <form action="Inici.php" method="get"
                            class="flex items-center gap-2">

                            <?php if (isset($_GET['q']) && $_GET['q'] !== ''): ?>
                                <input type="hidden" name="q"
                                    value="<?= htmlspecialchars($_GET['q'], ENT_QUOTES, 'UTF-8') ?>">
                            <?php endif; ?>

                            <label for="per_pagina" class="text-sm font-bold text-[#384964] whitespace-nowrap">
                                Mostrar:
                            </label>

                            <select
                                name="per_pagina"
                                id="per_pagina"
                                onchange="this.form.submit()"
                                class="cursor-pointer rounded-[0.3125rem] border-2 border-[#17408B] bg-white px-2 py-2 text-sm font-bold text-[#384964] focus:border-[#FF002F]">

                                <?php foreach ($opcionsJugadors as $opcio): ?>

                                    <option value="<?= $opcio ?>"
                                        <?= $jugadorsPerPagina === $opcio ? 'selected' : '' ?>>
                                        <?= $opcio ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </form>

                    </div>

                <?php endif; ?>

            </section>

            <!-- BARRA LATERAL -->
            <aside aria-labelledby="titol-filtres"
                class="sticky top-[6.5625rem] mt-0 flex h-[calc(100vh-8.125rem)] min-h-0 flex-col justify-center self-start overflow-y-auto rounded-[0.625rem] border-[0.1875rem] border-[#17408B] bg-[#D2D2D2] p-4 text-center max-[62rem]:static max-[62rem]:order-2 max-[62rem]:mt-0 max-[62rem]:h-fit max-[62rem]:overflow-visible">

                <!-- TÍTOL DE LA BARRA LATERAL -->
                <h2 id="titol-filtres"
                    class="mb-5 mt-0 text-center text-[1.375rem] font-bold uppercase tracking-[0.0625rem] text-[#FF002F]">
                    Ordenar per
                </h2>

                <ul class="m-0 list-none space-y-4 p-0">

                    <!-- DESPLEGABLE DE POSICIÓ -->
                    <li>
                        <details>
                            <summary
                                class="cursor-pointer text-center text-[1.125rem] font-bold text-[#384964] hover:text-[#FF002F]">
                                Posició
                            </summary>

                            <ul class="ml-0 mt-2 list-none space-y-2 border-t-2 border-[#3A6AA7] p-0 pt-2">
                                <li>
                                    <a href="#"
                                        class="text-[1.0625rem] text-[#384964] no-underline transition-colors hover:text-[#FF002F]">
                                        Base (PG)
                                    </a>
                                </li>

                                <li>
                                    <a href="#"
                                        class="text-[1.0625rem] text-[#384964] no-underline transition-colors hover:text-[#FF002F]">
                                        Escorta (SG)
                                    </a>
                                </li>

                                <li>
                                    <a href="#"
                                        class="text-[1.0625rem] text-[#384964] no-underline transition-colors hover:text-[#FF002F]">
                                        Aler (SF)
                                    </a>
                                </li>

                                <li>
                                    <a href="#"
                                        class="text-[1.0625rem] text-[#384964] no-underline transition-colors hover:text-[#FF002F]">
                                        Ala-pivot (PF)
                                    </a>
                                </li>

                                <li>
                                    <a href="#"
                                        class="text-[1.0625rem] text-[#384964] no-underline transition-colors hover:text-[#FF002F]">
                                        Pivot (C)
                                    </a>
                                </li>
                            </ul>
                        </details>
                    </li>

                    <!-- DESPLEGABLE DE NACIONALITAT -->
                    <li>
                        <details>
                            <summary
                                class="cursor-pointer text-center text-[1.125rem] font-bold text-[#384964] hover:text-[#FF002F]">
                                Nacionalitat
                            </summary>

                            <ul class="ml-0 mt-2 list-none space-y-2 border-t-2 border-[#3A6AA7] p-0 pt-2">
                                <li>
                                    <a href="#"
                                        class="text-[1.0625rem] text-[#384964] no-underline transition-colors hover:text-[#FF002F]">
                                        Estats Units
                                    </a>
                                </li>

                                <li>
                                    <a href="#"
                                        class="text-[1.0625rem] text-[#384964] no-underline transition-colors hover:text-[#FF002F]">
                                        Canadà
                                    </a>
                                </li>

                                <li>
                                    <a href="#"
                                        class="text-[1.0625rem] text-[#384964] no-underline transition-colors hover:text-[#FF002F]">
                                        França
                                    </a>
                                </li>

                                <li>
                                    <a href="#"
                                        class="text-[1.0625rem] text-[#384964] no-underline transition-colors hover:text-[#FF002F]">
                                        Espanya
                                    </a>
                                </li>

                                <li>
                                    <a href="#"
                                        class="text-[1.0625rem] text-[#384964] no-underline transition-colors hover:text-[#FF002F]">
                                        Sèrbia
                                    </a>
                                </li>

                                <li>
                                    <a href="#"
                                        class="text-[1.0625rem] text-[#384964] no-underline transition-colors hover:text-[#FF002F]">
                                        Altres
                                    </a>
                                </li>
                            </ul>
                        </details>
                    </li>

                    <!-- OPCIONS D'ORDENACIÓ -->
                    <li>
                        <a href="#"
                            class="block text-center text-[1.125rem] font-bold text-[#384964] no-underline transition-colors hover:text-[#FF002F]">
                            Partits
                        </a>
                    </li>

                    <li>
                        <a href="#"
                            class="block text-center text-[1.125rem] font-bold text-[#384964] no-underline transition-colors hover:text-[#FF002F]">
                            Punts
                        </a>
                    </li>

                    <li>
                        <a href="#"
                            class="block text-center text-[1.125rem] font-bold text-[#384964] no-underline transition-colors hover:text-[#FF002F]">
                            Rebots
                        </a>
                    </li>

                    <li>
                        <a href="#"
                            class="block text-center text-[1.125rem] font-bold text-[#384964] no-underline transition-colors hover:text-[#FF002F]">
                            Assistències
                        </a>
                    </li>

                    <li>
                        <a href="#"
                            class="block text-center text-[1.125rem] font-bold text-[#384964] no-underline transition-colors hover:text-[#FF002F]">
                            Robatoris
                        </a>
                    </li>

                    <li>
                        <a href="#"
                            class="block text-center text-[1.125rem] font-bold text-[#384964] no-underline transition-colors hover:text-[#FF002F]">
                            Taps
                        </a>
                    </li>

                    <li>
                        <a href="#"
                            class="block text-center text-[1.125rem] font-bold text-[#384964] no-underline transition-colors hover:text-[#FF002F]">
                            Doble-doble
                        </a>
                    </li>

                    <li>
                        <a href="#"
                            class="block text-center text-[1.125rem] font-bold text-[#384964] no-underline transition-colors hover:text-[#FF002F]">
                            Triple-doble
                        </a>
                    </li>

                </ul>
            </aside>

        </div>
    </main>

    <!-- PEU DE PÀGINA -->
    <footer class="w-full bg-[#000000] px-4 py-5 text-center">
        <p class="text-sm text-[#D2D2D2]">
            © 2026 NBA Top 75. Tots els drets reservats.
        </p>
    </footer>

</body>


</html>