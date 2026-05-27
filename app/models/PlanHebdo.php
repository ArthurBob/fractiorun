<?php
/**
 * FractioRun
 * Fichier : models/PlanHebdo.php
 * Rôle    : Requêtes SQL sur la table plan_hebdo
 * Auteur  : Arthur BOBEUF
 * Date    : Mai 2026
 */

function getPlanByUser($user_id) 
{
    $user_id = proteger($user_id);

    $sql = "SELECT * FROM plan_hebdo WHERE user_id = '$user_id'";
    $res = SQLSelect($sql);
    if ($res) {
        return parcoursRs($res); // retourne un tableau de toutes les séances du plan
    }
    return false; 
}

function insertPlan($user_id, $seance_id)
{
    $user_id = proteger($user_id);
    $seance_id = proteger($seance_id);

     $sql = "INSERT INTO plan_hebdo (seance_id, user_id) VALUES ('$seance_id', '$user_id')";

    return SQLInsert($sql);
}

function clearPlanByUser($user_id)
{
    $user_id = proteger($user_id);

    $sql = "DELETE FROM plan_hebdo WHERE user_id = '$user_id'";
    return SQLUpdate($sql);
}
?>