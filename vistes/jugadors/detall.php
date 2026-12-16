
<?php
require_once __DIR__ . '/../../controladors/ControladorJugadors.php';

if (!$jugador) {
    die("Jugador no trobat.");
}

// Preparar l'enllaç de YouTube per mostrar el vídeo
$videoEmbed = '';

if (!empty($jugador['video_url'])) {
    $videoUrl = $jugador['video_url'];

    if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([a-zA-Z0-9_-]+)/', $videoUrl, $coincidencies)) {
        $videoEmbed = 'https://www.youtube-nocookie.com/embed/' . $coincidencies[1];
    }
}
?>

<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= htmlspecialchars($jugador['nom'] . ' ' . $jugador['cognoms']) ?> - NBA Top 75
    </title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#F4F4F4] text-[#384964] min-h-screen">

    <main class="max-w-6xl mx-auto px-6 py-10">

        <a href="index.php" class="text-[#17408B] hover:text-[#FF002F] font-semibold">
            ← Tornar als jugadors
        </a>

        <section class="grid md:grid-cols-2 gap-8 mt-8 items-center">

            <div>
                <?php if (!empty($jugador['imatge'])): ?>
                    <img src="../../<?= htmlspecialchars($jugador['imatge']) ?>"
                         alt="<?= htmlspecialchars($jugador['nom'] . ' ' . $jugador['cognoms']) ?>"
                         class="w-full max-h-[550px] object-cover rounded-2xl shadow-lg">
                <?php else: ?>
                    <div class="bg-[#D2D2D2] rounded-2xl h-80 flex items-center justify-center">
                        Sense fotografia
                    </div>
                <?php endif; ?>
            </div>

            <div>

                <span class="inline-block bg-[#17408B] text-white px-4 py-2 rounded-full font-bold mb-4">
                    Ordre alfabètic: <?= (int) $jugador['ordre_alfabetic'] ?>
                </span>

                <h1 class="text-4xl md:text-5xl font-bold mb-4 text-[#17408B]">
                    <?= htmlspecialchars($jugador['nom'] . ' ' . $jugador['cognoms']) ?>
                </h1>

                <p class="text-xl text-[#FF002F] font-semibold mb-6">
                    <?= htmlspecialchars($jugador['posicio']) ?>
                </p>

                <div class="space-y-3">

                    <p>
                        <strong>Any de naixement:</strong>
                        <?= htmlspecialchars($jugador['any_naixement'] ?? 'No disponible') ?>
                    </p>

                    <p>
                        <strong>Nacionalitat:</strong>
                        <?= htmlspecialchars($jugador['nacionalitat'] ?? 'No disponible') ?>
                    </p>

                    <p>
                        <strong>Equips:</strong>

                        <?php if (!empty($jugador['equips'])): ?>
                            <?= htmlspecialchars(implode(', ', array_column($jugador['equips'], 'nom'))) ?>
                        <?php else: ?>
                            No disponibles
                        <?php endif; ?>

                    </p>

                    <p>
                        <strong>Saló de la Fama:</strong>
                        <?= $jugador['salo_fama'] ? 'Sí' : 'No' ?>
                    </p>

                </div>

            </div>

        </section>

        <section class="mt-12">

            <h2 class="text-2xl font-bold mb-4 text-[#17408B]">Biografia</h2>

            <div class="bg-white border border-[#D2D2D2] rounded-xl p-6 leading-relaxed shadow-sm">
                <?= nl2br(htmlspecialchars($jugador['biografia'] ?? 'Sense biografia disponible.')) ?>
            </div>

        </section>

        <section class="mt-12">

            <h2 class="text-2xl font-bold mb-6 text-[#17408B]">Palmarès</h2>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

                <?php
                $palmares = [
                    'Anells guanyats' => $jugador['anells'],
                    'MVPs' => $jugador['mvps'],
                    'All-Star' => $jugador['all_stars'],
                    'Saló de la Fama' => $jugador['salo_fama'] ? 'Sí' : 'No'
                ];
                ?>

                <?php foreach ($palmares as $nom => $valor): ?>

                    <div class="bg-white border border-[#D2D2D2] rounded-xl p-5 text-center shadow-sm">
                        <p class="text-3xl font-bold text-[#FF002F]">
                            <?= htmlspecialchars((string) $valor) ?>
                        </p>
                        <p class="text-[#384964] mt-2">
                            <?= htmlspecialchars($nom) ?>
                        </p>
                    </div>

                <?php endforeach; ?>

            </div>

        </section>

        <section class="mt-12">

            <h2 class="text-2xl font-bold mb-6 text-[#17408B]">Estadístiques de carrera</h2>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

                <?php
                $estadistiques = [
                    'Partits jugats' => $jugador['partits_jugats'],
                    'Punts' => $jugador['punts'],
                    'Rebots' => $jugador['rebots'],
                    'Assistències' => $jugador['assistencies'],
                    'Robatoris' => $jugador['robatoris'],
                    'Taps' => $jugador['taps'],
                    'Dobles-dobles' => $jugador['dobles_dobles'],
                    'Triples-dobles' => $jugador['triples_dobles']
                ];
                ?>

                <?php foreach ($estadistiques as $nom => $valor): ?>

                    <div class="bg-white border border-[#D2D2D2] rounded-xl p-5 text-center shadow-sm">
                        <p class="text-3xl font-bold text-[#17408B]">
                            <?= number_format((int) $valor, 0, ',', '.') ?>
                        </p>
                        <p class="text-[#384964] mt-2">
                            <?= htmlspecialchars($nom) ?>
                        </p>
                    </div>

                <?php endforeach; ?>

            </div>

        </section>

        <?php if ($videoEmbed !== ''): ?>

            <section class="mt-12">

                <h2 class="text-2xl font-bold mb-6 text-[#17408B]">Highlights</h2>

                <div class="aspect-video rounded-xl overflow-hidden shadow-lg">
                    <iframe
                        src="<?= htmlspecialchars($videoEmbed) ?>"
                        title="Highlights del jugador"
                        class="w-full h-full"
                        allowfullscreen>
                    </iframe>
                </div>

            </section>

        <?php endif; ?>

    </main>

</body>
</html>
