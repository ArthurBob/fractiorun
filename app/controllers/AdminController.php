<?php
/**
 * FractioRun
 * Fichier : controllers/AdminController.php
 * Rôle    : Gestion du back-office (ajout, modification, suppression de séances)
 * Auteur  : Arthur BOBEUF
 * Date    : 28 Mai 2026
 */

include_once "lib/maLibUtils.php";
include_once "lib/maLibSQL.pdo.php";
include_once "lib/maLibSecurisation.php";
include_once "app/models/Seance.php";

if ($_SESSION['role'] !== 'admin') {
    header('Location: index.php?page=plan');
    exit();
}

$action = valider("action");

if ($action) {
    switch($action) {
        case 'Supprimer':
    $seance_id = valider("seance_id");
    deleteSeance($seance_id);
    header('Location: index.php?page=admin');
    exit();
    break;

case 'Ajouter':
    $distance_course = valider("distance_course");
    $recuperation = valider("recuperation");
    $allure= valider("allure");
    $cycle= valider("cycle");
    $distance_entrainement = valider("distance_entrainement");
    $priorite = valider("priorite");
    $athlete_id= 1; //Valeur par défault
    createSeance($distance_course, $recuperation, $allure, $cycle, $distance_entrainement, $priorite, $athlete_id);
    header('Location: index.php?page=admin');
    exit();
    break;

case 'Modifier':
    $seance_id = valider("seance_id");
    $distance_course = valider("distance_course");
    $recuperation = valider("recuperation");
    $allure = valider("allure");
    $cycle = valider("cycle");
    $distance_entrainement = valider("distance_entrainement");
    $priorite = valider("priorite");
    $athlete_id= 1; //Valeur par défault
    updateSeance($seance_id, $distance_course, $recuperation, $allure, $cycle, $distance_entrainement, $priorite, $athlete_id);
    header('Location: index.php?page=admin');
    exit();
    break;
    }
}
// Si action=form → afficher le formulaire
$actionGet = valider("action");
if ($actionGet === 'form') {
    $id = valider("id");
    if ($id) {
        $seance = getSeanceById($id); // pré-remplir si modification
    }
    require_once 'app/views/admin/form_seance.php';
    exit();
}

$seances = getAllSeances();
require_once 'app/views/admin/admin.php';
?>