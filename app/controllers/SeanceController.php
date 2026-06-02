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

// Récupération de l'identifiant de la séance depuis l'URL (?id=X)
$id = valider("id");

if ($id) {
    // Récupération des données de la séance et du profil utilisateur
    $seance = getSeanceById($id);
    $user   = getUserById($_SESSION['user_id']);

    // Calcul de la VMA estimée depuis le meilleur temps sur 5km (en secondes)
    // Hypothèse : le 5km est couru à 95% de VMA
    $vma = (5 / ($user['temps_5km'] / 3600)) / 0.95;

    // Calcul de l'allure cible en sec/km selon le pourcentage de VMA de la séance
    $allureCible = round(3600 / ($vma * ($seance['allure'] / 100)));

    // Formatage de l'allure en min'sec''
    $minutes = floor($allureCible / 60);
    $secondes = $allureCible % 60;
    $allureFormatee = $minutes . "'" . str_pad($secondes, 2, '0', STR_PAD_LEFT) . "''";
    // // str_pad() permet de completer une chaîne avec des caractères
    // ici : si $secondes = 5 alors ça affiche "05" au lieu de "5"
    // et STR_PAD_LEFT = ajoute le 0 à gauche

    require_once 'app/views/plan/detail_seance.php';
} else {
    // Aucun id fourni : redirection vers le plan hebdomadaire
    header('Location: index.php?page=plan');
    exit();
}
?>