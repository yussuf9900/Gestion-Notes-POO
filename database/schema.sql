-- =============================================================================
-- SECTION 1 : CREATION DES TABLES (STRUCTURE / DDL)
-- =============================================================================

CREATE TABLE annees_scolaires (
    id SERIAL PRIMARY KEY,
    libelle VARCHAR(50) NOT NULL, -- Ex: "2025-2026"
    est_active BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE roles (
    id SERIAL PRIMARY KEY,
    libelle VARCHAR(50) UNIQUE NOT NULL -- Ex: 'ADMIN', 'ENSEIGNANT'
);


CREATE TABLE utilisateurs (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role_id INT REFERENCES roles(id) ON DELETE SET NULL
);


CREATE TABLE classes (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL -- Ex: "4ème B"
);


CREATE TABLE eleves (
    id SERIAL PRIMARY KEY,
    matricule VARCHAR(50) UNIQUE NOT NULL,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    role_id INT REFERENCES roles(id) ON DELETE SET NULL
);

CREATE TABLE inscriptions (
    id SERIAL PRIMARY KEY,
    eleve_id INT NOT NULL REFERENCES eleves(id) ON DELETE CASCADE,
    classe_id INT NOT NULL REFERENCES classes(id) ON DELETE CASCADE,
    annee_scolaire_id INT NOT NULL REFERENCES annees_scolaires(id) ON DELETE CASCADE,
    date_inscription DATE DEFAULT CURRENT_DATE,
    statut_eleve_id INT REFERENCES statut_eleves(id) ON DELETE SET NULL
);

CREATE TABLE reinscription(
    id SERIAL PRIMARY KEY,
    inscription_id INT REFERENCES inscription(id) ON DELETE CASCADE,
    annee_scolaire_id INT NOT NULL REFERENCES annees_scolaires(id) ON DELETE CASCADE
)

CREATE TABLE transfert(
    id SERIAL PRIMARY KEY,
    type_transfert VARCHAR(100) CHECK(type_transfert IN('entrant', 'sortant')),
    inscription_id INT REFERENCES inscription(id) ON DELETE CASCADE
)

CREATE TABLE statut_eleves{
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) CHECK(nom IN('Inscrit', 'Non affecté', 'En attente'))
}








