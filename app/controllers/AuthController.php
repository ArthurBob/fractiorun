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
            $passe = $_POST['passe'];
            $user_id = verifUserBdd($login, $passe);  // retourne l'id ou false
            if($user_id){
                $user = getUserById($user_id);
                $_SESSION['user_id']      = $user_id;
                $_SESSION['pseudo']       = $user['pseudo'];
                $_SESSION['adresse_mail'] = $user['adresse_mail'];
                $_SESSION['temps_5km']    = $user['temps_5km'];
                $_SESSION['frequence']    = $user['frequence'];
                $_SESSION['distance']     = $user['distance'];
                $_SESSION['role']         = $user['role'];
                $_SESSION['connecte']     = true;
                header('Location: index.php?page=profil');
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
            if (pseudoExists($pseudo)) {
                header('Location: index.php?page=inscription&erreur=pseudo_existe');
                exit();
            }
            header('Location: index.php?page=login');
            exit();
            break;
        
        case 'Logout':
            session_destroy();
            header("Location: index.php?page=accueil");
            exit();
            break;
    }

    ob_end_flush();
}
?>