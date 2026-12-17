<?php

session_start();

require_once __DIR__ . '/php/configuracio.php';

$missatgeError = '';
$missatgeCorrecte = '';

// Missatge després de recuperar la contrasenya.
if (isset($_SESSION['missatge_login'])) {
    $missatgeCorrecte = $_SESSION['missatge_login'];
    unset($_SESSION['missatge_login']);
}

// Errors d'inici de sessió.
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'camps_buits':
            $missatgeError = "Has d'introduir l’usuari i la contrasenya.";
            break;

        case 'credencials_incorrectes':
            $missatgeError = 'L’usuari o la contrasenya són incorrectes.';
            break;

        case 'recaptcha':
            $missatgeError = 'Has de completar la verificació reCAPTCHA.';
            break;

        case 'compte_existent':
            $missatgeError = 'Aquest correu ja està registrat. Inicia sessió amb el teu compte habitual.';
            break;

        case 'google':
            $missatgeError = 'No s’ha pogut iniciar sessió amb Google. Torna-ho a provar.';
            break;

        case 'github':
            $missatgeError = 'No s’ha pogut iniciar sessió amb GitHub. Torna-ho a provar.';
            break;

        default:
            $missatgeError = 'S’ha produït un error en iniciar sessió.';
            break;
    }
}

// Registre correcte.
if (isset($_GET['registre']) && $_GET['registre'] === 'correcte') {
    $missatgeCorrecte = 'Registre completat correctament. Ja pots iniciar sessió.';
}

?>

