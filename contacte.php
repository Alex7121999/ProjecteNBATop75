<?php
// Recuperem les dades introduïdes per l'usuari per mantenir-les si hi ha errors.
$nom = htmlspecialchars($dades['nom'] ?? '', ENT_QUOTES, 'UTF-8');
$correu = htmlspecialchars($dades['correu'] ?? '', ENT_QUOTES, 'UTF-8');
$missatge = htmlspecialchars($dades['missatge'] ?? '', ENT_QUOTES, 'UTF-8');

$errors = $errors ?? [];
$missatgeInfo = $missatgeInfo ?? '';
?>

<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Contacta amb NBA Top 75.">
    <title>Contacte | NBA Top 75</title>

    <!-- Tipografia Oswald -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200;300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Tailwind CSS v4 -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="m-0 min-h-screen bg-white font-['Oswald'] text-black">

    <!-- CAPÇALERA -->
    <header class="w-full border-b-[0.1875rem] border-[#17408B] bg-[#D2D2D2]">
        <div class="mx-auto flex max-w-[120rem] items-center justify-between gap-5 px-5 py-3">

            <a href="Inici.php" class="shrink-0" aria-label="Tornar a l'inici">
                <img src="img/images.jpg" alt="Logotip de l'NBA"
                    class="h-14 rounded-[0.9375rem]">
            </a>

            <nav aria-label="Navegació principal">
                <a href="Inici.php"
                    class="text-[1.125rem] font-bold text-[#384964] no-underline transition-colors hover:text-[#FF002F]">
                    Tornar a l'inici
                </a>
            </nav>

        </div>
    </header>

    <!-- CONTINGUT PRINCIPAL -->
    <main class="mx-auto max-w-[55rem] px-5 py-12">

        <section aria-labelledby="titol-contacte"
            class="rounded-[0.625rem] border-[0.1875rem] border-[#17408B] bg-[#D2D2D2] p-8 shadow-lg max-[30rem]:p-5">

            <h1 id="titol-contacte"
                class="mb-3 text-center text-[2.5rem] font-bold uppercase tracking-[0.125rem] text-[#384964]">
                Contacta amb nosaltres
            </h1>

            <p class="mb-8 text-center text-[1.125rem] text-[#384964]">
                Tens alguna pregunta o suggeriment sobre NBA Top 75?
                Envia'ns un missatge.
            </p>

            <!-- MISSATGES D'ERROR O CONFIRMACIÓ -->
            <?php if (!empty($errors)): ?>
                <div class="mb-5 rounded-md border-2 border-[#FF002F] bg-white p-4 text-[#384964]">
                    <p class="mb-2 font-bold">S'han trobat els errors següents:</p>
                    <ul class="list-inside list-disc">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if ($missatgeInfo !== ''): ?>
                <p class="mb-5 rounded-md bg-white p-4 text-center font-bold text-[#17408B]">
                    <?= htmlspecialchars($missatgeInfo, ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <!-- FORMULARI -->
            <form action="php/processar-contacte.php" method="POST"
                class="flex flex-col gap-5">

                <!-- NOM -->
                <div class="flex flex-col gap-2">
                    <label for="nom" class="font-bold text-[#384964]">
                        Nom
                    </label>

                    <input type="text" id="nom" name="nom"
                        placeholder="Introdueix el teu nom"
                        value="<?= $nom ?>"
                        required maxlength="100"
                        autocomplete="name"
                        class="rounded-[0.3125rem] border-2 border-[#17408B] bg-white px-4 py-3 text-black outline-none transition-colors focus:border-[#FF002F]">
                </div>

                <!-- ADREÇA DE CORREU ELECTRÒNIC -->
                <div class="flex flex-col gap-2">
                    <label for="correu" class="font-bold text-[#384964]">
                        Adreça de correu electrònic
                    </label>

                    <input type="email" id="correu" name="correu"
                        placeholder="exemple@correu.com"
                        value="<?= $correu ?>"
                        required maxlength="254"
                        autocomplete="email"
                        class="rounded-[0.3125rem] border-2 border-[#17408B] bg-white px-4 py-3 text-black outline-none transition-colors focus:border-[#FF002F]">
                </div>

                <!-- MISSATGE -->
                <div class="flex flex-col gap-2">
                    <label for="missatge" class="font-bold text-[#384964]">
                        Text del missatge
                    </label>

                    <textarea id="missatge" name="missatge"
                        placeholder="Escriu aquí el teu missatge..."
                        required maxlength="3000" rows="6"
                        class="resize-y rounded-[0.3125rem] border-2 border-[#17408B] bg-white px-4 py-3 text-black outline-none transition-colors focus:border-[#FF002F]"><?= $missatge ?></textarea>
                </div>

                <!-- BOTÓ D'ENVIAMENT -->
                <button type="submit"
                    class="mt-2 rounded-[0.3125rem] bg-[#FF002F] px-6 py-3 text-[1.125rem] font-bold text-white transition-opacity hover:opacity-80 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#17408B]">
                    Enviar missatge
                </button>

            </form>

        </section>

    </main>

    <!-- PEU DE PÀGINA -->
    <footer class="mt-auto w-full bg-[#000000] px-4 py-5 text-center">
        <p class="text-sm text-[#D2D2D2]">
            © 2026 NBA Top 75. Tots els drets reservats.
        </p>
    </footer>

</body>

</html>