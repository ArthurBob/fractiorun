<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détail séance</title>
    <link rel="stylesheet" href="public/css/detail_seance.css">
</head>
<body>

    <!-- Titre généré dynamiquement depuis les données de la séance -->
    <h1>Séance : <?= $seance['cycle'] ?> × <?= $seance['distance_course'] ?>m</h1>

    <div class="seance-layout">
        <div class="seance-infos">
            <div class="seance-row">
                <span>Distance de course :</span>
                <span><?= $seance['distance_course'] ?>m</span>
            </div>
            <div class="seance-row">
                <span>Récupération :</span>
                <span><?= $seance['recuperation'] ?>s</span>
            </div>
            <div class="seance-row">
                <span>Allure (% de VMA) :</span>
                <!-- Allure calculée et formatée en min'sec'' dans SeanceController.php -->
                <span><?= $allureFormatee ?> /km</span>
            </div>
            <div class="seance-row">
                <span>Répétition :</span>
                <span><?= $seance['cycle'] ?></span>
            </div>
        </div>

        <!-- Bloc athlète affiché uniquement si une photo est associée à la séance -->
        <?php if ($seance['photo_url']) : ?>
        <div class="athlete-bloc">
            <!-- htmlspecialchars protège contre les injections XSS -->
            <img src="<?= htmlspecialchars($seance['photo_url']) ?>"
                 alt="<?= htmlspecialchars($seance['nom']) ?>"
                 class="athlete-photo">
            <p class="athlete-name">
                <?= htmlspecialchars($seance['prenom'].' '.$seance['nom']) ?>
            </p>
        </div>
        <?php endif; ?>
    </div>

    <a href="index.php?page=plan" class="btn-retour">← Retour au plan</a>

</body>
</html>