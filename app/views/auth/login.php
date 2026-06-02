<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
    <title>FractioRun</title>
    <link rel="stylesheet" href="public/css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <h1>FractioRun</h1>
        <div class="form-box" id="login-form">
            <form action="index.php?page=login" method="post">
                <h2>Se connecter</h2>
                <input type="text" name="pseudo" placeholder="pseudo">
                <input type="password" name="passe" placeholder="Mot de passe">

                <?php if (isset($_GET['erreur']) && $_GET['erreur'] === 'identifiants') : ?>
                    <p style="color:#CC0000; font-size:14px; margin-top:8px;">
                        Pseudo ou mot de passe incorrect.
                    </p>
                <?php endif; ?>

                <button type="submit" name="action" value="Connexion">Se connecter <i class="fa-solid fa-right-to-bracket"></i></button>
            </form>
            <a href="index.php?page=accueil" class="btn-retour">← Retour à l'accueil</a>
        </div>
    </div>
</body>