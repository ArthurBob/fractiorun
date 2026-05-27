<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <title>FractioRun</title>
    <link rel="stylesheet" href="public/css/login.css">
</head>

<body>
<div class="form-box" id="register-form">
            <form action="index.php" method="post">
                <h2>Profil</h2>
                <p>Pseudo</p><input type="text" name="pseudo" placeholder="pseudo">
                <p>Adresse mail</p><input type="text" name="mail" placeholder="adresse mail">
                <p>Modifier mot de passe</p><input type="password" name="passe" placeholder="Modifier mot de passe">
                <p>Vitesse max</p><input type="text" name="vitesse_max" placeholder="vitesse max sur 5km">
                <div class="radio-group">
                    <div id="frequence">
                    <label for="frequence">Fréquence</label>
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
                </div>
                <button type="submit" name="action" value="Engregistrer">Enregistrer</button>
            </form>
        </div>
    </div>
</body>