<?php

include_once "lib/maLibUtils.php";
include_once "lib/maLibSQL.pdo.php";
include_once "lib/maLibSecurisation.php";
include_once "app/models/User.php";

//var_dump(file_exists(__DIR__ . "/../../lib/maLibUtils.php"));

$action = valider("action");

if($action){
    ob_start();

    switch($action){
        //Connexion
        case 'Connexion' :
            $login = valider("pseudo");
            $passe = valider("passe");
                require_once __DIR__ . '/../../config/config.php';
                if(verifUser($login, $passe)){
                    if(valider("remember")){
                        setcookie("pseudo", $login, time() + 60*60*24*30);
                        setcookie("passe", $passe, time() + 60*60*24*30);
                        setcookie("remember", true, time() + 60*60*24*30);
                    }
                    header('Location: ../../index.php?page=profil');
                    exit();
                }
            break;
        
        case 'Inscription' :
            require_once __DIR__ . '/../../config/config.php';
            $pseudo = valider("pseudo");
            $mail = valider("mail");
			$passe = valider("passe");
            $vitesse_max = valider("vitesse_max");
            $frequence = valider("frequence");
            $distance = valider("distance");

            createUser($pseudo, $mail, $passe, $distance, $vitesse_max, $frequence);

            header('Location: ../../index.php?page=login');
            exit();
            break;
    }

    ob_end_flush();
}

if (isset($_GET['page']) && $_GET['page'] === 'accueil') {
    require_once __DIR__ . '/../views/auth/accueil.php';
} elseif (isset($_GET['page']) && $_GET['page'] === 'inscription') {
    require_once __DIR__ . '/../views/auth/inscription.php';
} else {
    require_once __DIR__ . '/../views/auth/login.php';
}

?>