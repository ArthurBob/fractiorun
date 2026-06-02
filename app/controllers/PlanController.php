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

// Récupération de l'identifiant utilisateur depuis la session
$Connecte = $_SESSION['user_id'];

// Appel du moteur de recommandation : filtre les séances selon la distance cible
// et limite les résultats à la fréquence hebdomadaire de l'utilisateur
$seance_reco = getSeancesRecommandees($_SESSION['distance'], $_SESSION['frequence']);

require_once 'app/views/plan/plan_hebdo.php';
?>