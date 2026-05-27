<?php

/**
 * FractioRun
 * Fichier : models/Seance.php
 * Rôle    : Requêtes SQL sur la table user
 * Auteur  : Elisabeth LALOUX
 * Date    : Mai 2026
 */

require_once __DIR__ . '/../../lib/maLibSQL.pdo.php';
require_once __DIR__ . '/../../lib/maLibUtils.php';

function getAllSeances(){
    $SQL="SELECT *
    FROM seance";
    $res = SQLSelect($SQL);
    if ($res) {
        return parcoursRs($res);
    }
    return false;
}

function getSeanceById($seance_id) {
    $seance_id = proteger($seance_id);
    $sql = "SELECT s.*, a.nom, a.prenom, a.photo_url 
            FROM seance s
            LEFT JOIN athlete a ON s.athlete_id = a.athlete_id
            WHERE s.seance_id = '$seance_id'";
    $res = SQLSelect($sql);
    if ($res) {
        return parcoursRs($res)[0];
    }
    return false;
}

function createSeance($distance_course, $recuperation, $allure, $cycle, $distance_entrainement, $priorite, $athlete_id){
    $SQL="INSERT INTO seance(distance_course, recuperation, allure, cycle, distance_entrainement, priorite, athlete_id)
    VALUES ('$distance_course', '$recuperation', '$allure', '$cycle', '$distance_entrainement', '$priorite', '$athlete_id')";
    return SQLInsert($SQL);
}

function updateSeance($seance_id, $distance_course, $recuperation, $allure, $cycle, $distance_entrainement, $priorite, $athlete_id){
    $seance_id = proteger($seance_id);
    $distance_course = proteger($distance_course);
    $recuperation = proteger($recuperation);
    $allure = proteger($allure);
    $cycle = proteger($cycle);
    $distance_entrainement = proteger($distance_entrainement);
    $priorite = proteger($priorite);
    $athlete_id = proteger($athlete_id);

    $SQL="UPDATE seance SET distance_course = '$distance_course', recuperation = '$recuperation', allure='$allure', cycle='$cycle', distance_entrainement='$distance_entrainement', priorite='$priorite', athlete_id='$athlete_id' WHERE seance_id = '$seance_id'";
    return SQLUpdate($SQL);
}

function deleteSeance($seance_id){
    $SQL="DELETE FROM seance WHERE seance_id='$seance_id'";
    return SQLUpdate($SQL);
}


function getSeancesRecommandees($distance, $frequence)
{
    $SQL="SELECT * FROM seance WHERE distance_entrainement = '$distance' ORDER BY priorite ASC, RAND() LIMIT $frequence";
    $res = SQLSelect($SQL);
    if ($res) {
        return parcoursRs($res);
    }
    return false;
}
?>