/* CHEVALLIER MATHYS ETUDIANT EN 2TSSIO
 * DATABASE PROJET DE MON APP WEB
 * SEPTEMBRE 2026 */ 

DROP DATABASE IF EXISTS billetteriegf38;
CREATE DATABASE billetteriegf38;
USE billetteriegf38;

CREATE TABLE competition (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
);

CREATE TABLE supporter (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL
);

CREATE TABLE tarif (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    description TEXT
);

CREATE TABLE `match`(
    id INT AUTO_INCREMENT PRIMARY KEY,
    adversaire VARCHAR(100) NOT NULL,
    date_heure DATETIME NOT NULL,
    id_competition INT NOT NULL,
    FOREIGN KEY (id_competition) REFERENCES competition(id) ON DELETE CASCADE
);

CREATE TABLE tarifer (
    id_match INT NOT NULL,
    id_tarif INT NOT NULL,
    prix DECIMAL(10, 2) NOT NULL,
    PRIMARY KEY (id_match, id_tarif),
    FOREIGN KEY (id_match) REFERENCES `match`(id) ON DELETE CASCADE,
    FOREIGN KEY (id_tarif) REFERENCES tarif(id) ON DELETE CASCADE
);

CREATE TABLE billet (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reference VARCHAR(50) NOT NULL UNIQUE,
    tribune VARCHAR(100) NOT NULL,
    place VARCHAR(10) NOT NULL,
    id_match INT NOT NULL,
    FOREIGN KEY (id_match) REFERENCES `match`(id) ON DELETE CASCADE
);

CREATE TABLE reservation (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date_reservation DATETIME NOT NULL,
    date_paiement_prevue DATETIME NOT NULL,
    date_paiement_reelle DATETIME,
    statut VARCHAR(50) NOT NULL DEFAULT 'En attente',
    id_supporter INT NOT NULL,
    id_billet INT NOT NULL,
    FOREIGN KEY (id_supporter) REFERENCES supporter(id) ON DELETE CASCADE,
    FOREIGN KEY (id_billet) REFERENCES billet(id) ON DELETE CASCADE
);

-- Test

INSERT INTO competition (nom) VALUES 
('Ligue 2 BKT'),
('Coupe de France');

INSERT INTO supporter (nom, prenom, email, mot_de_passe) VALUES 
('Dupont', 'Jean', 'jean.dupont@email.fr', 'hash_mdp_123'),
('Martin', 'Sophie', 'sophie.martin@email.fr', 'hash_mdp_456'),
('Alvarez', 'Carlos', 'carlos.alvarez@email.fr', 'hash_mdp_789');

INSERT INTO tarif (nom, description) VALUES 
('Plein Tarif', 'Tarif standard pour les adultes'),
('Tarif Réduit', 'Moins de 18 ans, étudiants et demandeurs d''emploi'),
('Abonné', 'Tarif préférentiel pour les abonnés annuels');

INSERT INTO `match` (adversaire, date_heure, id_competition) VALUES 
('FC Annecy', '2026-10-03 20:00:00', 1),
('As Saint Etienne', '2026-10-17 19:00:00', 1),
('Olympique Lyonnais', '2026-11-05 21:00:00', 2); 

INSERT INTO tarifer (id_match, id_tarif, prix) VALUES 
(1, 1, 15.00), 
(1, 2, 10.00),
(1, 3, 5.00),  

(3, 1, 25.00),
(3, 2, 15.00),
(3, 3, 10.00);

INSERT INTO billet (reference, tribune, place, id_match) VALUES 
('BIL-ANN-N01', 'Tribune Nord', 'A12', 1),
('BIL-ANN-N02', 'Tribune Nord', 'A13', 1),
('BIL-ANN-S15', 'Tribune Sud', 'C45', 1),
('BIL-PFC-E10', 'Tribune Est', 'B22', 2),
('BIL-OL-O55', 'Tribune Ouest', 'D01', 3),
('BIL-OL-O56', 'Tribune Ouest', 'D02', 3);

INSERT INTO reservation (date_reservation, date_paiement_prevue, date_paiement_reelle, statut, id_supporter, id_billet) VALUES 
('2026-09-25 10:30:00', '2026-09-25 11:30:00', '2026-09-25 10:32:15', 'Payée', 1, 1),
('2026-10-01 14:20:00', '2026-10-01 15:20:00', NULL, 'En attente', 2, 3),
('2026-10-15 09:00:00', '2026-10-15 10:00:00', NULL, 'Annulée', 3, 5),
('2026-10-20 18:45:00', '2026-10-20 19:45:00', '2026-10-20 18:46:10', 'Payée', 1, 5);