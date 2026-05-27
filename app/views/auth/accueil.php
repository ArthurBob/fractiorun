<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>FractioRun</title>
    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background-color: #8B0000;
            margin: 0;
            font-family: system-ui, sans-serif;
        }

        h1 {
            font-size: 36px;
            color: #ffffff;
            margin-bottom: 40px;
            text-align: center;
        }

        .card {
            background: #ffffff;
            border-radius: 20px;
            padding: 52px;
            width: 440px;
            text-align: center;
        }

        .card-heading {
            font-size: 22px;
            font-weight: bold;
            color: #8B0000;
            margin-bottom: 36px;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 16px 0;
            border-radius: 50px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            border: none;
            margin-bottom: 16px;
        }

        .btn-primary {
            background: #8B0000;
            color: #ffffff;
        }

        .btn-secondary {
            background: transparent;
            color: #8B0000;
            border: 2.5px solid #8B0000;
        }

        a {
            text-decoration: none;
        }
    </style>
</head>
<body>

    <h1>FractioRun</h1>

    <div class="card">
        <p class="card-heading">Bienvenue sur<br>FractioRun !</p>

        <a href="index.php?page=login">
            <button class="btn btn-primary">Se connecter</button>
        </a>
        <a href="index.php?page=inscription">
            <button class="btn btn-secondary">Créer un compte</button>
        </a>
    </div>

</body>
</html>