<?php
require_once 'maLibSQL.pdo.php';

function getAllAthletes(){
    $SQL="SELECT *
    FROM athlete";
    return parcourRs(SQLSelect($SQL));
}

function getAthleteById($athlete_id){
    $SQL="SELECT nom, prenom, photo_url 
    FROM athlete
    WHERE athlete_id=$athlete_id";
    return SQLGetChamp($SQL);
}

?>