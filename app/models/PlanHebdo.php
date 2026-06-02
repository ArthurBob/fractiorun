<?php
/**
 * FractioRun
 * Fichier : models/PlanHebdo.php
 * Rôle    : Requêtes SQL sur la table plan_hebdo
 * Auteur  : Arthur BOBEUF
 * Date    : Mai 2026
 */

// Retourne toutes les entrées du plan hebdomadaire d'un utilisateur
function getPlanByUser($user_id) 
{
    $user_id = proteger($user_id);

    $sql = "SELECT * FROM plan_hebdo WHERE user_id = '$user_id'";
    $res = SQLSelect($sql);
    if ($res) {
        return parcoursRs($res); // Retourne un tableau de toutes les séances du plan
    }
    return false; 
}

// Insère une séance dans le plan hebdomadaire d'un utilisateur
function insertPlan($user_id, $seance_id)
{
    $user_id   = proteger($user_id);
    $seance_id = proteger($seance_id);

    $sql = "INSERT INTO plan_hebdo (seance_id, user_id) VALUES ('$seance_id', '$user_id')";
    return SQLInsert($sql);
}

// Supprime toutes les entrées du plan hebdomadaire d'un utilisateur
function clearPlanByUser($user_id)
{
    $user_id = proteger($user_id);

    $sql = "DELETE FROM plan_hebdo WHERE user_id = '$user_id'";
    return SQLUpdate($sql);
}
?>