CREATE DATABASE lessgo_community
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE lessgo_community;

-- ==========================
-- TABLE DES INSCRIPTIONS
-- ==========================

CREATE TABLE inscriptions (

id INT AUTO_INCREMENT PRIMARY KEY,

nom VARCHAR(100) NOT NULL,

prenom VARCHAR(100) NOT NULL,

sexe ENUM('Masculin','Féminin') NOT NULL,

date_naissance DATE NOT NULL,

telephone VARCHAR(30) NOT NULL,

email VARCHAR(150) NOT NULL,

adresse TEXT,

niveau VARCHAR(100),

formation VARCHAR(150),

date_debut DATE,

message TEXT,

date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);

-- ==========================
-- TABLE CONTACT
-- ==========================

CREATE TABLE contacts (

id INT AUTO_INCREMENT PRIMARY KEY,

nom VARCHAR(100),

prenom VARCHAR(100),

email VARCHAR(150),

telephone VARCHAR(30),

sujet VARCHAR(200),

message TEXT,

date_message TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);

-- ==========================
-- ADMINISTRATEUR
-- ==========================

CREATE TABLE admin (

id INT AUTO_INCREMENT PRIMARY KEY,

nom VARCHAR(100),

email VARCHAR(150),

mot_de_passe VARCHAR(255)

);

INSERT INTO admin(nom,email,mot_de_passe)

VALUES(

'Administrateur',

'admin@lessgo-community.com',

'$2y$10$Q7M9p7jG4QvCj6sG2v8YwO6Lk3sRzJjQxX5Hn2iM4aB8dF1gH2L9K'

);