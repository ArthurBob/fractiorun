<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détail séance</title>
    <style>
        body {
            background-color: #8B0000;
            font-family: system-ui, sans-serif;
            margin: 0;
            padding: 80px 40px 40px 40px;
        }

        h1 {
            color: #ffffff;
            text-align: center;
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 40px;
        }

        .seance-layout {
            display: flex;
            gap: 40px;
            max-width: 1000px;
            margin: 0 auto;
            align-items: flex-start;
            justify-content: center;
        }

        .seance-infos {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .seance-row {
            background: #F5F5F5;
            border-radius: 12px;
            padding: 20px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 16px;
            color: #1A1A1A;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .seance-row span:last-child {
            background: #e0e0e0;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: bold;
        }

        .athlete-bloc {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }

        .athlete-photo {
            width: 280px;
            height: 280px;
            border-radius: 12px;
            object-fit: cover;
        }

        .athlete-name {
            background: #ffffff;
            border-radius: 12px;
            padding: 14px 24px;
            font-size: 16px;
            color: #1A1A1A;
            width: 100%;
            text-align: center;
            box-sizing: border-box;
        }

        .btn-retour {
            display: block;
            border-radius: 25px;
            text-align: center;
            margin-top: 40px;
            color: #ffffff;
            text-decoration: none;
            font-size: 16px;
        }
    </style>
</head>
<body>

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
                <span><?= $allureFormatee ?> /km</span>
            </div>
            <div class="seance-row">
                <span>Répétition :</span>
                <span><?= $seance['cycle'] ?></span>
            </div>
        </div>

        <?php if ($seance['photo_url']) : ?>
        <div class="athlete-bloc">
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