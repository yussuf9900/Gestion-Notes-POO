-- Suppression des tables existantes si nécessaire dans l'ordre inverse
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

-- 1. Table des rôles
CREATE TABLE roles (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE
);

-- 2. Table des utilisateurs
CREATE TABLE utilisateurs (
    id SERIAL PRIMARY KEY,
    nomComplet VARCHAR(100) NOT NULL,
    login VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role_id INT REFERENCES roles(id) ON DELETE SET NULL
);

-- 3. Table des responsables
CREATE TABLE responsables (
    id SERIAL PRIMARY KEY,
    prenom VARCHAR(50) NOT NULL,
    nom VARCHAR(50) NOT NULL,
    numero VARCHAR(50) NOT NULL,
    adresse VARCHAR(100) NOT NULL
);

-- 4. Table des élèves
CREATE TABLE eleves (
    id SERIAL PRIMARY KEY,
    nomComplet VARCHAR(100) NOT NULL,
    matricule VARCHAR(50) UNIQUE NOT NULL,
    date_naissance DATE,
    id_responsable INT REFERENCES responsables(id) ON DELETE CASCADE
);

-- 5. Table des années scolaires
CREATE TABLE anneescolaires (
    id SERIAL PRIMARY KEY,
    annee VARCHAR(50) NOT NULL UNIQUE,
    estActif INT DEFAULT 0
);

-- 6. Table des établissements
CREATE TABLE etablissements (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
);

-- 7. Table des classes
CREATE TABLE classes (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    id_etablissement INT REFERENCES etablissements(id) ON DELETE CASCADE,
    UNIQUE(nom, id_etablissement)
);

-- 8. Table des statuts
CREATE TABLE statuts (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE
);

-- 9. Table des inscriptions
CREATE TABLE inscriptions (
    id SERIAL PRIMARY KEY,
    id_eleve INT REFERENCES eleves(id) ON DELETE CASCADE,
    id_annee INT REFERENCES anneescolaires(id) ON DELETE CASCADE,
    id_classe INT REFERENCES classes(id) ON DELETE CASCADE,
    id_utilisateur INT REFERENCES utilisateurs(id) ON DELETE SET NULL,
    statut VARCHAR(30) DEFAULT 'EN ATTENTE' CHECK(statut IN ('EN ATTENTE', 'INSCRIT', 'NON AFFECTE'))
);

-- 10. Table des transferts
CREATE TABLE transfert (
    id SERIAL PRIMARY KEY,
    id_inscription INT REFERENCES inscriptions(id) ON DELETE CASCADE,
    id_etablissement_sortant INT REFERENCES etablissements(id),
    id_etablissement_entrant INT REFERENCES etablissements(id),
    statut VARCHAR(30) DEFAULT 'EN ATTENTE' CHECK(statut IN ('EN ATTENTE', 'INSCRIT', 'NON AFFECTE'))
);

-- Données initiales de test
INSERT INTO roles (nom) VALUES ('ADMIN'), ('DIRECTEUR'), ('SECRETAIRE') ON CONFLICT DO NOTHING;

INSERT INTO utilisateurs (nomComplet, login, password, role_id) VALUES 
('Mouhamadou Fall', 'admin', 'admin123', 1) ON CONFLICT DO NOTHING;

INSERT INTO responsables (prenom, nom, numero, adresse) VALUES 
('Amadou', 'Diallo', '771234567', 'Dakar, Médina'),
('Fatou', 'Ndiaye', '781234567', 'Dakar, Mermoz');

INSERT INTO eleves (nomComplet, matricule, date_naissance, id_responsable) VALUES 
('Ousmane Diallo', 'MAT-2024-001', '2008-05-15', 1),
('Aïssatou Ndiaye', 'MAT-2024-002', '2009-11-20', 2);

INSERT INTO anneescolaires (annee, estActif) VALUES 
('2023-2024', 0),
('2024-2025', 1) ON CONFLICT DO NOTHING;

INSERT INTO etablissements (nom) VALUES 
('Lycée Lamine Guèye'),
('Lycée Seydina Limamoulaye') ON CONFLICT DO NOTHING;

INSERT INTO classes (nom, id_etablissement) VALUES 
('Seconde L', 1),
('Terminale S2', 1),
('Première S1', 2);

INSERT INTO inscriptions (id_eleve, id_annee, id_classe, id_utilisateur, statut) VALUES 
(1, 1, 1, 1, 'INSCRIT'),
(2, 1, 2, 1, 'EN ATTENTE');
