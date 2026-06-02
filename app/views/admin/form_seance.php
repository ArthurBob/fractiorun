<style>
    h1 {
        color: #ffffff;
        text-align: center;
        font-size: 2rem;
        font-family: system-ui, sans-serif;
        margin-bottom: 40px;
    }

    .form-container {
        max-width: 600px;
        margin: 0 auto;
        background: #ffffff;
        border-radius: 12px;
        padding: 40px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        font-family: system-ui, sans-serif;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        color: #8B0000;
        font-weight: bold;
        margin-bottom: 6px;
    }

    .form-group input, .form-group select {
        width: 100%;
        padding: 12px;
        border: 1px solid #E0E0E0;
        border-radius: 8px;
        font-size: 16px;
        box-sizing: border-box;
        color: #1A1A1A;
    }

    .btn-submit {
        width: 100%;
        padding: 14px;
        background: #28A745;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        margin-top: 10px;
    }

    .btn-retour {
        display: block;
        text-align: center;
        margin-top: 20px;
        color: #ffffff;
        text-decoration: none;
        font-size: 16px;
    }

    .admin-container {
        padding: 20px 100px;
    }
</style>

<div class="admin-container">
    <!-- Titre dynamique selon le contexte : ajout ou modification -->
    <h1><?= isset($seance) ? 'Modifier une séance' : 'Ajouter une séance' ?></h1>

    <div class="form-container">
        <form action="index.php?page=admin" method="post">

            <!-- En mode modification, on transmet l'id de la séance en champ caché -->
            <?php if (isset($seance) && $seance) : ?>
                <input type="hidden" name="seance_id" value="<?= $seance['seance_id'] ?>">
            <?php endif; ?>

            <div class="form-group">
                <label>Distance de course (m)</label>
                <!-- Pré-remplissage en mode modification, vide en mode ajout -->
                <input type="number" name="distance_course" 
                       value="<?= isset($seance) ? $seance['distance_course'] : '' ?>">
            </div>

            <div class="form-group">
                <label>Récupération (s)</label>
                <input type="number" name="recuperation"
                       value="<?= isset($seance) ? $seance['recuperation'] : '' ?>">
            </div>

            <div class="form-group">
                <label>Allure (% VMA)</label>
                <input type="number" name="allure"
                       value="<?= isset($seance) ? $seance['allure'] : '' ?>">
            </div>

            <div class="form-group">
                <label>Répétitions (cycle)</label>
                <input type="number" name="cycle"
                       value="<?= isset($seance) ? $seance['cycle'] : '' ?>">
            </div>

            <div class="form-group">
                <label>Distance d'entraînement (km)</label>
                <!-- L'option correspondant à la séance existante est pré-sélectionnée -->
                <select name="distance_entrainement">
                    <option value="5"  <?= (isset($seance) && $seance['distance_entrainement'] == 5)  ? 'selected' : '' ?>>5 km</option>
                    <option value="10" <?= (isset($seance) && $seance['distance_entrainement'] == 10) ? 'selected' : '' ?>>10 km</option>
                    <option value="21" <?= (isset($seance) && $seance['distance_entrainement'] == 21) ? 'selected' : '' ?>>Semi-marathon (21 km)</option>
                    <option value="42" <?= (isset($seance) && $seance['distance_entrainement'] == 42) ? 'selected' : '' ?>>Marathon (42 km)</option>
                </select>
            </div>

            <div class="form-group">
                <label>Priorité</label>
                <input type="number" name="priorite"
                       value="<?= isset($seance) ? $seance['priorite'] : '' ?>">
            </div>

            <!-- Bouton dynamique selon le contexte : modification ou ajout -->
            <?php if (isset($seance) && $seance) : ?>
                <button type="submit" name="action" value="Modifier" class="btn-submit">Enregistrer les modifications</button>
            <?php else : ?>
                <button type="submit" name="action" value="Ajouter" class="btn-submit">Ajouter la séance</button>
            <?php endif; ?>

        </form>
    </div>

    <a href="index.php?page=admin" class="btn-retour">← Retour à l'admin</a>
</div>

</body>
</html>