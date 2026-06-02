<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <title>FractioRun</title>
    <link rel="stylesheet" href="public/css/login.css">
</head>

<body>
    <div class="form-box" id="register-form">
        <form action="index.php?page=login" method="post">
            <h2>Inscription</h2>

            <!-- Affichage du message d'erreur selon le paramètre GET reçu -->
            <?php if (isset($_GET['erreur'])) : ?>
                <?php if ($_GET['erreur'] === 'pseudo_existe') : ?>
                    <p style="color:#CC0000; font-size:14px; margin-bottom:12px;">
                        Ce pseudo est déjà utilisé.
                    </p>
                <?php elseif ($_GET['erreur'] === 'mail_existe') : ?>
                    <p style="color:#CC0000; font-size:14px; margin-bottom:12px;">
                        Cette adresse mail est déjà utilisée.
                    </p>
                <?php endif; ?>
            <?php endif; ?>

            <div class="input-group"><p>Pseudo</p><input type="text" name="pseudo" placeholder="pseudo"></div>
            <div class="input-group"><p>Adresse mail</p><input type="text" name="mail" placeholder="adresse mail"></div>
            <div class="input-group"><p>Mot de passe</p><input type="password" name="passe" placeholder="mot de passe"></div>
            <div class="input-group"><p>Vitesse max</p><input type="text" name="vitesse_max" placeholder="vitesse max sur 5km"></div>
            <div class="input-group">
                <p>Fréquence</p>
                <select name="frequence" id="fréquence">
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                    <option value="6">6</option>
                    <option value="7">7</option>
                </select>
            </div>
            <div class="input-group">
                <p>Distance</p>
                <select name="distance" id="distance">
                    <option value="5">5km</option>
                    <option value="10">10km</option>
                    <option value="21">21km (semi marathon)</option>
                    <option value="42">42km (marathon)</option>
                </select>
            </div>
            <button type="submit" name="action" value="Inscription">S'inscrire</button>
        </form>

        <a href="index.php?page=accueil" class="btn-retour">← Retour à l'accueil</a>
    </div>
</body>