<?php
/**
 * FractioRun
 * Fichier : controllers/SeanceController.php
 * Rôle    : Gestion du détail d'une séance et calcul d'allure
 * Auteur  : Arthur BOBEUF
 * Date    : 27 Mai 2026
 */

include_once "lib/maLibUtils.php";
include_once "lib/maLibSQL.pdo.php";
include_once "lib/maLibSecurisation.php";
include_once "app/models/Seance.php";
include_once "app/models/User.php";

$id = valider("id");

if ($id) {
    $seance     = getSeanceById($id);
    $user       = getUserById($_SESSION['idUser']);
    $vma        = (5 / ($user['temps_5km'] / 3600)) / 0.95;
    $allureCible = round(3600 / ($vma * ($seance['allure'] / 100)));
    require_once 'app/views/plan/detail_seance.php';
} else {
    header('Location: index.php?page=plan');
    exit();
}
?>