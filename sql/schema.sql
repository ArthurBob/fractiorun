SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Base de données : `fractiorun`
--

-- --------------------------------------------------------

-- Structure de la table `athlete`

CREATE TABLE athlete (
    athlete_id  INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(255) NOT NULL,
    prenom VARCHAR(255),
    photo_url VARCHAR(255)
);

-- Structure de la table `user`

CREATE TABLE user (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    pseudo VARCHAR(50) NOT NULL,
    adresse_mail VARCHAR(75) NOT NULL UNIQUE,
    mdp VARCHAR(400) NOT NULL,
    distance INT NOT NULL,
    temps_5km INT NOT NULL,
    frequence INT NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user'
);

-- Structure de la table `seance`

CREATE TABLE seance (
    seance_id INT PRIMARY KEY AUTO_INCREMENT,
    distance_course INT NOT NULL,
    recuperation INT NOT NULL,
    allure INT NOT NULL,
    cycle INT NOT NULL,
    distance_entrainement INT NOT NULL,
    priorite INT NOT NULL,
    athlete_id INT,
    FOREIGN KEY (athlete_id) REFERENCES athlete(athlete_id)
);


-- Structure de la table `plan_hebdo`

CREATE TABLE plan_hebdo (
    hebdo_id INT PRIMARY KEY AUTO_INCREMENT,
    seance_id INT NOT NULL,
    user_id INT NOT NULL,
    FOREIGN KEY (seance_id) REFERENCES seance(seance_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES user(user_id)
);