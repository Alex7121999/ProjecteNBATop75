
<?php
require_once __DIR__ . '/../../controladors/ControladorJugadors.php';
?>

<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gestió de jugadors | NBA Top 75</title>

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

                <span class="text-lg font-bold text-[#FF002F]">
                    Gestió de jugadors
                </span>
            </nav>

            <a href="../../Inici.html"
                class="rounded-md bg-[#17408B] px-5 py-2 font-semibold text-white transition hover:bg-[#3A6AA7]">
                Tornar a NBA Top 75
            </a>

        </div>
    </header>


    <!-- CONTINGUT PRINCIPAL -->
    <main class="mx-auto min-h-screen max-w-[120rem] px-6 py-10">

        <!-- TÍTOL I DESCRIPCIÓ -->
        <section class="mb-9">

            <p class="mb-2 text-sm font-semibold uppercase tracking-[0.15rem] text-[#FF002F]">
                Administració
            </p>

            <h1 class="mb-3 text-4xl font-bold uppercase tracking-wide text-[#384964]">
                Gestió de jugadors
            </h1>

            <p class="max-w-2xl text-lg text-[#384964]/80">
                Administra els 76 jugadors que formen part de la selecció oficial
                de l'NBA pel seu 75è aniversari. Consulta les seves dades,
                modifica la informació o incorpora nous jugadors.
            </p>

        </section>


        <!-- BARRA D'ACCIONS -->
        <section class="mb-8 flex flex-wrap items-center justify-between gap-4 rounded-xl border border-[#D2D2D2] bg-white p-5 shadow-sm">

            <div>
                <h2 class="text-xl font-semibold text-[#384964]">
                    Llistat de jugadors
                </h2>

                <p class="text-sm text-[#384964]/70">
                    Consulta i administra els registres de la base de dades.
                </p>
            </div>

            <a href="crear.php"
                class="rounded-md bg-[#FF002F] px-6 py-3 font-semibold text-white shadow-sm transition hover:bg-[#D90028]">
                + Afegir jugador
            </a>

        </section>


        <!-- GRAELLA DE JUGADORS -->
        <?php if (!empty($jugadors)): ?>

            <section class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

                <?php foreach ($jugadors as $jugador): ?>

                    <article class="overflow-hidden rounded-xl border border-[#D2D2D2] bg-white shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">

                        <!-- IMATGE -->
                        <div class="relative flex h-56 items-center justify-center bg-[#EEEEEE]">

                            <?php if (!empty($jugador['imatge'])): ?>

                                <img
                                    src="../../<?= htmlspecialchars($jugador['imatge']) ?>"
                                    alt="Fotografia de <?= htmlspecialchars($jugador['nom'] . ' ' . $jugador['cognoms']) ?>"
                                    class="h-full w-full object-contain p-3">

                            <?php else: ?>

                                <span class="text-sm text-[#384964]/60">
                                    Sense imatge disponible
                                </span>

                            <?php endif; ?>

                        </div>


                        <!-- INFORMACIÓ -->
                        <div class="p-5">

                            <p class="mb-1 text-sm font-semibold uppercase tracking-wider text-[#FF002F]">
                                <?= htmlspecialchars($jugador['posicio']) ?>
                            </p>

                            <h3 class="mb-4 text-2xl font-semibold leading-tight text-[#384964]">
                                <?= htmlspecialchars($jugador['nom'] . ' ' . $jugador['cognoms']) ?>
                            </h3>


                            <!-- ACCIONS -->
                            <div class="flex flex-wrap gap-2 border-t border-[#D2D2D2] pt-4">

                                <a href="detall.php?id=<?= (int)$jugador['id'] ?>"
                                    class="flex-1 rounded-md bg-[#17408B] px-3 py-2 text-center text-sm font-semibold text-white transition hover:bg-[#3A6AA7]">
                                    Veure fitxa
                                </a>

                                <a href="editar.php?id=<?= (int)$jugador['id'] ?>"
                                    class="flex-1 rounded-md border border-[#17408B] px-3 py-2 text-center text-sm font-semibold text-[#17408B] transition hover:bg-[#17408B] hover:text-white">
                                    Editar
                                </a>

                            </div>

                            <div class="mt-3">

                                <a
                                    href="../../controladors/ControladorJugadors.php?eliminar=<?= (int)$jugador['id'] ?>"
                                    onclick="return confirm('Segur que vols eliminar aquest jugador?')"
                                    class="block rounded-md px-3 py-2 text-center text-sm font-semibold text-[#FF002F] transition hover:bg-red-50">
                                    Eliminar jugador
                                </a>

                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>

            </section>

        <?php else: ?>

            <section class="rounded-xl border border-[#D2D2D2] bg-white px-6 py-16 text-center shadow-sm">

                <h2 class="mb-3 text-2xl font-semibold text-[#384964]">
                    Encara no hi ha jugadors
                </h2>

                <p class="mb-6 text-[#384964]/70">
                    Pots començar incorporant el primer jugador a la base de dades.
                </p>

                <a href="crear.php"
                    class="inline-block rounded-md bg-[#FF002F] px-6 py-3 font-semibold text-white transition hover:bg-[#D90028]">
                    Afegir primer jugador
                </a>

            </section>

        <?php endif; ?>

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
