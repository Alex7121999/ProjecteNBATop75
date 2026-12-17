
<?php

require_once __DIR__ . '/../php/comprovarAdministrador.php';

// Obtenir tots els usuaris.
$consulta = $connexio->query(
    "SELECT id, nom_usuari, correu, social_provider, rol
     FROM usuaris
     ORDER BY id ASC"
);

$usuaris = $consulta->fetchAll(PDO::FETCH_ASSOC);

$totalUsuaris = count($usuaris);

$totalAdministradors = count(
    array_filter($usuaris, fn($usuari) => $usuari['rol'] === 'administrador')
);

?>

<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administració - NBA Top 75</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200;300;400;500;600;700&display=swap"
        rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style>
        a:focus-visible,
        button:focus-visible,
        input:focus-visible {
            outline: 0.1875rem solid #17408B;
            outline-offset: 0.1875rem;
        }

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

    <!-- CAPÇALERA ORIGINAL D'ADMINISTRACIÓ -->
    <header class="w-full border-b-[0.1875rem] border-[#17408B] bg-[#D2D2D2]">

        <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-5">

            <h1 class="m-0 text-3xl font-bold text-[#384964] max-[30rem]:text-2xl">
                NBA TOP 75 - Administració
            </h1>

            <a href="../Inici.php"
                class="rounded-[0.3125rem] bg-[#17408B] px-5 py-3 font-bold text-white no-underline transition-colors hover:bg-[#FF002F]">
                Tornar a l'inici
            </a>

        </div>

    </header>

    <!-- CONTINGUT PRINCIPAL -->
    <main class="pb-[1.875rem]">

        <div class="mx-auto max-w-[120rem] px-6 py-8 max-[48rem]:px-5 max-[30rem]:px-3">

            <!-- TÍTOL -->
            <section class="mb-8">

                <p class="mb-2 text-base font-bold uppercase tracking-[0.125rem] text-[#3A6AA7]">
                    Panell d'administració
                </p>

                <h2 class="m-0 text-[2.5rem] font-bold uppercase tracking-[0.125rem] text-[#384964] max-[30rem]:text-[1.75rem]">
                    Gestió d'usuaris
                </h2>

                <div class="mt-3 h-[0.25rem] w-20 bg-[#FF002F]"></div>

                <p class="mt-4 text-lg text-[#384964]">
                    Consulta els comptes registrats a NBA Top 75 i els seus permisos.
                </p>

            </section>

            <!-- RESUM -->
            <section class="mb-8 grid grid-cols-2 gap-5 max-[40rem]:grid-cols-1">

                <div class="rounded-[0.625rem] border-l-[0.375rem] border-[#17408B] bg-[#D2D2D2] p-5">

                    <p class="m-0 text-base font-bold uppercase text-[#3A6AA7]">
                        Total d'usuaris
                    </p>

                    <p class="mb-0 mt-2 text-4xl font-bold text-[#17408B]">
                        <?= $totalUsuaris ?>
                    </p>

                </div>

                <div class="rounded-[0.625rem] border-l-[0.375rem] border-[#FF002F] bg-[#D2D2D2] p-5">

                    <p class="m-0 text-base font-bold uppercase text-[#3A6AA7]">
                        Administradors
                    </p>

                    <p class="mb-0 mt-2 text-4xl font-bold text-[#FF002F]">
                        <?= $totalAdministradors ?>
                    </p>

                </div>

            </section>

            <!-- TAULA -->
            <section class="overflow-hidden rounded-[0.625rem] border-[0.125rem] border-[#17408B] bg-white">

                <div class="flex items-center justify-between gap-3 bg-[#17408B] px-6 py-4">

                    <h3 class="m-0 text-xl font-bold uppercase tracking-wide text-white">
                        Usuaris registrats
                    </h3>

                    <span class="rounded-[0.3125rem] bg-[#3A6AA7] px-3 py-1 text-sm font-bold text-white">
                        NBA Top 75
                    </span>

                </div>

                <div class="overflow-x-auto">

                    <table class="w-full border-collapse text-left">

                        <thead class="bg-[#3A6AA7] text-white">

                            <tr>
                                <th class="whitespace-nowrap px-5 py-4">ID</th>
                                <th class="whitespace-nowrap px-5 py-4">Nom d'usuari</th>
                                <th class="whitespace-nowrap px-5 py-4">Correu electrònic</th>
                                <th class="whitespace-nowrap px-5 py-4">Proveïdor</th>
                                <th class="whitespace-nowrap px-5 py-4">Rol</th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php if (!empty($usuaris)): ?>

                                <?php foreach ($usuaris as $usuari): ?>

                                    <tr class="border-t border-[#D2D2D2] odd:bg-white even:bg-[#D2D2D2]">

                                        <td class="whitespace-nowrap px-5 py-5 font-medium text-[#384964]">
                                            <?= (int) $usuari['id'] ?>
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-5 font-bold text-[#384964]">
                                            <?= htmlspecialchars($usuari['nom_usuari'], ENT_QUOTES, 'UTF-8') ?>
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-5 text-[#384964]">
                                            <?= htmlspecialchars($usuari['correu'], ENT_QUOTES, 'UTF-8') ?>
                                        </td>

                                        <td class="whitespace-nowrap px-5 py-5">

                                            <?php if ($usuari['social_provider'] === 'Google'): ?>

                                                <span class="rounded-[0.3125rem] bg-[#3A6AA7] px-3 py-2 text-sm font-bold text-white">
                                                    Google
                                                </span>

                                            <?php elseif ($usuari['social_provider'] === 'GitHub'): ?>

                                                <span class="rounded-[0.3125rem] bg-[#384964] px-3 py-2 text-sm font-bold text-white">
                                                    GitHub
                                                </span>

                                            <?php else: ?>

                                                <span class="rounded-[0.3125rem] bg-[#D2D2D2] px-3 py-2 text-sm font-bold text-[#384964]">
                                                    Tradicional
                                                </span>

                                            <?php endif; ?>

                                        </td>

                                        <td class="whitespace-nowrap px-5 py-5">

                                            <?php if ($usuari['rol'] === 'administrador'): ?>

                                                <span class="rounded-[0.3125rem] bg-[#FF002F] px-3 py-2 text-sm font-bold text-white">
                                                    Administrador
                                                </span>

                                            <?php else: ?>

                                                <span class="rounded-[0.3125rem] bg-[#17408B] px-3 py-2 text-sm font-bold text-white">
                                                    Usuari
                                                </span>

                                            <?php endif; ?>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="5" class="px-5 py-10 text-center text-lg text-[#384964]">
                                        No hi ha usuaris registrats.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </section>

        </div>

    </main>

    <!-- FOOTER IGUAL QUE INICI.PHP -->
    <footer class="w-full bg-black px-4 py-5 text-center">

        <p class="text-sm text-[#D2D2D2]">
            © 2026 NBA Top 75. Tots els drets reservats.
        </p>

    </footer>

</body>

</html>
