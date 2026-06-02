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

// Traitement des actions POST (connexion, inscription, déconnexion)
if($action){
    ob_start(); // Mise en tampon pour éviter les erreurs de header

    switch($action){
        case 'Connexion':
            $login = valider("pseudo");
            $passe = $_POST['passe'];
            // Vérification des identifiants en BDD — retourne l'id si OK, false sinon
            $user_id = verifUserBdd($login, $passe);
            if($user_id){
                $user = getUserById($user_id);
                // Chargement des données utilisateur en session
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
                // Identifiants incorrects : redirection vers login
                header('Location: index.php?page=login&erreur=identifiants');
                exit();
            }
            break;
        
        case 'Inscription':
            $pseudo      = valider("pseudo");
            $mail        = valider("mail");
            $passe       = $_POST['passe'];
            $vitesse_max = valider("vitesse_max");
            $frequence   = valider("frequence");
            $distance    = valider("distance");

            // Vérification de l'unicité du pseudo
            if (pseudoExists($pseudo)) {
                header('Location: index.php?page=inscription&erreur=pseudo_existe');
                exit();
            }

            // Vérification de l'unicité de l'adresse mail
            if (mailExists($mail)) {
                header('Location: index.php?page=inscription&erreur=mail_existe');
                exit();
            }

            // Insertion en BDD : le mot de passe est hashé dans createUser()
            createUser($pseudo, $mail, $passe, $distance, $vitesse_max, $frequence);
            
            header('Location: index.php?page=login');
            exit();
            break;
        
        case 'Logout':
            // Destruction complète de la session
            session_destroy();
            header("Location: index.php?page=accueil");
            exit();
            break;
    }

    ob_end_flush();
}
?>