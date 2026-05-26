<?php

/**
 * FractioRun
 * Fichier : models/Athlete.php
 * Rôle    : Requêtes SQL sur la table user
 * Auteur  : Elisabeth LALOUX
 * Date    : Mai 2026
 */

require_once __DIR__ . '/../../lib/maLibSQL.pdo.php';

function getAllAthletes(){
    $SQL="SELECT *
    FROM athlete";
    return parcourRs(SQLSelect($SQL));
}

function getAthleteById($athlete_id){
    $athlete_id = proteger($athlete_id);
    $SQL="SELECT nom, prenom, photo_url 
    FROM athlete
    WHERE athlete_id=$athlete_id";
    return SQLGetChamp($SQL);
}

?>