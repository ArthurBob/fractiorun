<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <title>FractioRun</title>
    <link rel="stylesheet" href="public/css/login.css">
</head>

<body>
    <div class="container">
        <h1>FractioRun</h1>
        <div class="form-box" id="login-form">
            <form action="index.php?page=login" method="post">
                <h2>Se connecter</h2>
                <input type="text" name="pseudo" placeholder="pseudo">
                <input type="password" name="passe" placeholder="Mot de passe">
                <button type="submit" name="action" value="Connexion">Se connecter</button>
            </form>
        </div>

        <div class="form-box" id="register-form">
            <form action="index.php?page=login" method="post">
                <h2>Inscription</h2>
                <input type="text" name="pseudo" placeholder="pseudo">
                <input type="text" name="mail" placeholder="adresse mail">
                <input type="password" name="passe" placeholder="Mot de passe">
                <input type="text" name="vitesse_max" placeholder="vitesse max sur 5km">
                <div class="radio-group">
                    <div id="frequence">
                    <label for="frequence">Fréquence</label>
                    <select name="frequence" id="fréquence">
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                    </select>
                    </div>
                </div>
                <input type="text" name="distance" placeholder="distance">

                <button type="submit" name="action" value="Inscription">Inscription</button>
            </form>
        </div>
    </div>
</body>