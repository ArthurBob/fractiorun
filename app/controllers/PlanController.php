<?php
/**
 * FractioRun
 * Fichier : controllers/PlanController.php
 * Rôle    : Gestion du plan hebdomadaire et moteur de recommandation
 * Auteur  : Arthur BOBEUF
 * Date    : Mai 2026
 */


include_once "lib/maLibUtils.php";
include_once "lib/maLibSQL.pdo.php";
include_once "lib/maLibSecurisation.php";
include_once "app/models/Seance.php";
include_once "app/models/User.php";

//var_dump($_SESSION['distance']);
//die();

$Connecte = $_SESSION['user_id'];
$seance_reco = getSeancesRecommandees($_SESSION['distance'], $_SESSION['frequence']);
require_once 'app/views/plan/plan_hebdo.php';
?>