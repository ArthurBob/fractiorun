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

$Connecte = $_SESSION['idUser'];
$User = getUserById($Connecte);
$seance_reco = getSeancesRecommandees($User['distance'], $User['frequence']);
require_once 'app/views/plan/plan_hebdo.php';
?>