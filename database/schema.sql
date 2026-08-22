DROP TABLE IF EXISTS transfert CASCADE;
DROP TABLE IF EXISTS inscriptions CASCADE;
DROP TABLE IF EXISTS classes CASCADE;
DROP TABLE IF EXISTS etablissements CASCADE;
DROP TABLE IF EXISTS anneescolaires CASCADE;
DROP TABLE IF EXISTS eleves CASCADE;
DROP TABLE IF EXISTS responsables CASCADE;
DROP TABLE IF EXISTS utilisateurs CASCADE;
DROP TABLE IF EXISTS roles CASCADE;
DROP TABLE IF EXISTS statuts CASCADE;

CREATE TABLE roles (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE utilisateurs (
    id SERIAL PRIMARY KEY,
    nomComplet VARCHAR(100) NOT NULL,
    login VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role_id INT REFERENCES roles(id) ON DELETE SET NULL
);

CREATE TABLE responsables (
    id SERIAL PRIMARY KEY,
    prenom VARCHAR(50) NOT NULL,
    nom VARCHAR(50) NOT NULL,
    numero VARCHAR(50) NOT NULL,
    adresse VARCHAR(100) NOT NULL,
    email VARCHAR(100)
);

CREATE TABLE eleves (
    id SERIAL PRIMARY KEY,
    nomComplet VARCHAR(100) NOT NULL,
    prenom VARCHAR(50),
    nom VARCHAR(50),
    sexe VARCHAR(10),
    date_naissance DATE,
    lieu_naissance VARCHAR(100),
    photo VARCHAR(255),
    matricule VARCHAR(50) UNIQUE NOT NULL,
    id_responsable INT REFERENCES responsables(id) ON DELETE CASCADE
);

CREATE TABLE anneescolaires (
    id SERIAL PRIMARY KEY,
    annee VARCHAR(50) NOT NULL UNIQUE,
    estActif INT DEFAULT 0
);

CREATE TABLE etablissements (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE classes (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    niveau VARCHAR(50) DEFAULT '',
    id_etablissement INT REFERENCES etablissements(id) ON DELETE CASCADE,
    UNIQUE(nom, id_etablissement)
);

CREATE TABLE statuts (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE inscriptions (
    id SERIAL PRIMARY KEY,
    id_eleve INT REFERENCES eleves(id) ON DELETE CASCADE,
    id_annee INT REFERENCES anneescolaires(id) ON DELETE CASCADE,
    id_classe INT REFERENCES classes(id) ON DELETE CASCADE,
    id_utilisateur INT REFERENCES utilisateurs(id) ON DELETE SET NULL,
    statut VARCHAR(30) DEFAULT 'EN ATTENTE' CHECK(statut IN ('EN ATTENTE', 'INSCRIT', 'NON AFFECTE')),
    bourse VARCHAR(50) DEFAULT 'Aucune'
);

CREATE TABLE documents (
    id SERIAL PRIMARY KEY,
    id_eleve INT REFERENCES eleves(id) ON DELETE CASCADE,
    type_document VARCHAR(50) NOT NULL,
    nom_fichier VARCHAR(255) NOT NULL,
    chemin_fichier VARCHAR(255) NOT NULL,
    taille_octets INT DEFAULT 0,
    date_upload TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE transfert (
    id SERIAL PRIMARY KEY,
    id_inscription INT REFERENCES inscriptions(id) ON DELETE CASCADE,
    id_etablissement_sortant INT REFERENCES etablissements(id),
    id_etablissement_entrant INT REFERENCES etablissements(id),
    statut VARCHAR(30) DEFAULT 'EN ATTENTE' CHECK(statut IN ('EN ATTENTE', 'INSCRIT', 'NON AFFECTE'))
);

INSERT INTO roles (id, nom) VALUES 
(1, 'Administrateur d''établissement'), 
(2, 'DIRECTEUR'), 
(3, 'SECRETAIRE');

INSERT INTO utilisateurs (id, nomComplet, login, password, role_id) VALUES 
(1, 'Mariama Faye', 'mfaye', 'pass123', 1);

INSERT INTO anneescolaires (id, annee, estActif) VALUES 
(1, '2026-2027', 1),
(2, '2025-2026', 0);

INSERT INTO etablissements (id, nom) VALUES 
(1, 'Primaire Al Amal'),
(2, 'CEM Al Amal');

INSERT INTO classes (id, nom, niveau, id_etablissement) VALUES 
(1, 'CM2 A', 'CM2', 1),
(2, 'CP A', 'CP', 1),
(3, 'Non affecté', 'CI', 1),
(4, '6ème A', '6ème', 2),
(5, '6ème B', '6ème', 2),
(6, '5ème A', '5ème', 2),
(7, 'Non affecté', '6ème', 2);

INSERT INTO statuts (id, nom) VALUES 
(1, 'INSCRIT'), 
(2, 'NON AFFECTE'), 
(3, 'EN ATTENTE');

INSERT INTO responsables (id, prenom, nom, numero, adresse) VALUES 
(1, 'Marième', 'Fall', '+221 77 420 18 04', 'Dakar'),
(2, 'Khadidiatou', 'Sy', '+221 70 456 78 90', 'Dakar'),
(3, 'Ibrahima', 'Tidiane', '+221 77 999 88 77', 'Dakar'),
(4, 'Babacar', 'Diop', '+221 77 333 22 11', 'Dakar'),
(5, 'Saliou', 'Ndiaye', '+221 78 444 33 22', 'Dakar'),
(6, 'Mamadou', 'Diallo', '+221 77 111 22 33', 'Dakar'),
(7, 'Aminata', 'Diallo', '+221 70 222 33 44', 'Guédiawaye'),
(8, 'Moustapha', 'Kara', '+221 76 333 44 55', 'Pikine'),
(9, 'Lamine', 'Camara', '+221 77 444 55 66', 'Rufisque'),
(10, 'Fatou', 'Seck', '+221 78 555 66 77', 'Dakar'),
(11, 'Omar', 'Cissé', '+221 77 666 77 88', 'Mermoz'),
(12, 'Alioune', 'Kane', '+221 70 777 88 99', 'Yoff'),
(13, 'Seynabou', 'Guèye', '+221 76 888 99 00', 'Ouakam'),
(14, 'Cheikh', 'Fall', '+221 77 999 00 11', 'Parcelles Assainies'),
(15, 'Assane', 'Dieng', '+221 78 123 98 76', 'Médina');

INSERT INTO eleves (id, nomComplet, matricule, date_naissance, id_responsable) VALUES 
(1, 'Awa Fall', 'JE-26001', '2014-05-18', 1),
(2, 'Mariama Ba', 'JE-26007', '2014-05-30', 2),
(3, 'Cheikh Tidiane', 'JE-26008', '2018-02-15', 3),
(4, 'Mouhamed Diop', 'JE-26011', '2019-03-10', 4),
(5, 'Aïssatou Ndiaye', 'JE-26012', '2019-07-22', 5),
(6, 'Ousmane Diallo', 'JE-26013', '2015-04-12', 6),
(7, 'Fatou Bintou Sow', 'JE-26014', '2017-09-03', 7),
(8, 'Serigne Modou Kara', 'JE-26015', '2018-11-20', 8),
(9, 'Astou Camara', 'JE-26016', '2016-01-14', 9),
(10, 'Abdoulaye Seck', 'JE-26017', '2019-06-08', 10),
(11, 'Ramatoulaye Cissé', 'JE-26018', '2017-03-25', 11),
(12, 'Papa Demba Kane', 'JE-26019', '2015-08-19', 12),
(13, 'Khadija Guèye', 'JE-26020', '2018-12-05', 13),
(14, 'Modou Fall', 'JE-26021', '2019-10-30', 14),
(15, 'Nogaye Dieng', 'JE-26022', '2016-07-17', 15);

INSERT INTO inscriptions (id, id_eleve, id_annee, id_classe, id_utilisateur, statut, bourse) VALUES 
(1, 1, 1, 1, 1, 'INSCRIT', 'Aucune'),
(2, 2, 1, 1, 1, 'INSCRIT', 'Aucune'),
(3, 3, 1, 2, 1, 'INSCRIT', 'Aucune'),
(4, 4, 1, 3, 1, 'NON AFFECTE', 'Aucune'),
(5, 5, 1, 3, 1, 'EN ATTENTE', 'Aucune'),
(6, 6, 1, 1, 1, 'INSCRIT', 'Aucune'),
(7, 7, 1, 2, 1, 'INSCRIT', 'Aucune'),
(8, 8, 1, 3, 1, 'NON AFFECTE', 'Aucune'),
(9, 9, 1, 1, 1, 'INSCRIT', 'Aucune'),
(10, 10, 1, 3, 1, 'EN ATTENTE', 'Aucune'),
(11, 11, 1, 2, 1, 'INSCRIT', 'Aucune'),
(12, 12, 1, 1, 1, 'INSCRIT', 'Aucune'),
(13, 13, 1, 2, 1, 'EN ATTENTE', 'Aucune'),
(14, 14, 1, 3, 1, 'NON AFFECTE', 'Aucune'),
(15, 15, 1, 1, 1, 'INSCRIT', 'Aucune');

SELECT setval('roles_id_seq', (SELECT MAX(id) FROM roles));
SELECT setval('utilisateurs_id_seq', (SELECT MAX(id) FROM utilisateurs));
SELECT setval('anneescolaires_id_seq', (SELECT MAX(id) FROM anneescolaires));
SELECT setval('etablissements_id_seq', (SELECT MAX(id) FROM etablissements));
SELECT setval('classes_id_seq', (SELECT MAX(id) FROM classes));
SELECT setval('statuts_id_seq', (SELECT MAX(id) FROM statuts));
SELECT setval('responsables_id_seq', (SELECT MAX(id) FROM responsables));
SELECT setval('eleves_id_seq', (SELECT MAX(id) FROM eleves));
SELECT setval('inscriptions_id_seq', (SELECT MAX(id) FROM inscriptions));
