<?php
/**
 * FractioRun
 * Fichier : controllers/UserController.php
 * Rôle    : Gestion du profil utilisateur
 * Auteur  : Arthur BOBEUF
 * Date    : Mai 2026
 */

include_once "lib/maLibUtils.php";
include_once "lib/maLibSQL.pdo.php";
include_once "lib/maLibSecurisation.php";
include_once "app/models/User.php";

$action = valider("action");

// Traitement des actions POST (modification du profil)
if($action){
    ob_start(); // Mise en tampon pour éviter les erreurs de header

    switch($action){        
        case 'Enregistrer':
            // Récupération de l'identifiant utilisateur depuis la session
            $id           = $_SESSION['user_id'];
            $pseudo       = valider("pseudo");
            $adresse_mail = valider("adresse_mail");
            $mdp          = $_POST['passe']; // Mot de passe non validé : hashé dans updateUser()
            $distance     = valider("distance");
            $temps_5km    = valider("temps_5km");
            $frequence    = valider("frequence");
            
            // Mise à jour des données en BDD
            updateUser($id, $pseudo, $adresse_mail, $mdp, $distance, $temps_5km, $frequence);

            // Synchronisation des variables de session avec les nouvelles valeurs
            // Evite une reconnexion pour que le moteur de recommandation utilise les données à jour
            $_SESSION['pseudo']       = $pseudo;
            $_SESSION['adresse_mail'] = $adresse_mail;
            $_SESSION['temps_5km']    = $temps_5km;
            $_SESSION['frequence']    = $frequence;
            $_SESSION['distance']     = $distance;

            header('Location: index.php?page=profil');
            exit();
            break;
    }

    ob_end_flush();
}
?>