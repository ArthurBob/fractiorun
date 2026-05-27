<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Plan hebdomadaire</title>
    <style>
        body {
            background-color: #8B0000;
            font-family: system-ui, sans-serif;
            margin: 0;
            padding: 40px;
        }

        h1 {
            color: #ffffff;
            text-align: center;
            font-size: 32px;
            margin-bottom: 40px;
        }

        .carte {
            background: #ffffff;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 18px;
            cursor: pointer;
        }

        .carte a {
            text-decoration: none;
            color: #000000;
        }
    </style>
</head>
<body>

    <h1>Plan hebdomadaire</h1>

    <?php $i = 1; ?>
    <?php foreach ($seance_reco as $seance) : ?>
        <div class="carte">
            <a href="index.php?page=seance&id=<?php echo $seance['seance_id']; ?>">
                Séance <?php echo $i; ?> : 
                <?php echo $seance['cycle']; ?> × 
                <?php echo $seance['distance_course']; ?>m
            </a>
        </div>
        <?php $i++; ?>
    <?php endforeach; ?>

</body>
</html>