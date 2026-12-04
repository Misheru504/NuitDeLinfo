-- Script SQL création de la base de données bdd_door et de ses tables --

CREATE DATABASE IF NOT EXISTS bdd_door
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE bdd_door;

-----------------------------------------------
--------------- Table Personne ----------------
-----------------------------------------------
CREATE TABLE Personne (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    date_naissance DATE NOT NULL
); ENGINE = InnoDB;


-----------------------------------------------
--------------- Table Porte -------------------
-----------------------------------------------
CREATE TABLE Porte (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    latitude FLOAT NOT NULL,
    longitude FLOAT NOT NULL,
    sensTirage VARCHAR(10) NOT NULL CHECK (sensTirage IN ('tirer', 'pousser')) 
); ENGINE = InnoDB;


-----------------------------------------------
--------------- Table Tirage ------------------
-----------------------------------------------
CREATE TABLE Tirage (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    id_porte INT NOT NULL,
    date_tirage DATE NOT NULL,
    forceTirage FLOAT NOT NULL,
    id_personne INT NOT NULL,
    sensTirage VARCHAR(10) NOT NULL CHECK (sensTirage IN ('tirer', 'pousser')),
    FOREIGN KEY (id_personne) REFERENCES Personne(id),
    FOREIGN KEY (id_porte) REFERENCES Porte(id)
); ENGINE = InnoDB;

