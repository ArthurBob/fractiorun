<?php
/**
 * FractioRun
 * Fichier : controllers/AuthController.php
 * Rôle    : Gestion des vues login logout accueil
 * Auteur  : Arthur BOBEUF & Elisabeth LALOUX
 * Date    : 27 Mai 2026
 */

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
                header('Location: index.php?page=plan');
                exit();
            } else {
                header('Location: index.php?page=login');
                exit();
            }
            break;
        
        case 'Inscription':
            $pseudo = valider("pseudo");
            $mail= valider("mail");
            $passe = $_POST['passe'];
            $vitesse_max = valider("vitesse_max");
            $frequence = valider("frequence");
            $distance = valider("distance");

            if (pseudoExists($pseudo)) {
                header('Location: index.php?page=inscription&erreur=pseudo_existe');
                exit();
            }

            if (mailExists($mail)) {
                header('Location: index.php?page=inscription&erreur=mail_existe');
                exit();
            }

            createUser($pseudo, $mail, $passe, $distance, $vitesse_max, $frequence);
            header('Location: index.php?page=login');
            exit();
            break;
    }

    ob_end_flush();
}
?>