<style>
    h1 {
        color: #ffffff;
        text-align: center;
        font-size: 2rem;
        font-family: system-ui, sans-serif;
        margin-bottom: 40px;
    }

    .admin-container {
        padding: 20px 100px;
    }

    .admin-row {
        background: #ffffff;
        border-radius: 12px;
        padding: 20px 24px;
        margin-bottom: 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        font-family: system-ui, sans-serif;
        font-size: 16px;
        color: #1A1A1A;
    }

    .btn-modifier {
        background: #E0E0E0;
        color: #333333;
        border: none;
        border-radius: 8px;
        padding: 8px 16px;
        cursor: pointer;
        font-size: 14px;
        margin-right: 8px;
    }

    .btn-supprimer {
        background: #CC0000;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        padding: 8px 16px;
        cursor: pointer;
        font-size: 14px;
    }

    .btn-ajouter {
        background: #28A745;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        padding: 12px 24px;
        cursor: pointer;
        font-size: 16px;
        display: block;
        margin: 30px auto 0 auto;
    }

    .btn-actions {
        display: flex;
        gap: 8px;
    }
</style>

<div class="admin-container">
    <h1>Update séance</h1>

    <?php $i = 1; ?>
    <?php foreach ($seances as $seance) : ?>
        <div class="admin-row">
            <!-- Titre généré dynamiquement : cycle x distance_course -->
            <span>Séance <?= $i ?> : <?= $seance['cycle'] ?> × <?= $seance['distance_course'] ?>m</span>
            <div class="btn-actions">

                <!-- Bouton modifier : redirige vers le formulaire pré-rempli avec l'id de la séance -->
                <a href="index.php?page=admin&action=form&id=<?= $seance['seance_id'] ?>">
                    <button class="btn-modifier">Modifier séance ✎</button>
                </a>

                <!-- Bouton supprimer : envoie l'id de la séance en POST -->
                <form action="index.php?page=admin" method="post" style="display:inline;">
                    <input type="hidden" name="seance_id" value="<?= $seance['seance_id'] ?>">
                    <button type="submit" name="action" value="Supprimer" class="btn-supprimer">Supprimer séance ✕</button>
                </form>
            </div>
        </div>
        <?php $i++; ?>
    <?php endforeach; ?>

    <!-- Bouton ajouter : redirige vers le formulaire vide -->
    <a href="index.php?page=admin&action=form">
        <button class="btn-ajouter">Ajouter séance</button>
    </a>
</div>

</body>
</html>