<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Inicia sessió a NBA Top 75.">

    <title>NBA Top 75 - Inici de sessió</title>

    <!-- Tipografia Oswald -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200;300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Tailwind -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <!-- Google reCAPTCHA v2 -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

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

        /* Reducció de la mida del reCAPTCHA */
        .recaptcha-container .g-recaptcha {
            transform: scale(0.60);
            transform-origin: center top;
        }

        .recaptcha-container {
            height: 48px;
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

                <img src="img/images.jpg" alt="Logotip de l'NBA"
                    class="w-[20rem] max-w-[85%] object-contain max-[62rem]:mt-5 max-[62rem]:w-[15.625rem]">

                <nav aria-label="Navegació del compte"
                    class="mt-5 flex gap-[0.9375rem] max-[36rem]:flex-col max-[36rem]:gap-[0.625rem]">

                    <a href="register.php"
                        class="rounded-[1.25rem] border-2 border-black bg-[#3A6AA7] px-[1.5625rem] py-[0.625rem] font-bold text-black no-underline transition-colors duration-300 hover:bg-[#17408B] hover:text-white">
                        REGISTRA'T
                    </a>

                    <a href="Inici.php"
                        class="rounded-[1.25rem] border-2 border-black bg-[#3A6AA7] px-[1.5625rem] py-[0.625rem] font-bold text-black no-underline transition-colors duration-300 hover:bg-[#17408B] hover:text-white">
                        TORNAR
                    </a>

                </nav>

            </section>

            <!-- ZONA DRETA -->
            <section aria-labelledby="titol-login"
                class="flex w-[26.875rem] flex-col justify-center p-[1.875rem] max-[62rem]:w-full max-[36rem]:p-5">

                <h1 id="titol-login"
                    class="mb-[1.5625rem] text-center text-[3rem] font-bold text-[#3A6AA7] max-[36rem]:text-[2.2rem]">
                    INICI DE SESSIÓ
                </h1>

                <!-- MISSATGE DE CONFIRMACIÓ -->
                <?php if ($missatgeCorrecte !== ''): ?>
                    <div role="status"
                        class="mb-4 rounded-lg border-2 border-[#3A6AA7] bg-white p-3 text-center text-sm font-bold text-[#17408B]">
                        <?= htmlspecialchars($missatgeCorrecte, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <!-- MISSATGE D'ERROR DEL SERVIDOR -->
                <?php if ($missatgeError !== ''): ?>
                    <div role="alert"
                        class="mb-4 rounded-lg border-2 border-[#FF002F] bg-white p-3 text-center text-sm font-bold text-[#FF002F]">
                        <?= htmlspecialchars($missatgeError, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <!-- FORMULARI -->
                <form id="login-form"
                    class="w-full"
                    action="controladors/ControladorLogin.php"
                    method="POST"
                    novalidate>

                    <!-- USUARI -->
                    <label for="user" class="mb-1 ml-[0.625rem] block text-[0.7rem] font-bold">
                        USUARI
                    </label>

                    <input type="text" id="user" name="user"
                        placeholder="Introdueix el teu usuari"
                        autocomplete="username"
                        required
                        aria-describedby="error-user"
                        class="mb-1 h-[3rem] w-full rounded-[1.25rem] border-2 border-black bg-[#D2D2D2] px-[0.9375rem] py-[0.625rem] text-[0.9rem] placeholder:text-[#384964] focus:border-[#17408B] focus:outline-none">

                    <p id="error-user" class="mb-3 ml-2 text-sm font-bold text-[#FF002F]"
                        aria-live="polite"></p>

                    <!-- CONTRASENYA -->
                    <label for="password" class="mb-1 ml-[0.625rem] block text-[0.7rem] font-bold">
                        CONTRASENYA
                    </label>

                    <input type="password" id="password" name="password"
                        placeholder="Introdueix la contrasenya"
                        autocomplete="current-password"
                        required
                        aria-describedby="error-password"
                        class="mb-1 h-[3rem] w-full rounded-[1.25rem] border-2 border-black bg-[#D2D2D2] px-[0.9375rem] py-[0.625rem] text-[0.9rem] placeholder:text-[#384964] focus:border-[#17408B] focus:outline-none">

                    <p id="error-password" class="mb-3 ml-2 text-sm font-bold text-[#FF002F]"
                        aria-live="polite"></p>

                    <!-- RECORDAR-ME -->
                    <div class="mb-4 flex items-center gap-2">
                        <input
                            type="checkbox"
                            id="recordar"
                            name="recordar"
                            value="1"
                            class="h-4 w-4 cursor-pointer">

                        <label for="recordar" class="cursor-pointer text-sm">
                            Recordar-me
                        </label>
                    </div>

                    <!-- RECUPERAR CONTRASENYA -->
                    <div class="mb-4 text-left">
                        <a href="recuperar_contrasenya.php"
                            class="text-[0.8rem] text-[#17408B] underline transition-colors duration-300 hover:text-[#FF002F]">
                            Has oblidat la contrasenya?
                        </a>
                    </div>

                    <!-- GOOGLE reCAPTCHA v2 -->
                    <div class="mb-3 flex justify-center recaptcha-container">
                        <div
                            class="g-recaptcha"
                            data-sitekey="<?= htmlspecialchars(RECAPTCHA_SITE_KEY, ENT_QUOTES, 'UTF-8') ?>">
                        </div>
                    </div>

                    <!-- BOTÓ D'ACCÉS -->
                    <button type="submit"
                        class="mx-auto mt-[0.625rem] block cursor-pointer rounded-[1.25rem] border-2 border-black bg-[#FF002F] px-[1.875rem] py-[0.625rem] text-[0.9rem] font-bold text-black transition-colors duration-300 hover:bg-[#17408B] hover:text-white">

                        INICIA LA SESSIÓ

                    </button>

                </form>

                <!-- SEPARADOR -->
                <div class="my-6 flex items-center gap-3" aria-hidden="true">

                    <div class="h-px flex-1 bg-[#384964]"></div>

                    <span class="text-[0.75rem] font-bold text-[#384964]">
                        O INICIA LA SESSIÓ AMB
                    </span>

                    <div class="h-px flex-1 bg-[#384964]"></div>

                </div>

                <!-- AUTENTICACIÓ AMB GOOGLE I GITHUB -->
                <div class="flex justify-center gap-[0.9375rem]">

                    <!-- GOOGLE -->
                    <a href="controladors/ControladorSocial.php"
                        aria-label="Inicia la sessió amb Google"
                        class="flex h-[2.8125rem] w-[2.8125rem] cursor-pointer items-center justify-center rounded-full border-2 border-black bg-white transition-colors duration-300 hover:bg-[#D2D2D2]">

                        <img src="img/logogoogle.png" alt=""
                            class="h-[1.5625rem] w-[1.5625rem] object-contain">

                    </a>

                    <!-- GITHUB -->
                    <a href="controladors/ControladorGitHub.php"
                        aria-label="Inicia la sessió amb GitHub"
                        class="flex h-[2.8125rem] w-[2.8125rem] cursor-pointer items-center justify-center rounded-full border-2 border-black bg-white transition-colors duration-300 hover:bg-[#D2D2D2]">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24"
                            class="h-[1.5625rem] w-[1.5625rem]"
                            fill="currentColor"
                            aria-hidden="true">

                            <path d="M12 .297a12 12 0 0 0-3.79 23.385c.6.111.82-.261.82-.577v-2.234c-3.338.726-4.043-1.416-4.043-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.09-.745.083-.729.083-.729 1.205.085 1.84 1.237 1.84 1.237 1.07 1.834 2.807 1.304 3.492.997.108-.775.418-1.305.762-1.605-2.665-.304-5.467-1.332-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.536-1.524.117-3.176 0 0 1.008-.322 3.301 1.23a11.5 11.5 0 0 1 6.01 0c2.292-1.552 3.298-1.23 3.298-1.23.655 1.652.243 2.873.12 3.176.77.84 1.235 1.91 1.235 3.221 0 4.61-2.807 5.624-5.479 5.921.43.372.814 1.102.814 2.222v3.293c0 .319.216.694.825.576A12.001 12.001 0 0 0 12 .297" />
                        </svg>

                    </a>

                </div>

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
        const formulari = document.getElementById("login-form");

        const usuari = document.getElementById("user");
        const contrasenya = document.getElementById("password");

        const errorUsuari = document.getElementById("error-user");
        const errorContrasenya = document.getElementById("error-password");

        formulari.addEventListener("submit", function(event) {

            errorUsuari.textContent = "";
            errorContrasenya.textContent = "";

            usuari.removeAttribute("aria-invalid");
            contrasenya.removeAttribute("aria-invalid");

            let correcte = true;

            if (usuari.value.trim() === "") {
                errorUsuari.textContent = "Has d'introduir el teu usuari.";
                usuari.setAttribute("aria-invalid", "true");
                correcte = false;
            }

            if (contrasenya.value === "") {
                errorContrasenya.textContent = "Has d'introduir la contrasenya.";
                contrasenya.setAttribute("aria-invalid", "true");
                correcte = false;
            }

            if (!correcte) {
                event.preventDefault();

                if (usuari.value.trim() === "") {
                    usuari.focus();
                } else {
                    contrasenya.focus();
                }
            }
        });

        usuari.addEventListener("input", function() {
            errorUsuari.textContent = "";
            usuari.removeAttribute("aria-invalid");
        });

        contrasenya.addEventListener("input", function() {
            errorContrasenya.textContent = "";
            contrasenya.removeAttribute("aria-invalid");
        });
    </script>

</body>

</html>