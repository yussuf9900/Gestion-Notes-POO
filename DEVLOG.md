# Journal de Développement (DEVLOG) - Gestion de Notes POO

## Date : 17 Août 2026

### Objectif du projet
Développement d'une application de **Gestion de Notes** en **PHP Orienté Objet (POO)** suivant l'architecture MVC (Modèle - Vue - Contrôleur).

---

#### Step 1.1 (9h00 - 10h00) : Structure de la Base de Données &  Implémentation des Entités 
### Tâches réalisées

#### 1. Structure de la Base de Données (`database/schema.sql`)
- Analyse du schéma relationnel :
  - `annees_scolaires` : Gestion des années scolaires et statuts actifs.
  - `roles` : Gestion des rôles des utilisateurs (`ADMIN`, `ENSEIGNANT`, etc.).
  - `utilisateurs` : Gestion des comptes utilisateurs et de l'authentification.
  - `classes` : Gestion des classes d'élèves.
  - `eleves` : Fiches des élèves avec matricules uniques.
  - `inscriptions` : Association élèves, classes et années scolaires.
  - `reinscription` : Historique et réinscriptions annuelles.
  - `transfert` : Gestion des transferts entrants/sortants.
  - `statut_eleves` : Statuts d'inscription (`Inscrit`, `Non affecté`, `En attente`).

#### 2. Implémentation des Entités (`src/models/Entity/`)
Création et structuration des classes Entity sous le namespace `App\Model\Entity` avec typage strict, constructeurs et propriétés publiques :
- `AnneesScolaires.php`
- `Roles.php`
- `Utilisateurs.php`
- `Classes.php`
- `Eleves.php`
- `Inscriptions.php`
- `Reinscriptions.php`
- `Transferts.php`
- `StatutEleves.php`

---

### 🧠 Concepts POO Utilisés et Explications

#### 1. Classes et Objets (Classes & Instanciation)
- **Définition** : Une **classe** est un modèle (moule / blueprint) qui définit la structure, l'état et le comportement d'un concept métier. Un **objet** est une instance concrète de cette classe créée en mémoire avec le mot-clé `new`.
- **Dans le projet** : Chaque table de la base de données est représentée par une classe Entity (`Eleves`, `Classes`, `Utilisateurs`, etc.) permettant de manipuler des objets plutôt que de simples tableaux associatifs.

#### 2. Propriétés / Attributs (Attributes / Properties)
- **Définition** : Ce sont les variables déclarées à l'intérieur d'une classe qui représentent les données ou l'état d'un objet.
- **Dans le projet** : Chaque colonne SQL correspond à une propriété de l'entité (ex: `$matricule`, `$nom`, `$email`, `$date_inscription`).

#### 3. Visibilité et Modificateurs d'accès (`public`, `private`, `protected`)
- **Définition** : Contrôle la portée et l'accessibilité des membres (propriétés et méthodes) d'une classe :
  - `public` : Accessible partout (depuis l'intérieur de la classe, les instances externes, les contrôleurs, les vues, etc.).
  - `private` : Accessible uniquement à l'intérieur de la classe qui l'a déclarée.
  - `protected` : Accessible au sein de la classe et de ses classes dérivées (héritage).
- **Dans le projet** : Les attributs des entités sont déclarés en **`public`** afin de faciliter la manipulation directe des propriétés des objets (Data Transfer Object / Entités de transfert de données).

#### 4. Méthode Constructeur (`__construct`)
- **Définition** : Méthode magique appelée automatiquement lors de la création d'un objet (`new NomClasse(...)`). Elle sert à initialiser les propriétés de l'objet à sa naissance.
- **Dans le projet** : Chaque entité possède un constructeur avec des paramètres optionnels et des valeurs par défaut (`null` ou valeurs par défaut), permettant d'instancier des objets vides ou pré-remplis (hydratation).

#### 5. Typage Fort et Nullabilité (Type Hinting & Nullable Types)
- **Définition** : Spécification explicite du type attendu pour les propriétés et les paramètres de méthodes (`int`, `string`, `bool`, `DateTime`). Le préfixe `?` indique que la valeur peut être du type spécifié ou `null`.
- **Dans le projet** : Garantit la cohérence et l'intégrité des données avant leur traitement (ex: `public ?string $nom;`, `public ?DateTime $date_inscription;`).

#### 6. Espaces de noms (Namespaces) et Auto-chargement (PSR-4)
- **Définition** : Système d'organisation logique et hiérarchique évitant les collisions de noms de classes entre modules et bibliothèques.
- **Dans le projet** : Les entités sont organisées sous le namespace `App\Model\Entity` et utilisent `use DateTime;` pour importer les classes globales de PHP.

#### 7. Séparation des Responsabilités (Architecture MVC & POO)
- **Définition** : Principe fondamental de conception orientée objet où chaque composant a un rôle unique et bien délimité (Single Responsibility Principle).
- **Dans le projet** :
  - **Entity** : Représentation pure des données métier.
  - **Repository** : Responsable des interactions avec la base de données (requêtes SQL / persistance).
  - **Service** : Logique métier complexe et règles de gestion.
  - **Controller** : Réception des requêtes, orchestration et transmission aux vues.

---
