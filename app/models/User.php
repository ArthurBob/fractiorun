<?php
/**
 * FractioRun
 * Fichier : models/User.php
 * Rôle    : Requêtes SQL sur la table user
 * Auteur  : Arthur BOBEUF
 * Date    : Mai 2026
 */

require_once 'lib/maLibSQL.pdo.php';

function getUserByPseudo($pseudo)
{
    $pseudo = proteger($pseudo);
    $SQL = "SELECT * FROM user WHERE pseudo = '$pseudo'";
    $res = SQLSelect($SQL);
    if ($res) {
        $tab = parcoursRs($res);
        return $tab[0];
    }
    
    return false;
}

function getUserById($id)
{
    $id = proteger($id);
    $SQL = "SELECT * FROM user WHERE user_id = '$id'";
    $res = SQLSelect($SQL);
    if ($res) {
    
        $tab = parcoursRs($res);
        return $tab[0];
    }
    
    return false;
}

function createUser($pseudo, $mail, $mdp, $distance, $temps_5km, $frequence)
{
    $pseudo = proteger($pseudo);
    $mail = proteger($mail);
    $distance = proteger($distance);
    $temps_5km = proteger($temps_5km);
    $frequence = proteger($frequence);
    $mdp_hash  = password_hash($mdp, PASSWORD_DEFAULT);

    $sql = "INSERT INTO user (pseudo, adresse_mail, mdp, distance, temps_5km, frequence, role)
            VALUES ('$pseudo', '$mail', '$mdp_hash', '$distance', '$temps_5km', '$frequence', 'user')";

    return SQLInsert($sql);
}


function updateUser($id, $pseudo, $adresse_mail, $mdp, $distance, $temps_5km, $frequence)
{
    $id = proteger($id);
    $pseudo = proteger($pseudo);
    $adresse_mail = proteger($adresse_mail);
    $distance = proteger($distance);
    $temps_5km = proteger($temps_5km);
    $frequence = proteger($frequence);

    if(empty($mdp)){
        $sql = "UPDATE user SET pseudo = '$pseudo', adresse_mail='$adresse_mail', distance = '$distance', temps_5km = '$temps_5km', frequence = '$frequence' WHERE user_id = '$id'";
    } else {
        $mdp_hash = password_hash($mdp, PASSWORD_DEFAULT);
        $sql = "UPDATE user SET pseudo = '$pseudo', adresse_mail='$adresse_mail', mdp='$mdp_hash', distance = '$distance', temps_5km = '$temps_5km', frequence = '$frequence' WHERE user_id = '$id'";
    }

    return SQLUpdate($sql);
}

function pseudoExists($pseudo)
{
    $pseudo = proteger($pseudo);
    
    $sql = "SELECT COUNT(*) FROM user WHERE pseudo = '$pseudo'";
    
    $count = SQLGetChamp($sql);
    
    return $count > 0; // TRUE si pseudo déjà pris, FALSE sinon
}


// Vérifie login/passe en BDD, retourne l'id si OK, false sinon
function verifUserBdd($pseudo, $passe) {
    $user = getUserByPseudo($pseudo);
    
    if ($user && password_verify($passe, $user['mdp'])) {
        return $user['user_id']; // retourne l'id, pas juste true
    }
    return false;
}

// Vérifie si l'utilisateur est admin retourne true ou false
function isAdmin($id) {
    $id = proteger($id);
    $sql = "SELECT role FROM user WHERE user_id = '$id'";
    $role = SQLGetChamp($sql);
    return $role === 'admin';
}

function mailExists($mail) {
    $mail = proteger($mail);
    $sql = "SELECT COUNT(*) FROM user WHERE adresse_mail = '$mail'";
    $count = SQLGetChamp($sql);
    return $count > 0;
}