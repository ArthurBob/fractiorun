<?php

/**
 * FractioRun
 * Fichier : models/Athlete.php
 * Rôle    : Requêtes SQL sur la table athlete
 * Auteur  : Elisabeth LALOUX
 * Date    : Mai 2026
 */

require_once __DIR__ . '/../../lib/maLibSQL.pdo.php';

// Retourne tous les athlètes de la base de données
function getAllAthletes(){
    $SQL = "SELECT *
            FROM athlete";
    return parcourRs(SQLSelect($SQL));
}

// Retourne le nom, prénom et photo d'un athlète par son identifiant
function getAthleteById($athlete_id){
    $athlete_id = proteger($athlete_id);
    $SQL = "SELECT nom, prenom, photo_url 
            FROM athlete
            WHERE athlete_id = $athlete_id";
    return SQLGetChamp($SQL);
}

?>