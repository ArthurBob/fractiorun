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
    global $pdo;
    $SQL = "SELECT pseudo, user_id, adresse_mail, mdp, distance, temps_5km, frequence, role FROM user"
    return SQLGetChamp($SQL);
}