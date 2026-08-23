# Système de Gestion d'Établissement Scolaire (Gestion Inscriptions & Notes POO)

[![PHP Version](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat&logo=php&logoColor=white)](https://www.php.net/)
[![PostgreSQL](https://img.shields.io/badge/PostgreSQL-16-336791?style=flat&logo=postgresql&logoColor=white)](https://www.postgresql.org/)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3.4-38B2AC?style=flat&logo=tailwind-css&logoColor=white)](https://tailwindcss.com/)
[![Architecture](https://img.shields.io/badge/Architecture-MVC%20%2F%20POO%20Strict-emerald)](https://fr.wikipedia.org/wiki/Mod%C3%A8le-vue-contr%C3%B4leur)
[![JavaScript](https://img.shields.io/badge/JavaScript-0%25%20(Pure%20HTML%2FCSS)-orange)](https://developer.mozilla.org/)

Application web complète de gestion d'établissement scolaire et de suivi académique développée en **PHP Orienté Objet (POO)** suivant l'architecture **MVC (Modèle - Vue - Contrôleur)**. 

Le système unifie la gestion des **inscriptions administratives multi-étapes**, la **gestion documentaire par élève**, la **structure pédagogique complète (de la classe de CI à la classe de Terminale)** et le **module de saisie et de calcul des notes et moyennes pondérées**.

---

## Sommaire

1. [Fonctionnalités Clés](#1-fonctionnalités-clés)
2. [Stack Technique & Contraintes](#2-stack-technique--contraintes)
3. [Architecture Logicielle & Design Patterns](#3-architecture-logicielle--design-patterns)
4. [Schéma de la Base de Données (PostgreSQL)](#4-schéma-de-la-base-de-données-postgresql)
5. [Structure du Projet](#5-structure-du-projet)
6. [Guide d'Installation & Déploiement](#6-guide-dinstallation--déploiement)
7. [Authentification & Comptes de Démonstration](#7-authentification--comptes-de-démonstration)
8. [Guide des Modules Fonctionnels](#8-guide-des-modules-fonctionnels)
   - [Module 1 : Authentification & Sécurité](#module-1--authentification--sécurité)
   - [Module 2 : Liste des Élèves, Filtrage & Pagination](#module-2--liste-des-élèves-filtrage--pagination)
   - [Module 3 : Inscription Multi-Étapes & Pièces Justificatives](#module-3--inscription-multi-étapes--pièces-justificatives)
   - [Module 4 : Saisie des Notes & Calcul des Moyennes](#module-4--saisie-des-notes--calcul-des-moyennes)
9. [Documentation Technique](#9-documentation-technique)

---

## 1. Fonctionnalités Clés

- **Authentification & Contrôle d'Accès** : Connexion sécurisée avec alias d'identifiants, gestion des sessions persistantes et isolation des profils (`GROUP_ADMIN`, `ADMIN_ETABLISSEMENT`, `DIRECTION`).
- **Gestion Pédagogique Globale (CI à Terminale)** : Prise en charge des 3 cycles scolaires sénégalais (Élémentaire, Moyen, Secondaire) avec 20 classes actives et techniques.
- **Processus d'Inscription Multi-Étapes (4 Steps)** :
  - *Étape 1 : Identité de l'élève & Affectation scolaire* (Établissement, Niveau, Classe).
  - *Étape 2 : Responsable légal* (Nom, Téléphone normalisé, Email, Adresse, Bourse).
  - *Étape 3 : Pièces justificatives* (Gestion documentaire intelligente par cycle, retour visuel instantané pur CSS sans rechargement).
  - *Étape 4 : Fiche de synthèse & Validation finale* (Création atomique en base avec transaction PDO).
- **Module de Gestion des Notes & Évaluations** :
  - Sélection dynamique de la classe, de la période et chargement automatique des matières associées.
  - Saisie intuitive des notes sur 20 avec prise en compte des coefficients respectifs.
  - Calculs automatiques des moyennes pondérées par élève et enregistrement transactionnel.
- **Filtrage Dynamique & Pagination Avancée** :
  - Recherche multi-critères combinée (recherche textuelle, filtrage par classe, par statut d'inscription et par année scolaire).
  - Sélecteur dynamique du nombre d'éléments par page (`3`, `5`, `10`, etc.) préservant l'état des filtres via requêtes HTTP `GET`.
- **Architecture Zéro JavaScript (0% JS)** : Toutes les interactions, bascules dynamiques, formulaires et validations fonctionnent intégralement en HTML5/CSS3 natif et PHP 8.2+.

---

## 2. Stack Technique & Contraintes

| Composant | Technologie / Standard | Rôle dans l'application |
| :--- | :--- | :--- |
| **Langage Serveur** | **PHP 8.2+** (Typage strict `declare(strict_types=1)`) | Logique métier, contrôleurs, hydratation, sécurité |
| **Base de Données** | **PostgreSQL 16** | Stockage relationnel, contraintes d'intégrité, séquences |
| **Architecture** | **MVC (Modèle - Vue - Contrôleur)** | Séparation stricte des responsabilités |
| **Autoloading** | **Composer (PSR-4)** (`"App\\": "src/"`) | Chargement automatique optimisé des classes |
| **Moteur CSS** | **Tailwind CSS 3.4** | Design pixel-perfect, typographie Plus Jakarta Sans |
| **JavaScript** | **0% (Strictement aucun script)** | Performance maximale, accessibilité, sécurité renforcée |
| **Code Source** | **0 commentaire** | Lisibilité absolue et auto-documentée par le typage |

---

## 3. Architecture Logicielle & Design Patterns

L'application repose sur les principes de conception logicielle **SOLID** et plusieurs patrons de conception (*Design Patterns*) reconnus :

```
                        [ Navigateur Client (HTTP GET / POST) ]
                                         │
                                         ▼
                            [ public/index.php ]
                                         │ (Point d'Entrée Unique)
                                         ▼
                             [ App\Core\Router ]
                                         │ (Dispatching d'Action)
                 ┌───────────────────────┴───────────────────────┐
                 ▼                                               ▼
   [ App\Controller\AuthController ]              [ App\Controller\EtablissementController ]
   [ App\Controller\NoteController ]
                 │                                               │
                 ├───────────────────────┬───────────────────────┤
                 ▼                       ▼                       ▼
      [ App\Repository\* ]        [ App\Validator\* ]      [ App\Dto\View\* ]
                 │                [   App\Rule\*    ]            │
                 ▼                                               ▼
      [ App\Entity\* ]                                [ src/views/*.php ]
                 │                                       (Rendu HTML)
                 ▼
      [ PostgreSQL Database ]
```

### Design Patterns Implémentés :
1. **Front Controller (`public/index.php`)** : Point d'entrée unique interceptant l'ensemble des requêtes HTTP.
2. **Singleton Pattern (`App\Core\Database` & `App\Core\SessionManager`)** : Instance unique de connexion PDO et gestionnaire de session centralisé.
3. **Static Factory / Hydrator Pattern (`toEntity`)** : Méthodes statiques d'hydratation transformant les enregistrements PDO bruts en graphes d'objets métier typés.
4. **Repository Pattern (`App\Repository\*`)** : Isolation complète de la couche d'accès aux données (requêtes SQL paramétrées).
5. **View DTO Pattern (`App\Dto\View\*`)** : Découplage total entre le contrôleur et la vue par l'encapsulation de l'état d'affichage dans des objets de transfert immuables (`readonly`).
6. **Strategy / Specification Pattern (`App\Rule\*`)** : Encapsulation de chaque règle de validation dans une classe atomique implémentant `RuleInterface`.
7. **Service Helper Pattern (`App\Service\DocumentRequirementHelper`)** : Centralisation des règles institutionnelles d'exemption documentaire par cycle scolaire.

---

## 4. Schéma de la Base de Données (PostgreSQL)

La base de données relationnelle est composée de **15 tables** hautement normalisées :

```
┌─────────────────┐       ┌─────────────────┐       ┌─────────────────┐
│  etablissements │──────<│     classes     │>──────│   utilisateurs  │
└─────────────────┘       └─────────────────┘       └─────────────────┘
                                   │                         │
                                   │                         ▼
                                   │                 ┌─────────────────┐
                                   │                 │      roles      │
                                   │                 └─────────────────┘
                                   ▼
┌─────────────────┐       ┌─────────────────┐       ┌─────────────────┐
│     eleves      │──────<│   inscriptions  │>──────│ anneescolaires  │
└─────────────────┘       └─────────────────┘       └─────────────────┘
         │                         │                         │
         ▼                         ▼                         ▼
┌─────────────────┐       ┌─────────────────┐       ┌─────────────────┐
│    documents    │       │   evaluations   │>──────│    periodes     │
└─────────────────┘       └─────────────────┘       └─────────────────┘
                                   │
                                   ▼
┌─────────────────┐       ┌─────────────────┐
│ matiere_classes │>──────│    matieres     │
└─────────────────┘       └─────────────────┘
```

### Inventaire des Tables :
1. `etablissements` : Établissements scolaires du groupe (Primaire, CEM, Lycée).
2. `classes` : 20 classes structurées par niveau (CI, CP, CE1, CE2, CM1, CM2, 6ème, 5ème, 4ème, 3ème, 2nde, 1ère, Tle).
3. `anneescolaires` : Années scolaires et indicateur d'activité (`estactif IS TRUE`).
4. `roles` : Rôles du système (`GROUP_ADMIN`, `ADMIN_ETABLISSEMENT`, `DIRECTION`, `ENSEIGNANT`).
5. `utilisateurs` : Comptes d'utilisateurs avec hash de mot de passe sécurisé et liaisons d'établissements.
6. `responsables` : Parents et tuteurs légaux avec coordonnées normalisées.
7. `eleves` : Dossiers des élèves avec matricule unique auto-généré (`JE-26XXX`).
8. `inscriptions` : Inscriptions par élève, classe, année scolaire, statut et bourse.
9. `statuts` : Statuts officiels d'inscription (`INSCRIT`, `NON AFFECTE`, `EN ATTENTE`).
10. `documents` : Pièces justificatives stockées sur disque avec liaison relationnelle.
11. `matieres` : Disciplines d'enseignement (Français, Mathématiques, Histoire-Géo, SVT, etc.).
12. `periodes` : Découpage pédagogique temporel (Semestre 1, Semestre 2).
13. `matiere_classes` : Grille des coefficients et volumes horaires par classe et matière.
14. `evaluations` : Notes individuelles sur 20 par élève, matière, période et année.
15. `transferts` & `type_transferts` : Suivi des transferts inter-établissements.

---

## 5. Structure du Projet

```text
GestionEtablissement/
├── database/
│   └── schema.sql                  # Schéma DDL relationnel et jeu de données initial
├── public/
│   ├── index.php                   # Point d'entrée HTTP unique (Front Controller)
│   └── uploads/
│       └── eleves/                 # Dossiers documentaires physiques par matricule élève
├── src/
│   ├── Controller/                 # Contrôleurs MVC
│   │   ├── AuthController.php      # Authentification et gestion de session
│   │   ├── EtablissementController.php # Inscriptions et gestion des élèves
│   │   └── NoteController.php      # Saisie et calcul des notes / évaluations
│   ├── Core/                       # Noyau technique de l'application
│   │   ├── Controller.php          # Contrôleur de base abstrait (renderView)
│   │   ├── Database.php            # Singleton de connexion PDO PostgreSQL
│   │   ├── Debug.php               # Utilitaire d'inspection POO (Debug::dd)
│   │   ├── Request.php             # Encapsulation des requêtes HTTP
│   │   ├── Router.php              # Routeur HTTP expressif (GET/POST)
│   │   └── SessionManager.php      # Gestionnaire de session encapsulé
│   ├── Dto/                        # Objets de Transfert de Données (DTOs)
│   │   ├── InscriptionFilter.php   # Paramètres assainis de recherche et pagination
│   │   ├── InscriptionStep1Dto.php # Données d'état civil et scolarité
│   │   ├── InscriptionStep2Dto.php # Données du responsable légal
│   │   ├── InscriptionStep3FilesDto.php # Fichiers téléversés
│   │   ├── SelectOptionDto.php     # Options de sélection standardisées
│   │   ├── StagedFilesDto.php      # Gestion des fichiers temporaires en session
│   │   └── View/                   # DTOs spécialisés de présentation
│   │       ├── DocumentItemViewDto.php
│   │       ├── ElevesIndexViewDto.php
│   │       ├── FormFieldViewDto.php
│   │       ├── InscriptionViewDto.php
│   │       ├── LoginViewDto.php
│   │       ├── NoteIndexViewDto.php
│   │       └── NoteItemViewDto.php
│   ├── Entity/                     # Entités Métier Typées
│   │   ├── Annescolaire.php
│   │   ├── Classe.php
│   │   ├── Document.php
│   │   ├── Eleve.php
│   │   ├── Etablissement.php
│   │   ├── Evaluation.php
│   │   ├── Inscription.php
│   │   ├── Matiere.php
│   │   ├── MatiereClasse.php
│   │   ├── Periode.php
│   │   ├── Responsable.php
│   │   ├── Role.php
│   │   ├── StatutInscription.php
│   │   └── Utilisateur.php
│   ├── Repository/                 # Couche d'Accès aux Données (SQL)
│   │   ├── AnneeRepository.php
│   │   ├── ClasseRepository.php
│   │   ├── DocumentRepository.php
│   │   ├── EleveRepository.php
│   │   ├── EtablissementRepository.php
│   │   ├── EvaluationRepository.php
│   │   ├── InscriptionRepository.php
│   │   ├── MatiereClasseRepository.php
│   │   ├── MatiereRepository.php
│   │   ├── PeriodeRepository.php
│   │   ├── ResponsableRepository.php
│   │   ├── StatutRepository.php
│   │   └── UtilisateurRepository.php
│   ├── Rule/                       # Moteur de Règles Atomiques de Validation
│   │   ├── AgeForNiveauRule.php
│   │   ├── AlphaRule.php
│   │   ├── DateFormatRule.php
│   │   ├── DocumentFileRule.php
│   │   ├── EmailRule.php
│   │   ├── ImageFileRule.php
│   │   ├── InListRule.php
│   │   ├── MinLengthRule.php
│   │   ├── NiveauForEtablissementRule.php
│   │   ├── PdfOrImageFileRule.php
│   │   ├── RequiredRule.php
│   │   ├── RuleInterface.php
│   │   └── TelephoneRule.php
│   ├── Service/                    # Services Métier & Utilitaires
│   │   ├── DocumentRequirementHelper.php # Matrice des pièces par cycle
│   │   └── FileUploadService.php   # Gestion physique des fichiers sur disque
│   ├── Validator/                  # Validateurs de Formulaires
│   │   └── InscriptionValidator.php
│   └── views/                      # Vues PHP / HTML5
│       ├── auth/
│       │   └── login.php
│       ├── eleves/
│       │   ├── index.php
│       │   ├── inscription.php
│       │   └── steps/              # Sous-vues modulaires par étape
│       │       ├── step_1_identite.php
│       │       ├── step_2_responsable.php
│       │       ├── step_3_justificatifs.php
│       │       └── step_4_validation.php
│       └── notes/
│           └── index.php
├── composer.json                   # Configuration PSR-4 de l'autoloader
├── DEVLOG.md                       # Journal de développement exhaustif
└── README.md                       # Documentation générale du projet
```

---

## 6. Guide d'Installation & Déploiement

### Prérequis Système :
- **PHP 8.2 ou supérieur** avec extensions : `pdo`, `pdo_pgsql`, `fileinfo`, `mbstring`.
- **PostgreSQL 14 ou supérieur** (testé sur PostgreSQL 16).
- **Composer** (gestionnaire de dépendances PHP).

### Étape 1 : Cloner le Répertoire
```bash
git clone https://github.com/votre-compte/Gestion-Notes-POO.git
cd Gestion-Notes-POO
```

### Étape 2 : Installer les Dépendances & Générer l'Autoloader PSR-4
```bash
composer dump-autoload -o
```

### Étape 3 : Créer et Initialiser la Base de Données PostgreSQL
Connectez-vous à votre serveur PostgreSQL et créez la base de données :
```sql
CREATE DATABASE gestions_notes_poo;
```
Importez le schéma complet et le jeu de données initial :
```bash
psql -U postgres -d gestions_notes_poo -f database/schema.sql
```

### Étape 4 : Lancer le Serveur Web de Développement
```bash
php -S 127.0.0.1:8000 -t public/
```
L'application est immédiatement accessible à l'adresse : **`http://127.0.0.1:8000`**

---

## 7. Authentification & Comptes de Démonstration

L'application intègre un profil de démonstration préconfiguré :

| Rôle | Nom de l'utilisateur | Identifiant / Alias autorisés | Mot de passe | Permissions |
| :--- | :--- | :--- | :--- | :--- |
| **Group Admin** | **Mamadou Ba** | `mba@alamal.sn` / `groupadmin@alamal.sn` / `groupadmin` / `admin` | `password` | Superviseur tous établissements, inscriptions et saisie des notes |

---

## 8. Guide des Modules Fonctionnels

### Module 1 : Authentification & Sécurité (`/login`)
- Interface de connexion intuitive mettant en avant le profil Administrateur de Groupe.
- Contrôle strict des informations d'authentification et initialisation de la session sécurisée `SessionManager`.

### Module 2 : Liste des Élèves, Filtrage & Pagination (`/eleves`)
- Visualisation instantanée de l'ensemble des élèves inscrits.
- Moteur de recherche textuel (nom, prénom, matricule) et filtres combinés par classe et statut.
- Sélecteur dynamique d'éléments par page (`3`, `5`, `10` éléments) avec calcul en temps réel des pages et conservation de l'URL d'état.

### Module 3 : Inscription Multi-Étapes & Pièces Justificatives (`/eleves/nouveau`)
- **Matrice des Pièces Justificatives par Cycle Scolaire** :
  - **Début de Cycle (`CI`, `6ème`, `Seconde`)** : *Extrait de naissance*, *Certificat médical* et *Photos d'identité* sont obligatoires (Badge `Manquant`, statut `À fournir plus tard`). Le document *Anciens bulletins* est désactivé (`Non applicable`).
  - **En cours de Cycle (`CP` à `CM2`, `5ème` à `3ème`, `Première`, `Terminale`)** : *Anciens bulletins* est requis (Badge `Manquant`). Les autres pièces sont désactivées (`Non applicable` car déjà fournies à l'entrée du cycle).
- **Retour Visuel Instantané Pur CSS** :
  - Dès que l'utilisateur sélectionne un document dans son explorateur de fichiers, le badge bascule instantanément en vert **« Sélectionné »** et le bouton devient **« Changer de fichier »** sans rechargement de page et sans JavaScript.
- **Stockage Physique par Dossier Élève** :
  - À la validation finale, les pièces sont stockées dans `public/uploads/eleves/{MATRICULE}/` et référencées dans la table `documents`.

### Module 4 : Saisie des Notes & Calcul des Moyennes (`/notes`)
- Sélection de la classe et de la période (Semestre 1 / Semestre 2).
- Chargement dynamique des matières enseignées et de leurs coefficients respectifs depuis la base de données.
- Saisie des notes sur 20 pour chaque élève et calcul automatique de la moyenne générale pondérée.

---

## 9. Documentation Technique

Pour une étude détaillée de l'architecture, du code source, des modèles mathématiques et des choix de conception, consultez l'ouvrage technique complet au format LaTeX :
- **[`documentation_technique.tex`](./documentation_technique.tex)** : Livre technique de 40+ pages couvrant les 11 chapitres d'ingénierie logicielle du projet.
- **[`DEVLOG.md`](./DEVLOG.md)** : Journal de bord chronologique détaillant chaque étape de développement.
