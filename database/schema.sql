CREATE DATABASE IF NOT EXISTS imdb_co CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE imdb_co;

CREATE TABLE IF NOT EXISTS categories (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS realisateurs (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    prenom VARCHAR(50) NOT NULL,
    nom  VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS acteurs (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    prenom VARCHAR(50) NOT NULL,
    nom  VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS films (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    titre       VARCHAR(150)  NOT NULL,
    description TEXT,
    prix       DECIMAL(5, 2) NOT NULL,
    image       VARCHAR(255),
    annee        INT,
    duree    INT,
    categorie_id INT,
    realisateur_id INT,
    cree_le  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categorie_id) REFERENCES categories(id),
    FOREIGN KEY (realisateur_id) REFERENCES realisateurs(id)
);

CREATE TABLE IF NOT EXISTS film_acteur (
    film_id INT NOT NULL,
    acteur_id INT NOT NULL,
    PRIMARY KEY (film_id, acteur_id),
    FOREIGN KEY (film_id) REFERENCES films(id) ON DELETE CASCADE,
    FOREIGN KEY (acteur_id) REFERENCES acteurs(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS utilisateurs (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nom_utilisateur   VARCHAR(50)  NOT NULL UNIQUE,
    email      VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe   VARCHAR(255) NOT NULL,
    cree_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS panier (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id  INT NOT NULL,
    film_id INT NOT NULL,
    ajoute_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_panier_item (utilisateur_id, film_id),
    FOREIGN KEY (utilisateur_id)  REFERENCES utilisateurs(id)  ON DELETE CASCADE,
    FOREIGN KEY (film_id) REFERENCES films(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS achats (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id      INT NOT NULL,
    film_id     INT NOT NULL,
    prix DECIMAL(5,2) NOT NULL,
    achete_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id)  REFERENCES utilisateurs(id)  ON DELETE CASCADE,
    FOREIGN KEY (film_id) REFERENCES films(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    statut VARCHAR(50) DEFAULT 'en_attente',
    cree_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS commande_films (
    id INT AUTO_INCREMENT PRIMARY KEY,
    commande_id INT NOT NULL,
    film_id INT NOT NULL,
    prix DECIMAL(5,2) NOT NULL,
    FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE,
    FOREIGN KEY (film_id) REFERENCES films(id) ON DELETE CASCADE
);