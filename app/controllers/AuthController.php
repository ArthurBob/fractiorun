<?php

include_once "lib/maLibUtils.php";
include_once "lib/maLibSQL.pdo.php";
include_once "lib/maLibSecurisation.php";
include_once "app/models/User.php";

$action = valider("action");

if($action){
    ob_start();

    switch($action){
        case 'Connexion':
            $login = valider("pseudo");
            $passe = valider("passe");
            if(verifUser($login, $passe)){
                header('Location: index.php?page=profil');
                exit();
            } else {
                header('Location: index.php?page=login');
                exit();
            }
            break;
        
        case 'Inscription':
            $pseudo      = valider("pseudo");
            $mail        = valider("mail");
            $passe       = valider("passe");
            $vitesse_max = valider("vitesse_max");
            $frequence   = valider("frequence");
            $distance    = valider("distance");

            createUser($pseudo, $mail, $passe, $distance, $vitesse_max, $frequence);

            header('Location: index.php?page=login');
            exit();
            break;
    }

    ob_end_flush();
}
?>