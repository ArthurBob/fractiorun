<?php
/**
 * FractioRun
 * Fichier : models/User.php
 * Rôle    : Requêtes SQL sur la table user
 * Auteur  : Arthur BOBEUF
 * Date    : Mai 2026
 */

require_once 'lib/maLibSQL.pdo.php';

// Retourne un utilisateur par son pseudo
// Retourne false si aucun utilisateur trouvé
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

// Retourne un utilisateur par son identifiant
// Retourne false si aucun utilisateur trouvé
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

// Insère un nouvel utilisateur en base de données
// Le mot de passe est hashé avec password_hash avant insertion
function createUser($pseudo, $mail, $mdp, $distance, $temps_5km, $frequence)
{
    $pseudo    = proteger($pseudo);
    $mail      = proteger($mail);
    $distance  = proteger($distance);
    $temps_5km = proteger($temps_5km);
    $frequence = proteger($frequence);
    $mdp_hash  = password_hash($mdp, PASSWORD_DEFAULT);

    $sql = "INSERT INTO user (pseudo, adresse_mail, mdp, distance, temps_5km, frequence, role)
            VALUES ('$pseudo', '$mail', '$mdp_hash', '$distance', '$temps_5km', '$frequence', 'user')";

    return SQLInsert($sql);
}

// Met à jour le profil complet d'un utilisateur
function updateUser($id, $pseudo, $adresse_mail, $mdp, $distance, $temps_5km, $frequence)
{
    $id = proteger($id);
    $pseudo = proteger($pseudo);
    $adresse_mail = proteger($adresse_mail);
    $distance = proteger($distance);
    $temps_5km = proteger($temps_5km);
    $frequence = proteger($frequence);

    // Si le mot de passe est renseigné on le met à jour, sinon on le laisse intact
    if (!empty($mdp)) {
        $mdp_hash = password_hash($mdp, PASSWORD_DEFAULT);
        $sql = "UPDATE user SET pseudo = '$pseudo', adresse_mail = '$adresse_mail', mdp = '$mdp_hash', distance = '$distance', temps_5km = '$temps_5km', frequence = '$frequence' WHERE user_id = '$id'";
    } else {
        $sql = "UPDATE user SET pseudo = '$pseudo', adresse_mail = '$adresse_mail', distance = '$distance', temps_5km = '$temps_5km', frequence = '$frequence' WHERE user_id = '$id'";
    }

    return SQLUpdate($sql);
}

// Vérifie si un pseudo est déjà utilisé en base de données
// Retourne true si le pseudo existe, false sinon
function pseudoExists($pseudo)
{
    $pseudo = proteger($pseudo);
    $sql    = "SELECT COUNT(*) FROM user WHERE pseudo = '$pseudo'";
    $count  = SQLGetChamp($sql);
    return $count > 0;
}

// Vérifie les identifiants de connexion en base de données
// Retourne l'identifiant utilisateur si correct, false sinon
function verifUserBdd($pseudo, $passe) {
    $user = getUserByPseudo($pseudo);
    if ($user && password_verify($passe, $user['mdp'])) {
        return $user['user_id'];
    }
    return false;
}

// Vérifie si un utilisateur possède le rôle admin
// Retourne true si admin, false sinon
function isAdmin($id) {
    $id   = proteger($id);
    $sql  = "SELECT role FROM user WHERE user_id = '$id'";
    $role = SQLGetChamp($sql);
    return $role === 'admin';
}

// Vérifie si une adresse mail est déjà utilisée en base de données
// Retourne true si le mail existe, false sinon
function mailExists($mail) {
    $mail  = proteger($mail);
    $sql   = "SELECT COUNT(*) FROM user WHERE adresse_mail = '$mail'";
    $count = SQLGetChamp($sql);
    return $count > 0;
}