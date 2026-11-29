# FractioRun

<p align="center">
  <img src="public/assets/logo.png" alt="Logo FractioRun" width="200">
</p>

Application web PHP qui génère un plan d'entraînement hebdomadaire de fractionné pour les coureurs.

## À propos du projet

FractioRun propose à chaque coureur un plan d'entraînement en fractionné adapté à son objectif. À l'inscription, l'utilisateur indique la distance qu'il prépare (5 km, 10 km, semi-marathon ou marathon), son temps actuel sur 5 km et le nombre de séances qu'il veut faire par semaine. Un moteur de recommandation sélectionne alors les séances les plus adaptées pour construire son plan de la semaine.

Fonctionnalités :

- 👤 Inscription et connexion, avec mots de passe hachés
- 🏃 Profil coureur : distance visée, temps sur 5 km, séances par semaine (1 à 7)
- 📅 Plan hebdomadaire généré automatiquement selon l'objectif et la fréquence
- ⏱️ Détail de chaque séance : nombre de répétitions, distance, allure cible au km, temps de récupération
- 🏅 Chaque séance est inspirée d'un grand athlète de demi-fond ou de fond (Kipchoge, Bekele, Farah…)
- 🛠️ Back-office administrateur pour ajouter, modifier et supprimer des séances

## Développé avec

[![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)](https://developer.mozilla.org/fr/docs/Web/HTML)
[![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)](https://developer.mozilla.org/fr/docs/Web/CSS)
[![Docker](https://img.shields.io/badge/Docker-2496ED?style=for-the-badge&logo=docker&logoColor=white)](https://www.docker.com/)

## Démarrage

### Arborescence

L'application suit une architecture **MVC** avec un point d'entrée unique (`index.php?page=...`).

```
fractiorun/
├── 📁 app/
│   ├── 📁 controllers/    # Auth, User, Plan (recommandation), Seance, Admin
│   ├── 📁 models/         # User, Seance, Athlete, PlanHebdo
│   └── 📁 views/          # Pages : accueil, connexion, profil, plan, admin
├── 📁 config/             # Connexion à la base de données
├── 📁 lib/                # Bibliothèques utilitaires (PDO, sécurisation)
├── 📁 public/
│   ├── 📁 assets/         # Logo et photos des athlètes
│   └── 📁 css/            # Feuilles de style
├── 📁 sql/                # Schéma de la base de données
├── 📄 index.php           # Point d'entrée et routeur
├── 📄 Dockerfile          # Image PHP 8.3 + Apache
├── 📄 INSTALL.txt         # Guide d'installation détaillé
└── 📄 README.md           # Documentation du projet
```

### Prérequis

```
PHP 8.0+
MySQL 5.7+
Serveur Apache (XAMPP, WAMP ou Docker)
phpMyAdmin (conseillé)
```

### Installation

1. Cloner le dépôt dans le répertoire web du serveur (par exemple `htdocs/` avec XAMPP) :

```
git clone https://github.com/ArthurBob/fractiorun.git
```

2. Créer une base de données nommée `fractiorun`, puis importer le fichier `sql/schema.sql` (avec phpMyAdmin ou en ligne de commande) :

```
mysql -u root -p fractiorun < sql/schema.sql
```

3. Renseigner les identifiants MySQL dans `config/config.php` :

```php
$BDD_host = "localhost";
$BDD_user = "votre_utilisateur";
$BDD_password = "votre_mot_de_passe";
$BDD_base = "fractiorun";
```

4. Démarrer Apache et MySQL, puis ouvrir :

```
http://localhost/fractiorun/index.php
```

## Utilisation

1. Créer un compte depuis la page d'inscription en indiquant sa distance cible, son temps sur 5 km et sa fréquence d'entraînement.
2. Ouvrir **Plan** pour afficher les séances recommandées pour la semaine.
3. Cliquer sur une séance pour voir son détail : répétitions, allure, récupération et athlète associé.
4. Modifier ses objectifs à tout moment depuis la page **Profil**.

Pour accéder au back-office, passer un compte en administrateur dans la base de données :

```sql
UPDATE user SET role = 'admin' WHERE pseudo = 'votre_pseudo';
```

## Auteurs

Arthur Bobeuf
[GitHub](https://github.com/ArthurBob)

Elisabeth Laloux
