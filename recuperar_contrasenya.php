
<?php

session_start();

$errors = [];
$missatgeInfo = '';

if (isset($_SESSION['missatge_recuperacio'])) {
    $missatgeInfo = $_SESSION['missatge_recuperacio'];
    unset($_SESSION['missatge_recuperacio']);
}

?>

<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Recupera la contrasenya del teu compte NBA Top 75.">

    <title>NBA Top 75 - Recuperar contrasenya</title>

    <!-- TIPOGRAFIA OSWALD -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200;300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- TAILWIND -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <style>
        .skip-link {
            position: absolute;
            top: -100px;
            left: 1rem;
            z-index: 100;
            padding: 0.75rem 1rem;
            background: #FFFFFF;
            color: #000000;
            border: 2px solid #000000;
        }

        .skip-link:focus {
            top: 1rem;
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible {
            outline: 3px solid #17408B;
            outline-offset: 4px;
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

<body class="m-0 flex min-h-screen flex-col items-center bg-[#D2D2D2] font-['Oswald'] text-black">

    <!-- ENLLAÇ PER SALTAR AL CONTINGUT -->
    <a href="#contingut" class="skip-link">
        Salta al contingut principal
    </a>

    <!-- CONTENIDOR PRINCIPAL -->
    <main id="contingut"
        class="flex flex-1 w-full items-center justify-center px-[0.9375rem] py-[0.9375rem]">

        <div
            class="flex min-h-[32.5rem] w-[80%] max-w-[62.5rem] rounded-[1.5625rem] border-[0.1875rem] border-black bg-white shadow-[0_0.625rem_1.875rem_#384964] max-[62rem]:w-[90%] max-[62rem]:flex-col">

            <!-- ZONA ESQUERRA -->
            <section aria-label="Navegació principal"
                class="flex flex-1 flex-col items-center justify-center">

                <img src="img/images.jpg"
                    alt="Logotip de l'NBA"
                    class="w-[20rem] max-w-[85%] object-contain max-[62rem]:mt-5 max-[62rem]:w-[15.625rem]">

                <nav aria-label="Navegació del compte"
                    class="mt-5 flex gap-[0.9375rem] max-[36rem]:flex-col max-[36rem]:gap-[0.625rem]">

                    <a href="login.php"
                        class="rounded-[1.25rem] border-2 border-black bg-[#3A6AA7] px-[1.5625rem] py-[0.625rem] font-bold text-black no-underline transition-colors duration-300 hover:bg-[#17408B] hover:text-white">
                        INICIAR SESSIÓ
                    </a>

                    <a href="Inici.php"
                        class="rounded-[1.25rem] border-2 border-black bg-[#3A6AA7] px-[1.5625rem] py-[0.625rem] font-bold text-black no-underline transition-colors duration-300 hover:bg-[#17408B] hover:text-white">
                        TORNAR
                    </a>

                </nav>

            </section>

            <!-- ZONA DRETA -->
            <section aria-labelledby="titol-recuperacio"
                class="flex w-[26.875rem] flex-col justify-center p-[1.875rem] max-[62rem]:w-full max-[36rem]:p-5">

                <h1 id="titol-recuperacio"
                    class="mb-[1.5625rem] text-center text-[2.5rem] font-bold text-[#3A6AA7] max-[36rem]:text-[2rem]">
                    RECUPERAR CONTRASENYA
                </h1>

                <p class="mb-5 text-center text-sm text-[#384964]">
                    Introdueix el correu electrònic associat al teu compte
                    i t'enviarem les instruccions per recuperar la contrasenya.
                </p>

                <!-- MISSATGE D'INFORMACIÓ -->
                <?php if ($missatgeInfo !== ''): ?>
                    <div role="status"
                        class="mb-4 rounded-lg border-2 border-[#3A6AA7] bg-white p-3 text-center text-sm font-bold text-[#17408B]">
                        <?= htmlspecialchars($missatgeInfo, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <!-- MISSATGES D'ERROR -->
                <?php if (!empty($errors)): ?>
                    <div role="alert"
                        class="mb-4 rounded-lg border-2 border-[#FF002F] bg-white p-3 text-center text-sm font-bold text-[#FF002F]">
                        <?php foreach ($errors as $error): ?>
                            <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- FORMULARI DE RECUPERACIÓ -->
                <form id="recuperacio-form"
                    class="w-full"
                    action="controladors/ControladorRecuperarContrasenya.php"
                    method="POST">

                    <label for="correu"
                        class="mb-1 ml-[0.625rem] block text-[0.7rem] font-bold">
                        CORREU ELECTRÒNIC
                    </label>

                    <input
                        type="email"
                        id="correu"
                        name="correu"
                        placeholder="Introdueix el teu correu"
                        maxlength="254"
                        autocomplete="email"
                        required
                        aria-describedby="error-correu"
                        class="mb-1 h-[3rem] w-full rounded-[1.25rem] border-2 border-black bg-[#D2D2D2] px-[0.9375rem] py-[0.625rem] text-[0.9rem] placeholder:text-[#384964] focus:border-[#17408B] focus:outline-none">

                    <p id="error-correu"
                        class="mb-3 ml-2 text-sm font-bold text-[#FF002F]"
                        aria-live="polite"></p>

                    <!-- BOTÓ D'ENVIAMENT -->
                    <button type="submit"
                        class="mx-auto mt-[0.625rem] block cursor-pointer rounded-[1.25rem] border-2 border-black bg-[#FF002F] px-[1.875rem] py-[0.625rem] text-[0.9rem] font-bold text-black transition-colors duration-300 hover:bg-[#17408B] hover:text-white">
                        ENVIAR INSTRUCCIONS
                    </button>

                </form>

                <!-- TORNAR AL LOGIN -->
                <p class="mt-6 text-center text-sm">
                    <a href="login.php"
                        class="font-bold text-[#17408B] underline transition-colors duration-300 hover:text-[#FF002F]">
                        Tornar a iniciar sessió
                    </a>
                </p>

            </section>

        </div>

    </main>

    <!-- FOOTER -->
    <footer class="w-full bg-black px-4 py-5 text-center">
        <p class="text-sm text-[#D2D2D2]">
            © 2026 NBA Top 75. Tots els drets reservats.
        </p>
    </footer>

    <!-- VALIDACIÓ DEL FORMULARI -->
    <script>

        const formulari = document.getElementById("recuperacio-form");

        const correu = document.getElementById("correu");

        const errorCorreu = document.getElementById("error-correu");

        formulari.addEventListener("submit", function (event) {

            errorCorreu.textContent = "";

            correu.removeAttribute("aria-invalid");

            let correcte = true;

            if (correu.value.trim() === "") {

                errorCorreu.textContent = "Has d'introduir el teu correu electrònic.";

                correu.setAttribute("aria-invalid", "true");

                correcte = false;

            } else if (!correu.validity.valid) {

                errorCorreu.textContent = "Introdueix una adreça de correu vàlida.";

                correu.setAttribute("aria-invalid", "true");

                correcte = false;

            }

            if (!correcte) {

                event.preventDefault();

                correu.focus();

            }

        });

        correu.addEventListener("input", function () {

            errorCorreu.textContent = "";

            correu.removeAttribute("aria-invalid");

        });

    </script>

</body>
</html>
