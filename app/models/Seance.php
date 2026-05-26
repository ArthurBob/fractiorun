<?php

/**
 * FractioRun
 * Fichier : models/Seance.php
 * Rôle    : Requêtes SQL sur la table user
 * Auteur  : Elisabeth LALOUX
 * Date    : Mai 2026
 */

require_once __DIR__ . '/../../lib/maLibSQL.pdo.php';
require_once __DIR__ . '/../../MaLibUtils.php';

function getAllSeances(){
    $SQL="SELECT *
    FROM seance";
    return parcoursRs(SQLSelect($SQL));
}

function getSeanceById($seance_id){
    $SQL="SELECT distance_course, recuperation, allure, cycle, distance_entrainement, priorite, athlete_id	
    FROM seance
    WHERE seance_id='$seance_id'";
    return SQLSelect($SQL);
}

function createSeance($distance_course, $recuperation, $allure, $cycle, $distance_entrainement, $priorite, $athlete_id){
    $SQL="INSERT INTO seance(distance_course, recuperation, allure, cycle, distance_entrainement, priorite, athlete_id)
    VALUES ('$distance_course', '$recuperation', '$allure', '$cycle', '$distance_entrainement', '$priorite', '$athlete_id')";
    return SQLInsert($SQL);
}

function updateSeance($distance_course, $recuperation, $allure, $cycle, $distance_entrainement, $priorite, $athlete_id){
    $distance_course = proteger($distance_course);
    $recuperation = proteger($recuperation);
    $allure = proteger($allure);
    $cycle = proteger($cycle);
    $distance_entrainement = proteger($distance_entrainement);
    $priorite = proteger($priorite);
    $athlete_id = proteger($athlete_id);

    $SQL="UPDATE seance SET distance_course = '$distance_course', recuperation = '$recuperation', allure='$allure', cycle='$cycle', distance_entrainement='$distance_entrainement', priorite='$priorite', athlete_id='$athlete_id'";
    return SQLUpdate($SQL);
}

function deleteSeance($seance_id){
    $SQL="DELETE FROM seance WHERE seance_id='$seance_id'";
    return SQLDelete($SQL);
}

?>