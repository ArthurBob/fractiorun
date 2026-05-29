<?php
/**
 * FractioRun
 * Fichier : index.php
 * Rôle    : Point d'entrée
 * Auteur  : Arthur BOBEUF & Elisabeth LALOUX
 * Date    : 26 Mai 2026
 */

//ini_set('display_errors', 1);
//error_reporting(E_ALL);
ob_start();
session_start();
require_once 'config/config.php';

$page = isset($_GET['page'])? $_GET['page'] : 'accueil';

$page_courante = $page;

$pages_sans_header = ['login', 'accueil', 'inscription'];
if(!in_array($page, $pages_sans_header)){
    include("app/views/layouts/header.php");
}

switch ($page) {
    case 'accueil':
        require_once 'app/views/auth/accueil.php';
        break;
    case 'login':
        if(isset($_POST['action'])) {
            require_once 'app/controllers/AuthController.php';
        } else {
            require_once 'app/views/auth/login.php';
        }
        break;
    case 'inscription':
        require_once 'app/views/auth/inscription.php';
        break;
    case 'profil':
                if(isset($_POST['action'])) {
            require_once 'app/controllers/UserController.php';
        } else {
            require_once 'app/views/profil/profil.php';
        }
        break;
    case 'plan':
        require_once 'app/controllers/PlanController.php';
        break;
    case 'seance':
        require_once 'app/controllers/SeanceController.php';
        break;
    case 'admin':
        require_once 'app/controllers/AdminController.php';
        break;
    case 'logout':
        require_once 'app/controllers/AuthController.php';
        break;
    default:
        require_once 'app/views/auth/accueil.php';
        break;
}
?>