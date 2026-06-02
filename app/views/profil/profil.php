<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <title>FractioRun</title>
    <link rel="stylesheet" href="public/css/profil.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <div class="form-box" id="register-form">
            <form action="index.php?page=profil" method="post">
                <h2>Profil</h2>

                <!-- Champs pré-remplis avec les valeurs de session -->
                <div class="input-group"><p>Pseudo</p><input type="text" name="pseudo" value="<?= $_SESSION['pseudo'] ?>" placeholder="pseudo"></div>
                <div class="input-group"><p>Adresse mail</p><input type="text" name="adresse_mail" value="<?= $_SESSION['adresse_mail'] ?>" placeholder="adresse mail"></div>

                <!-- Mot de passe laissé vide pour sécurité -->
                <div class="input-group"><p>Modifier mot de passe</p><input type="password" name="passe" placeholder="modifier mot de passe"></div>

                <div class="input-group">
                    <p>Vitesse max</p>
                    <div class="input-icon">
                        <input type="text" name="temps_5km" value="<?= $_SESSION['temps_5km'] ?>" placeholder="vitesse max sur 5km">
                        <i class="fa-solid fa-pencil"></i>
                    </div>
                </div>

                <div class="input-group">
                    <p>Fréquence</p>
                    <!-- Menu déroulant pré-sélectionné sur la fréquence actuelle de l'utilisateur -->
                    <select name="frequence" id="fréquence">
                        <?php for($i=1; $i<=7; $i++): ?>
                            <option value="<?= $i ?>" <?= $_SESSION['frequence'] == $i ? 'selected' : '' ?>><?= $i ?></option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="input-group">
                    <p>Distance</p>
                    <!-- Menu déroulant pré-sélectionné sur la distance cible actuelle -->
                    <select name="distance" id="distance">
                        <option value="5"  <?= $_SESSION['distance'] == 5  ? 'selected' : '' ?>>5km</option>
                        <option value="10" <?= $_SESSION['distance'] == 10 ? 'selected' : '' ?>>10km</option>
                        <option value="21" <?= $_SESSION['distance'] == 21 ? 'selected' : '' ?>>21km (semi marathon)</option>
                        <option value="42" <?= $_SESSION['distance'] == 42 ? 'selected' : '' ?>>42km (marathon)</option>
                    </select>
                </div>

                <button type="submit" name="action" value="Enregistrer">Enregistrer</button>
            </form>
        </div>
    </div>
</body>