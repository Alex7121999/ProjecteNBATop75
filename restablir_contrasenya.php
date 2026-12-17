
<?php

session_start();

require_once __DIR__ . '/models/Usuari.php';

$errors = [];
$token = trim($_GET['token'] ?? $_POST['token'] ?? '');

$tokenValid = false;
$usuariModel = new Usuari();
$usuari = null;

// Comprovar que el token tingui el format esperat.
if (preg_match('/^[a-f0-9]{64}$/', $token)) {

    $tokenHash = hash('sha256', $token);
    $usuari = $usuariModel->obtenirTokenRecuperacio($tokenHash);

    $tokenValid = $usuari !== false;
}

if (!$tokenValid) {
    $errors[] = 'Aquest enllaç de recuperació no és vàlid o ha caducat.';
}

// Processar el formulari.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $tokenValid) {

    $contrasenya = $_POST['contrasenya'] ?? '';
    $repetirContrasenya = $_POST['repetir_contrasenya'] ?? '';

    if ($contrasenya === '' || $repetirContrasenya === '') {
        $errors[] = 'Has d\'emplenar tots els camps.';
    }

    if (strlen($contrasenya) < 8) {
        $errors[] = 'La contrasenya ha de tenir almenys 8 caràcters.';
    }

    if ($contrasenya !== $repetirContrasenya) {
        $errors[] = 'Les contrasenyes no coincideixen.';
    }

    if (empty($errors)) {

        try {

            // Actualitzar la contrasenya.
            $usuariModel->actualitzarContrasenya(
                $usuari['usuari_id'],
                $contrasenya
            );

            // Eliminar el token utilitzat.
            $usuariModel->eliminarTokenRecuperacio($tokenHash);

            // Eliminar altres tokens de recuperació.
            $usuariModel->eliminarTokensRecuperacioUsuari(
                $usuari['usuari_id']
            );

            // Revocar les sessions recordades.
            $usuariModel->eliminarTokensUsuari(
                $usuari['usuari_id']
            );

            $_SESSION['missatge_login'] =
                'La contrasenya s’ha actualitzat correctament. Ja pots iniciar sessió.';

            header('Location: login.php');
            exit;

        } catch (Throwable $e) {

            error_log('Error canviant la contrasenya: ' . $e->getMessage());

            $errors[] = 'No s’ha pogut actualitzar la contrasenya. Torna-ho a provar.';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Estableix una nova contrasenya per al teu compte NBA Top 75.">

    <title>NBA Top 75 - Restablir contrasenya</title>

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

        input[aria-invalid="true"] {
            border-color: #FF002F;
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
            <section aria-labelledby="titol-restablir"
                class="flex w-[26.875rem] flex-col justify-center p-[1.875rem] max-[62rem]:w-full max-[36rem]:p-5">

                <?php if (!$tokenValid): ?>

                    <!-- TOKEN NO VÀLID -->
                    <h1 id="titol-restablir"
                        class="mb-[1.5625rem] text-center text-[2.5rem] font-bold text-[#3A6AA7] max-[36rem]:text-[2rem]">
                        ENLLAÇ NO VÀLID
                    </h1>

                    <div role="alert"
                        class="mb-4 rounded-lg border-2 border-[#FF002F] bg-white p-3 text-center text-sm font-bold text-[#FF002F]">

                        <?php foreach ($errors as $error): ?>
                            <p>
                                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                            </p>
                        <?php endforeach; ?>

                    </div>

                    <p class="mb-5 text-center text-sm text-[#384964]">
                        Sol·licita un nou enllaç per recuperar la contrasenya.
                    </p>

                    <a href="recuperar_contrasenya.php"
                        class="mx-auto rounded-[1.25rem] border-2 border-black bg-[#FF002F] px-[1.875rem] py-[0.625rem] text-center text-sm font-bold text-black no-underline transition-colors duration-300 hover:bg-[#17408B] hover:text-white">
                        RECUPERAR CONTRASENYA
                    </a>

                <?php else: ?>

                    <!-- TÍTOL -->
                    <h1 id="titol-restablir"
                        class="mb-[1.5625rem] text-center text-[2.5rem] font-bold text-[#3A6AA7] max-[36rem]:text-[2rem]">
                        RESTABLIR CONTRASENYA
                    </h1>

                    <p class="mb-5 text-center text-sm text-[#384964]">
                        Introdueix la teva nova contrasenya i repeteix-la per confirmar-la.
                    </p>

                    <!-- MISSATGES D'ERROR -->
                    <?php if (!empty($errors)): ?>

                        <div role="alert"
                            class="mb-4 rounded-lg border-2 border-[#FF002F] bg-white p-3 text-center text-sm font-bold text-[#FF002F]">

                            <?php foreach ($errors as $error): ?>
                                <p>
                                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            <?php endforeach; ?>

                        </div>

                    <?php endif; ?>

                    <!-- FORMULARI -->
                    <form id="restablir-form"
                        class="w-full"
                        action="restablir_contrasenya.php"
                        method="POST">

                        <input
                            type="hidden"
                            name="token"
                            value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">

                        <!-- NOVA CONTRASENYA -->
                        <label for="contrasenya"
                            class="mb-1 ml-[0.625rem] block text-[0.7rem] font-bold">
                            NOVA CONTRASENYA
                        </label>

                        <input
                            type="password"
                            id="contrasenya"
                            name="contrasenya"
                            placeholder="Introdueix la nova contrasenya"
                            minlength="8"
                            autocomplete="new-password"
                            required
                            aria-describedby="error-contrasenya"
                            class="mb-1 h-[3rem] w-full rounded-[1.25rem] border-2 border-black bg-[#D2D2D2] px-[0.9375rem] py-[0.625rem] text-[0.9rem] placeholder:text-[#384964] focus:border-[#17408B] focus:outline-none">

                        <p id="error-contrasenya"
                            class="mb-3 ml-2 text-sm font-bold text-[#FF002F]"
                            aria-live="polite"></p>

                        <!-- REPETIR CONTRASENYA -->
                        <label for="repetir_contrasenya"
                            class="mb-1 ml-[0.625rem] block text-[0.7rem] font-bold">
                            REPETEIX LA CONTRASENYA
                        </label>

                        <input
                            type="password"
                            id="repetir_contrasenya"
                            name="repetir_contrasenya"
                            placeholder="Repeteix la nova contrasenya"
                            minlength="8"
                            autocomplete="new-password"
                            required
                            aria-describedby="error-repetir"
                            class="mb-1 h-[3rem] w-full rounded-[1.25rem] border-2 border-black bg-[#D2D2D2] px-[0.9375rem] py-[0.625rem] text-[0.9rem] placeholder:text-[#384964] focus:border-[#17408B] focus:outline-none">

                        <p id="error-repetir"
                            class="mb-3 ml-2 text-sm font-bold text-[#FF002F]"
                            aria-live="polite"></p>

                        <!-- BOTÓ -->
                        <button type="submit"
                            class="mx-auto mt-[0.625rem] block cursor-pointer rounded-[1.25rem] border-2 border-black bg-[#FF002F] px-[1.875rem] py-[0.625rem] text-[0.9rem] font-bold text-black transition-colors duration-300 hover:bg-[#17408B] hover:text-white">
                            ACTUALITZAR CONTRASENYA
                        </button>

                    </form>

                    <p class="mt-6 text-center text-sm">
                        <a href="login.php"
                            class="font-bold text-[#17408B] underline transition-colors duration-300 hover:text-[#FF002F]">
                            Tornar a iniciar sessió
                        </a>
                    </p>

                <?php endif; ?>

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

        const formulari = document.getElementById("restablir-form");

        if (formulari) {

            const contrasenya = document.getElementById("contrasenya");
            const repetirContrasenya = document.getElementById("repetir_contrasenya");

            const errorContrasenya = document.getElementById("error-contrasenya");
            const errorRepetir = document.getElementById("error-repetir");

            formulari.addEventListener("submit", function (event) {

                errorContrasenya.textContent = "";
                errorRepetir.textContent = "";

                contrasenya.removeAttribute("aria-invalid");
                repetirContrasenya.removeAttribute("aria-invalid");

                let correcte = true;

                if (contrasenya.value.length < 8) {

                    errorContrasenya.textContent = "La contrasenya ha de tenir almenys 8 caràcters.";

                    contrasenya.setAttribute("aria-invalid", "true");

                    correcte = false;

                }

                if (repetirContrasenya.value === "") {

                    errorRepetir.textContent = "Has de repetir la contrasenya.";

                    repetirContrasenya.setAttribute("aria-invalid", "true");

                    correcte = false;

                } else if (contrasenya.value !== repetirContrasenya.value) {

                    errorRepetir.textContent = "Les contrasenyes no coincideixen.";

                    repetirContrasenya.setAttribute("aria-invalid", "true");

                    correcte = false;

                }

                if (!correcte) {

                    event.preventDefault();

                    if (contrasenya.value.length < 8) {
                        contrasenya.focus();
                    } else {
                        repetirContrasenya.focus();
                    }

                }

            });

            contrasenya.addEventListener("input", function () {
                errorContrasenya.textContent = "";
                contrasenya.removeAttribute("aria-invalid");
            });

            repetirContrasenya.addEventListener("input", function () {
                errorRepetir.textContent = "";
                repetirContrasenya.removeAttribute("aria-invalid");
            });

        }

    </script>

</body>
</html>
