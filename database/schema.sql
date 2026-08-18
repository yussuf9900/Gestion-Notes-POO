CREATE TABLE etablissements (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) UNIQUE NOT NULL
);

CREATE TABLE roles (
    id SERIAL PRIMARY KEY,
    libelle VARCHAR(50) UNIQUE NOT NULL
);

CREATE TABLE utilisateurs (
    id SERIAL PRIMARY KEY,
    prenom VARCHAR(100),
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role_id INT REFERENCES roles(id) ON DELETE SET NULL,
    etablissement_id INT REFERENCES etablissements(id) ON DELETE SET NULL
);

CREATE TABLE tuteurs (
    id SERIAL PRIMARY KEY,
    nom_complet VARCHAR(200) NOT NULL,
    telephone VARCHAR(30) NOT NULL
);

CREATE TABLE statut_eleves (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) UNIQUE NOT NULL CHECK(nom IN('Inscrit', 'Non affecté', 'En attente'))
);

CREATE TABLE type_transferts (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) UNIQUE NOT NULL
);

CREATE TABLE annees_scolaires (
    id SERIAL PRIMARY KEY,
    libelle VARCHAR(50) NOT NULL,
    est_active BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE classes (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    niveau VARCHAR(50) NOT NULL,
    etablissement_id INT REFERENCES etablissements(id) ON DELETE CASCADE
);

CREATE TABLE eleves (
    id SERIAL PRIMARY KEY,
    matricule VARCHAR(50) UNIQUE NOT NULL,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    date_naissance DATE,
    role_id INT REFERENCES roles(id) ON DELETE SET NULL,
    tuteur_id INT REFERENCES tuteurs(id) ON DELETE SET NULL
);

CREATE TABLE inscriptions (
    id SERIAL PRIMARY KEY,
    eleve_id INT NOT NULL REFERENCES eleves(id) ON DELETE CASCADE,
    classe_id INT REFERENCES classes(id) ON DELETE SET NULL,
    annee_scolaire_id INT NOT NULL REFERENCES annees_scolaires(id) ON DELETE CASCADE,
    etablissement_id INT REFERENCES etablissements(id) ON DELETE CASCADE,
    date_inscription DATE DEFAULT CURRENT_DATE,
    statut_eleve_id INT REFERENCES statut_eleves(id) ON DELETE SET NULL
);

CREATE TABLE transferts (
    id SERIAL PRIMARY KEY,
    type_transfert_id INT REFERENCES type_transferts(id) ON DELETE CASCADE,
    inscription_id INT REFERENCES inscriptions(id) ON DELETE CASCADE,
    etablissement_origine VARCHAR(150),
    etablissement_destination VARCHAR(150),
    motif TEXT,
    date_transfert DATE DEFAULT CURRENT_DATE
);
