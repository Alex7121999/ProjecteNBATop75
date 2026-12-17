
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

<body class="m-0 bg-[#D2D2D2] font-['Oswald'] text-[#384964]">

    <!-- CAPÇALERA -->
    <header class="border-b-[0.1875rem] border-[#17408B] bg-[#D2D2D2]">

        <div class="mx-auto grid max-w-[120rem] grid-cols-[1fr_auto_1fr] items-center gap-[1.25rem] px-[1.5rem] py-[0.75rem]">

            <a href="../../Inici.php" aria-label="Tornar a l'inici" class="justify-self-start">
                <img src="../../img/images.jpg"
                    alt="Logotip NBA"
                    class="h-[3.5rem] rounded-[0.75rem]">
            </a>

            <nav class="flex flex-wrap items-center justify-center justify-self-center gap-[1.5rem]">
                <span class="text-[1.5rem] font-bold uppercase text-[#FF002F]">
                    Administrador
                </span>
            </nav>

            <a href="../../Inici.php"
                class="justify-self-end rounded-[0.375rem] bg-[#17408B] px-[1.25rem] py-[0.5rem] font-semibold text-white transition hover:bg-[#3A6AA7]">
                Tornar a NBA Top 75
            </a>

        </div>
    </header>


    <!-- CONTINGUT PRINCIPAL -->
    <main class="mx-auto min-h-screen max-w-[120rem] px-[1.5rem] py-[2.5rem]">

        <!-- TÍTOL I DESCRIPCIÓ -->
        <section class="mb-[2.25rem] text-center">

            <h1 class="mb-[0.5rem] text-[1.75rem] font-bold uppercase tracking-wide text-[#17408B]">
                Gestió de jugadors
            </h1>

            <p class="mx-auto w-full text-center text-[1.125rem] text-[#384964]">
                Administra els 76 jugadors de la selecció oficial de l'NBA pel seu 75è aniversari: consulta les seves dades, modifica la informació o incorpora nous jugadors.
            </p>

        </section>


        <!-- BARRA D'ACCIONS -->
        <section class="mb-[2rem] flex flex-wrap items-center justify-between gap-[1rem] rounded-[0.75rem] border border-[#D2D2D2] bg-white p-[1.25rem]">

            <div class="text-center">
                <h2 class="text-[1.25rem] font-semibold text-[#384964]">
                    Llistat de jugadors
                </h2>

                <p class="text-[0.875rem] text-[#384964]">
                    Consulta i administra els registres de la base de dades.
                </p>
            </div>

            <a href="crear.php"
                class="rounded-[0.375rem] bg-[#FF002F] px-[1.5rem] py-[0.75rem] font-semibold text-white transition hover:bg-[#3A6AA7]">
                + Afegir jugador
            </a>

        </section>


        <!-- GRAELLA DE JUGADORS -->
        <?php if (!empty($jugadors)): ?>

            <section class="mx-auto grid grid-cols-4 gap-[1.25rem] px-[1.25rem] max-[68.75rem]:grid-cols-3 max-[48rem]:grid-cols-2 max-[30rem]:grid-cols-1 max-[30rem]:px-[0.5rem]">

                <?php foreach ($jugadors as $jugador): ?>

                    <article class="overflow-hidden rounded-[0.625rem] border-[0.1875rem] border-[#17408B] bg-white transition duration-200 hover:scale-[1.03] hover:border-[#FF002F]">

                        <!-- IMATGE -->
                        <?php if (!empty($jugador['imatge'])): ?>

                            <img
                                src="../../<?= htmlspecialchars($jugador['imatge']) ?>"
                                alt="Fotografia de <?= htmlspecialchars($jugador['nom'] . ' ' . $jugador['cognoms']) ?>"
                                class="h-[12.5rem] w-full object-cover">

                        <?php else: ?>

                            <div class="flex h-[12.5rem] w-full items-center justify-center bg-[#384964] p-[0.75rem] text-center text-white">
                                <span class="text-[0.875rem]">
                                    Sense imatge disponible
                                </span>
                            </div>

                        <?php endif; ?>


                        <!-- INFORMACIÓ DEL JUGADOR -->
                        <div class="bg-white p-[0.75rem] text-center">

                            <p class="mb-[0.25rem] text-[0.875rem] font-semibold uppercase tracking-wider text-[#FF002F]">
                                <?= htmlspecialchars($jugador['posicio']) ?>
                            </p>

                            <h3 class="text-[1.5rem] font-semibold leading-tight text-[#384964]">
                                <?= htmlspecialchars($jugador['nom'] . ' ' . $jugador['cognoms']) ?>
                            </h3>

                        </div>


                        <!-- ACCIONS AMB SEPARADOR -->
                        <div class="mx-[0.75rem] border-t-4 border-[#D2D2D2] px-0 pt-[0.75rem] pb-[0.75rem]">

                            <div class="flex flex-wrap gap-[0.5rem]">

                                <a href="detall.php?id=<?= (int)$jugador['id'] ?>"
                                    class="flex-1 rounded-[0.375rem] bg-[#17408B] px-[0.75rem] py-[0.5rem] text-center text-[0.875rem] font-semibold text-white transition hover:bg-[#3A6AA7]">
                                    Veure fitxa
                                </a>

                                <a href="editar.php?id=<?= (int)$jugador['id'] ?>"
                                    class="flex-1 rounded-[0.375rem] bg-[#3A6AA7] px-[0.75rem] py-[0.5rem] text-center text-[0.875rem] font-semibold text-white transition hover:bg-[#17408B]">
                                    Editar
                                </a>

                            </div>

                            <div class="mt-[0.75rem]">

                                <a
                                    href="../../controladors/ControladorJugadors.php?eliminar=<?= (int)$jugador['id'] ?>"
                                    onclick="return confirm('Segur que vols eliminar aquest jugador?')"
                                    class="block w-full rounded-[0.375rem] bg-[#FF002F] px-[0.75rem] py-[0.5rem] text-center text-[0.875rem] font-semibold text-white transition hover:bg-[#17408B]">
                                    Eliminar jugador
                                </a>

                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>

            </section>

        <?php else: ?>

            <section class="rounded-[0.75rem] border border-[#D2D2D2] bg-white px-[1.5rem] py-[4rem] text-center">

                <h2 class="mb-[0.75rem] text-[1.5rem] font-semibold text-[#384964]">
                    Encara no hi ha jugadors
                </h2>

                <p class="mb-[1.5rem] text-[#384964]">
                    Pots començar incorporant el primer jugador a la base de dades.
                </p>

                <a href="crear.php"
                    class="inline-block rounded-[0.375rem] bg-[#FF002F] px-[1.5rem] py-[0.75rem] font-semibold text-white transition hover:bg-[#3A6AA7]">
                    Afegir primer jugador
                </a>

            </section>

        <?php endif; ?>

    </main>


    <!-- PEU DE PÀGINA -->
    <footer class="mt-auto w-full border-t-[0.1875rem] border-[#17408B] bg-[#000000] px-[1.5rem] py-[1.25rem] text-center">

        <p class="font-semibold text-white">
            NBA TOP 75
        </p>

        <p class="text-[0.875rem] text-[#D2D2D2]">
            Gestió i administració de jugadors
        </p>

    </footer>

</body>
</html>
