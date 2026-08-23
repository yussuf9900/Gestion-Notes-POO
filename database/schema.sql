DROP TABLE IF EXISTS evaluations CASCADE;
DROP TABLE IF EXISTS matiere_classes CASCADE;
DROP TABLE IF EXISTS matieres CASCADE;
DROP TABLE IF EXISTS periodes CASCADE;
DROP TABLE IF EXISTS documents CASCADE;
DROP TABLE IF EXISTS transferts CASCADE;
DROP TABLE IF EXISTS inscriptions CASCADE;
DROP TABLE IF EXISTS eleves CASCADE;
DROP TABLE IF EXISTS responsables CASCADE;
DROP TABLE IF EXISTS classes CASCADE;
DROP TABLE IF EXISTS etablissements CASCADE;
DROP TABLE IF EXISTS anneescolaires CASCADE;
DROP TABLE IF EXISTS utilisateurs CASCADE;
DROP TABLE IF EXISTS roles CASCADE;

CREATE TABLE roles (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE utilisateurs (
    id SERIAL PRIMARY KEY,
    nomcomplet VARCHAR(150) NOT NULL,
    prenom VARCHAR(100),
    nom VARCHAR(100),
    email VARCHAR(150) UNIQUE,
    telephone VARCHAR(30),
    login VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role_id INT NOT NULL REFERENCES roles(id) ON DELETE RESTRICT
);

CREATE TABLE anneescolaires (
    id SERIAL PRIMARY KEY,
    annee VARCHAR(20) NOT NULL UNIQUE,
    estactif BOOLEAN DEFAULT FALSE
);

CREATE TABLE etablissements (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE classes (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    niveau VARCHAR(30) NOT NULL DEFAULT '',
    id_etablissement INT NOT NULL REFERENCES etablissements(id) ON DELETE CASCADE
);

CREATE TABLE responsables (
    id SERIAL PRIMARY KEY,
    prenom VARCHAR(50),
    nom VARCHAR(50),
    nomcomplet VARCHAR(100) NOT NULL,
    numero VARCHAR(20) NOT NULL UNIQUE,
    adresse VARCHAR(150),
    email VARCHAR(100)
);

CREATE TABLE eleves (
    id SERIAL PRIMARY KEY,
    prenom VARCHAR(50),
    nom VARCHAR(50),
    nomcomplet VARCHAR(100) NOT NULL,
    sexe VARCHAR(10) NOT NULL DEFAULT 'Masculin',
    lieu_naissance VARCHAR(100) NOT NULL DEFAULT 'Dakar',
    photo VARCHAR(255),
    matricule VARCHAR(50) NOT NULL UNIQUE,
    date_naissance DATE NOT NULL,
    id_responsable INT NOT NULL REFERENCES responsables(id) ON DELETE RESTRICT
);

CREATE TABLE inscriptions (
    id SERIAL PRIMARY KEY,
    id_eleve INT NOT NULL REFERENCES eleves(id) ON DELETE CASCADE,
    id_annee INT NOT NULL REFERENCES anneescolaires(id) ON DELETE RESTRICT,
    id_classe INT NOT NULL REFERENCES classes(id) ON DELETE RESTRICT,
    id_utilisateur INT REFERENCES utilisateurs(id) ON DELETE SET NULL,
    dateinscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    statut VARCHAR(30) DEFAULT 'EN COURS',
    bourse VARCHAR(50) DEFAULT 'Aucune'
);

CREATE TABLE transferts (
    id SERIAL PRIMARY KEY,
    date_transfert TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    id_inscription INT NOT NULL REFERENCES inscriptions(id) ON DELETE CASCADE,
    id_classe_origine INT NOT NULL REFERENCES classes(id) ON DELETE RESTRICT,
    id_classe_destination INT NOT NULL REFERENCES classes(id) ON DELETE RESTRICT,
    id_utilisateur INT REFERENCES utilisateurs(id) ON DELETE SET NULL,
    statut VARCHAR(30) DEFAULT 'VALIDE'
);

CREATE TABLE documents (
    id SERIAL PRIMARY KEY,
    id_eleve INT NOT NULL REFERENCES eleves(id) ON DELETE CASCADE,
    type_document VARCHAR(50) NOT NULL,
    chemin_fichier VARCHAR(255) NOT NULL,
    date_upload TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE periodes (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE,
    code VARCHAR(20) NOT NULL UNIQUE
);

CREATE TABLE matieres (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE,
    code VARCHAR(20) NOT NULL UNIQUE
);

CREATE TABLE matiere_classes (
    id SERIAL PRIMARY KEY,
    id_classe INT NOT NULL REFERENCES classes(id) ON DELETE CASCADE,
    id_matiere INT NOT NULL REFERENCES matieres(id) ON DELETE CASCADE,
    coefficient INT NOT NULL DEFAULT 1,
    UNIQUE(id_classe, id_matiere)
);

CREATE TABLE evaluations (
    id SERIAL PRIMARY KEY,
    id_inscription INT NOT NULL REFERENCES inscriptions(id) ON DELETE CASCADE,
    id_matiere INT NOT NULL REFERENCES matieres(id) ON DELETE CASCADE,
    id_periode INT NOT NULL REFERENCES periodes(id) ON DELETE CASCADE,
    devoir1 NUMERIC(4, 2) DEFAULT 0.00,
    devoir2 NUMERIC(4, 2) DEFAULT 0.00,
    composition NUMERIC(4, 2) DEFAULT 0.00,
    date_saisie TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(id_inscription, id_matiere, id_periode)
);

INSERT INTO roles (id, nom) VALUES 
(1, 'DIRECTEUR'),
(2, 'ADMINISTRATEUR'),
(3, 'AGENT'),
(4, 'GROUP_ADMIN');

INSERT INTO utilisateurs (id, nomcomplet, prenom, nom, email, telephone, login, password, role_id) VALUES 
(1, 'Fatou Sall', 'Fatou', 'Sall', 'fatouSall@gmail.com', '770000001', 'fatousall', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1),
(2, 'Mariama Faye', 'Mariama', 'Faye', 'mfaye@alamal.sn', '770000002', 'mfaye', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2),
(3, 'Ibrahima Diallo', 'Ibrahima', 'Diallo', 'idiallo@alamal.sn', '770000003', 'idiallo', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3),
(4, 'Mamadou Ba', 'Mamadou', 'Ba', 'mba@alamal.sn', '770000004', 'groupadmin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 4);

INSERT INTO anneescolaires (id, annee, estactif) VALUES 
(1, '2026-2027', TRUE),
(2, '2025-2026', FALSE);

INSERT INTO etablissements (id, nom) VALUES 
(1, 'Primaire Al Amal'),
(2, 'CEM Al Amal'),
(3, 'Lycée Al Amal');

INSERT INTO classes (id, nom, niveau, id_etablissement) VALUES 
(1, 'CI A', 'CI', 1),
(2, 'CP A', 'CP', 1),
(3, 'CE1 A', 'CE1', 1),
(4, 'CE2 A', 'CE2', 1),
(5, 'CM1 A', 'CM1', 1),
(6, 'CM2 A', 'CM2', 1),
(7, 'Non affecté (Primaire)', 'CI', 1),
(8, '6ème A', '6ème', 2),
(9, '6ème B', '6ème', 2),
(10, '5ème A', '5ème', 2),
(11, '4ème A', '4ème', 2),
(12, '3ème A', '3ème', 2),
(13, 'Non affecté (CEM)', '6ème', 2),
(14, 'Seconde L', 'Seconde', 3),
(15, 'Seconde S', 'Seconde', 3),
(16, 'Première L', 'Première', 3),
(17, 'Première S', 'Première', 3),
(18, 'Terminale L', 'Terminale', 3),
(19, 'Terminale S', 'Terminale', 3),
(20, 'Non affecté (Lycée)', 'Seconde', 3);

INSERT INTO periodes (id, nom, code) VALUES 
(1, 'Semestre 1', 'SEM1'),
(2, 'Semestre 2', 'SEM2'),
(3, 'Semestre 3', 'SEM3');

INSERT INTO matieres (id, nom, code) VALUES 
(1, 'Mathématiques', 'MATH'),
(2, 'Français', 'FRAN'),
(3, 'Histoire-Géographie', 'HISTGEO'),
(4, 'Sciences Physiques', 'SCIPHYS'),
(5, 'SVT', 'SVT'),
(6, 'Anglais', 'ANG'),
(7, 'Philosophie', 'PHILO'),
(8, 'Éveil & Sciences d''Observation', 'EVEIL'),
(9, 'Arabe', 'ARAB');

INSERT INTO matiere_classes (id_classe, id_matiere, coefficient) VALUES 
(1, 1, 2), (1, 2, 3), (1, 8, 2), (1, 3, 1), (1, 9, 1),
(2, 1, 2), (2, 2, 3), (2, 8, 2), (2, 3, 1), (2, 9, 1),
(3, 1, 3), (3, 2, 3), (3, 8, 2), (3, 3, 1), (3, 6, 1),
(4, 1, 3), (4, 2, 3), (4, 8, 2), (4, 3, 1), (4, 6, 1),
(5, 1, 3), (5, 2, 4), (5, 8, 2), (5, 3, 2), (5, 6, 1),
(6, 1, 4), (6, 2, 4), (6, 8, 2), (6, 3, 2), (6, 6, 2),
(8, 1, 3), (8, 2, 4), (8, 3, 2), (8, 4, 2), (8, 5, 2), (8, 6, 2),
(9, 1, 3), (9, 2, 4), (9, 3, 2), (9, 4, 2), (9, 5, 2), (9, 6, 2),
(10, 1, 3), (10, 2, 4), (10, 3, 2), (10, 4, 2), (10, 5, 2), (10, 6, 2),
(11, 1, 4), (11, 2, 4), (11, 3, 2), (11, 4, 3), (11, 5, 3), (11, 6, 2),
(12, 1, 4), (12, 2, 4), (12, 3, 2), (12, 4, 3), (12, 5, 3), (12, 6, 3),
(14, 1, 2), (14, 2, 5), (14, 3, 4), (14, 6, 3), (14, 7, 3),
(15, 1, 5), (15, 4, 4), (15, 5, 4), (15, 2, 3), (15, 6, 2),
(16, 1, 2), (16, 2, 5), (16, 3, 4), (16, 6, 3), (16, 7, 4),
(17, 1, 6), (17, 4, 5), (17, 5, 5), (17, 2, 2), (17, 6, 2),
(18, 1, 2), (18, 2, 5), (18, 3, 4), (18, 6, 4), (18, 7, 6),
(19, 1, 7), (19, 4, 6), (19, 5, 6), (19, 2, 2), (19, 7, 2);

INSERT INTO responsables (id, prenom, nom, nomcomplet, numero, adresse, email) VALUES 
(1, 'Moussa', 'Fall', 'Moussa Fall', '771234567', 'Médina, Dakar', 'moussa.fall@gmail.com'),
(2, 'Ousmane', 'Ba', 'Ousmane Ba', '772345678', 'Grand Yoff, Dakar', 'ousmane.ba@gmail.com'),
(3, 'Abdoulaye', 'Diop', 'Abdoulaye Diop', '773456789', 'Parcelles Assainies, Dakar', 'a.diop@yahoo.fr'),
(4, 'Mamadou', 'Ndiaye', 'Mamadou Ndiaye', '774567890', 'Pikine, Dakar', 'm.ndiaye@gmail.com'),
(5, 'Ibrahima', 'Diallo', 'Ibrahima Diallo', '775678901', 'Guédiawaye, Dakar', 'i.diallo@outlook.com'),
(6, 'Cheikh', 'Sow', 'Cheikh Sow', '776789012', 'Fann Résidence, Dakar', 'c.sow@gmail.com'),
(7, 'Serigne', 'Kara', 'Serigne Kara', '777890123', 'Yoff, Dakar', 'kara.serigne@gmail.com'),
(8, 'Amadou', 'Camara', 'Amadou Camara', '778901234', 'Mermoz, Dakar', 'a.camara@gmail.com'),
(9, 'Alioune', 'Seck', 'Alioune Seck', '779012345', 'Ouakam, Dakar', 'alioune.seck@gmail.com'),
(10, 'Malick', 'Cissé', 'Malick Cissé', '781234567', 'Plateau, Dakar', 'm.cisse@gmail.com'),
(11, 'Babacar', 'Kane', 'Babacar Kane', '782345678', 'Point E, Dakar', 'b.kane@gmail.com'),
(12, 'Souleymane', 'Guèye', 'Souleymane Guèye', '783456789', 'HLM Grand Médine, Dakar', 's.gueye@gmail.com'),
(13, 'Modou', 'Fall', 'Modou Fall', '784567890', 'Ngor, Dakar', 'm.fall@gmail.com'),
(14, 'El Hadji', 'Dieng', 'El Hadji Dieng', '785678901', 'Liberté 6, Dakar', 'eh.dieng@gmail.com');

INSERT INTO eleves (id, prenom, nom, nomcomplet, sexe, lieu_naissance, photo, matricule, date_naissance, id_responsable) VALUES 
(1, 'Awa', 'Fall', 'Awa Fall', 'Féminin', 'Dakar', NULL, 'MAT-0001', '2014-05-18', 1),
(2, 'Mariama', 'Ba', 'Mariama Ba', 'Féminin', 'Saint-Louis', NULL, 'MAT-0002', '2014-05-30', 2),
(3, 'Cheikh', 'Tidiane', 'Cheikh Tidiane', 'Masculin', 'Dakar', NULL, 'MAT-0003', '2018-02-15', 3),
(4, 'Mouhamed', 'Diop', 'Mouhamed Diop', 'Masculin', 'Thiès', NULL, 'MAT-0004', '2019-03-10', 3),
(5, 'Aïssatou', 'Ndiaye', 'Aïssatou Ndiaye', 'Féminin', 'Dakar', NULL, 'MAT-0005', '2019-07-22', 4),
(6, 'Ousmane', 'Diallo', 'Ousmane Diallo', 'Masculin', 'Kaolack', NULL, 'MAT-0006', '2015-04-12', 5),
(7, 'Fatou Bintou', 'Sow', 'Fatou Bintou Sow', 'Féminin', 'Dakar', NULL, 'MAT-0007', '2017-09-03', 6),
(8, 'Serigne Modou', 'Kara', 'Serigne Modou Kara', 'Masculin', 'Touba', NULL, 'MAT-0008', '2018-11-20', 7),
(9, 'Astou', 'Camara', 'Astou Camara', 'Féminin', 'Ziguinchor', NULL, 'MAT-0009', '2014-01-14', 8),
(10, 'Abdoulaye', 'Seck', 'Abdoulaye Seck', 'Masculin', 'Dakar', NULL, 'MAT-0010', '2019-06-08', 9),
(11, 'Ramatoulaye', 'Cissé', 'Ramatoulaye Cissé', 'Féminin', 'Dakar', NULL, 'MAT-0011', '2018-03-25', 10),
(12, 'Papa Demba', 'Kane', 'Papa Demba Kane', 'Masculin', 'Rufisque', NULL, 'MAT-0012', '2015-08-19', 11),
(13, 'Khadija', 'Guèye', 'Khadija Guèye', 'Féminin', 'Dakar', NULL, 'MAT-0013', '2018-12-05', 12),
(14, 'Modou', 'Fall', 'Modou Fall', 'Masculin', 'Mbour', NULL, 'MAT-0014', '2019-10-30', 13),
(15, 'Nogaye', 'Dieng', 'Nogaye Dieng', 'Féminin', 'Dakar', NULL, 'MAT-0015', '2016-07-17', 14);

INSERT INTO inscriptions (id, id_eleve, id_annee, id_classe, id_utilisateur, dateinscription, statut, bourse) VALUES 
(1, 1, 1, 6, 1, '2026-08-01 09:00:00', 'VALIDÉE', 'Bourse entière (100%)'),
(2, 2, 1, 6, 1, '2026-08-01 09:15:00', 'VALIDÉE', 'Demi-bourse (50%)'),
(3, 3, 1, 2, 2, '2026-08-02 10:00:00', 'VALIDÉE', 'Aucune'),
(4, 4, 1, 7, 2, '2026-08-02 10:30:00', 'EN ATTENTE', 'Aucune'),
(5, 5, 1, 7, 2, '2026-08-03 11:00:00', 'EN ATTENTE', 'Aucune'),
(6, 6, 1, 6, 1, '2026-08-03 11:30:00', 'VALIDÉE', 'Tiers de bourse (33%)'),
(7, 7, 1, 2, 2, '2026-08-04 08:45:00', 'VALIDÉE', 'Aucune'),
(8, 8, 1, 7, 2, '2026-08-04 09:20:00', 'EN ATTENTE', 'Aucune'),
(9, 9, 1, 6, 1, '2026-08-05 14:00:00', 'VALIDÉE', 'Demi-bourse (50%)'),
(10, 10, 1, 7, 2, '2026-08-05 14:30:00', 'EN ATTENTE', 'Aucune'),
(11, 11, 1, 2, 2, '2026-08-06 15:00:00', 'VALIDÉE', 'Bourse entière (100%)'),
(12, 12, 1, 6, 1, '2026-08-06 15:30:00', 'VALIDÉE', 'Aucune'),
(13, 13, 1, 2, 2, '2026-08-07 10:10:00', 'VALIDÉE', 'Aucune'),
(14, 14, 1, 7, 2, '2026-08-07 11:00:00', 'EN ATTENTE', 'Aucune'),
(15, 15, 1, 6, 1, '2026-08-08 09:40:00', 'VALIDÉE', 'Demi-bourse (50%)'),
(16, 1, 1, 8, 1, '2026-08-10 10:00:00', 'VALIDÉE', 'Aucune'),
(17, 2, 1, 8, 1, '2026-08-10 10:15:00', 'VALIDÉE', 'Demi-bourse (50%)'),
(18, 6, 1, 8, 1, '2026-08-10 10:30:00', 'VALIDÉE', 'Aucune'),
(19, 9, 1, 8, 1, '2026-08-10 10:45:00', 'VALIDÉE', 'Aucune'),
(20, 12, 1, 8, 1, '2026-08-10 11:00:00', 'VALIDÉE', 'Bourse entière (100%)');

INSERT INTO evaluations (id, id_inscription, id_matiere, id_periode, devoir1, devoir2, composition) VALUES 
(1, 16, 1, 1, 14.50, 16.00, 15.00),
(2, 17, 1, 1, 12.00, 13.50, 11.00),
(3, 18, 1, 1, 10.00, 11.00, 12.50),
(4, 19, 1, 1, 17.00, 18.50, 16.00),
(5, 20, 1, 1, 13.00, 12.50, 14.00),
(6, 16, 2, 1, 15.00, 14.00, 16.50),
(7, 17, 2, 1, 13.00, 12.00, 14.00),
(8, 18, 2, 1, 11.50, 10.50, 12.00),
(9, 19, 2, 1, 16.00, 17.00, 15.50),
(10, 1, 1, 1, 16.00, 15.50, 17.00),
(11, 2, 1, 1, 14.00, 13.50, 15.00),
(12, 6, 1, 1, 11.00, 12.00, 13.00),
(13, 9, 1, 1, 18.00, 17.50, 18.50),
(14, 12, 1, 1, 13.50, 14.00, 14.50),
(15, 15, 1, 1, 15.00, 16.00, 15.50);

SELECT setval('roles_id_seq', (SELECT MAX(id) FROM roles));
SELECT setval('utilisateurs_id_seq', (SELECT MAX(id) FROM utilisateurs));
SELECT setval('anneescolaires_id_seq', (SELECT MAX(id) FROM anneescolaires));
SELECT setval('etablissements_id_seq', (SELECT MAX(id) FROM etablissements));
SELECT setval('classes_id_seq', (SELECT MAX(id) FROM classes));
SELECT setval('responsables_id_seq', (SELECT MAX(id) FROM responsables));
SELECT setval('eleves_id_seq', (SELECT MAX(id) FROM eleves));
SELECT setval('inscriptions_id_seq', (SELECT MAX(id) FROM inscriptions));
SELECT setval('periodes_id_seq', (SELECT MAX(id) FROM periodes));
SELECT setval('matieres_id_seq', (SELECT MAX(id) FROM matieres));
SELECT setval('matiere_classes_id_seq', (SELECT MAX(id) FROM matiere_classes));
SELECT setval('evaluations_id_seq', (SELECT MAX(id) FROM evaluations));
