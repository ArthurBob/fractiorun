<?php
/**
 * FractioRun
 * Fichier : controllers/SeanceController.php
 * Rôle    : Gestion du détail d'une séance et calcul d'allure
 * Auteur  : Arthur BOBEUF
 * Date    : Mai 2026
 */

include_once "lib/maLibUtils.php";
include_once "lib/maLibSQL.pdo.php";
include_once "lib/maLibSecurisation.php";
include_once "app/models/Seance.php";

$seances = getAllSeances();
require_once 'app/views/seance/plan_hebdo.php';

?>