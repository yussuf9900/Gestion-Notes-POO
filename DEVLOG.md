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
  - `tuteurs` : fiches des tuteurs des élèves.
  - `classes` : Gestion des classes d'élèves.
  - `eleves` : Fiches des élèves avec matricules uniques.
  - `inscriptions` : Association élèves, classes et années scolaires.
  - `transfert` : Gestion des transferts entrants/sortants.
  - `statut_eleves` : Statuts d'inscription (`Inscrit`, `Non affecté`, `En attente`).
  - `type_transfert` : le type de transfert effectuer (entrants/sortants).
  - `etablissement` : fiches des etablissements du groupe scolaire.



#### 2. Implémentation des Entités (`src/models/Entity/`)
Création et structuration des classes Entity sous le namespace `App\Model\Entity` avec typage strict, constructeurs et propriétés publiques :
- `AnneesScolaires.php`
- `Roles.php`
- `Utilisateurs.php`
- `Classes.php`
- `Eleves.php`
- `Inscriptions.php`
- `Transferts.php`
- `StatutEleves.php`
- `tuteurs.php`
- `etablissement.php`
- `type_transfert.php`

---

#### Step 1.2 (10h00 - 11h00) : Mise à jour des Entités & Gestion des Clés Étrangères en Relations d'Objets
### Tâches réalisées
- Refactorisation des entités pour substituer les identifiants scalaires de clés étrangères (`*_id: ?int`) par des relations d'objets typés (`Role: ?Roles`, `Eleve: ?Eleves`, `Classe: ?Classes`, `AnneeScolaire: ?AnneesScolaires`, `StatutEleve: ?StatutEleves`, `TypeTransfert: ?TypeTransferts`, `Inscription: ?Inscriptions`).
- Ajout de l'ensemble des accesseurs (getters) et mutateurs (setters) sur chaque entité.
- Prise en charge de l'instanciation fluide d'objets de clé étrangère avec uniquement leur `id` (ex: `new Roles(1)`, `new Eleves(id: 10)`).
- Ajout des entités manquantes : `Etablissements.php`, `TypeTransferts.php` et `Reinscriptions.php`.

---
## Date : 18 Août 2026
#### Step 1.3 (9h00 - 10h30) : Intégration de Composer & Autoloading PSR-4
### Tâches réalisées
- Création du fichier de configuration `composer.json` avec la directive PSR-4 : `"App\\": "src/"`.
- Création du fichier `.gitignore` excluant le dossier `vendor/` et fichiers temporaires.
- Restructuration des dossiers de l'application en PascalCase pour correspondre strictement aux namespaces sous Linux :
  - `src/Model/Entity/` (`App\Model\Entity`)
  - `src/Model/Repository/` (`App\Model\Repository`)
  - `src/Controller/` (`App\Controller`)
  - `src/Core/` (`App\Core`)
  - `src/Service/` (`App\Service`)
- Génération de l'autoloader optimisé avec `composer dump-autoload -o`.
- Mise à jour du point d'entrée `public/index.php` avec `require_once __DIR__ . '/../vendor/autoload.php';`.
- Suppression définitive de tout `require_once` manuel pour les classes de l'application.

#### Step 1.4  : Implémentation du Router, Singleton Database et Entité Tuteurs
### Tâches réalisées
- Création de `src/Core/Database.php` : Gestionnaire de connexion PDO basé sur le patron de conception **Singleton** (connexion unique, mode exception `ERRMODE_EXCEPTION`, fetch associatif).
- Création de `src/Core/Router.php` : Routeur HTTP léger et expressif gérant les méthodes `GET` et `POST` via des closures ou des contrôleurs `[Controller::class, 'action']`.
- Création de `src/Model/Entity/Tuteurs.php` : Entité représentant les tuteurs des élèves (`id`, `nom_complet`, `telephone`).
- Mise à jour de `src/Model/Entity/Eleves.php` : Intégration de la relation d'objet `$tuteur: ?Tuteurs` avec getters et setters.
- Mise à jour du point d'entrée `public/index.php` avec les premières routes déclarées via le Router.
- Confirmation du modèle d'inscriptions unifié (sans entité redondante `Reinscriptions`).

#### Step 1.5 : Classe Debug et Couche Repositories Statiques
### Tâches réalisées
- Finalisation de `src/Core/Debug.php` avec les méthodes `dump()` et `dd()` (Dump and Die) et détection intelligente de l'environnement (CLI / Web) avec localisation de la ligne d'appel.
- Ajout des fonctions d'aide globales `dump()` et `dd()` dans `src/Core/Helpers.php` et configuration de l'autoload Composer (`files`).
- Création de la classe abstraite `src/Model/Repository/BaseRepository.php` encapsulant l'accès statique à `Database::getInstance()`.
- Implémentation complète de l'ensemble des Repositories avec méthodes **100% statiques** (`findAll`, `findById`, `create`, `update`, `delete`, requêtes spécialisées et hydratation d'entités avec relations d'objets) :
  - `RoleRepository.php`
  - `EtablissementRepository.php`
  - `TuteurRepository.php`
  - `StatutEleveRepository.php`
  - `TypeTransfertRepository.php`
  - `AnneeScolaireRepository.php`
  - `ClasseRepository.php`
  - `UtilisateurRepository.php`
  - `EleveRepository.php`
  - `InscriptionRepository.php`
  - `TransfertRepository.php`
- Régénération de l'autoloader Composer (`composer dump-autoload -o`).

---

###  Concepts POO Utilisés et Explications

#### 1. Classes et Objets (Classes & Instanciation)
- **Définition** : Une **classe** est un modèle (moule / blueprint) qui définit la structure, l'état et le comportement d'un concept métier. Un **objet** est une instance concrète de cette classe créée en mémoire avec le mot-clé `new`.
- **Dans le projet** : Chaque table de la base de données est représentée par une classe Entity (`Eleves`, `Classes`, `Utilisateurs`, `Tuteurs`, etc.) permettant de manipuler des objets plutôt que de simples tableaux associatifs.

#### 2. Patron de Conception Singleton (Singleton Pattern)
- **Définition** : Patron de conception créationnel garantissant qu'une classe ne possède qu'une et une seule instance active tout au long du cycle de vie de l'application, et fournissant un point d'accès global à cette instance.
- **Dans le projet** : La classe `App\Core\Database` utilise un constructeur privé `private function __construct() {}` et une méthode statique `getInstance(): PDO` pour éviter d'ouvrir de multiples connexions concurrentes vers PostgreSQL / MySQL.

#### 3. Routage HTTP et Dispatch (Front Controller & Routing)
- **Définition** : Mécanisme qui intercepte l'URL et la méthode HTTP de la requête cliente afin de déléguer le traitement à l'action appropriée (fonction anonyme ou méthode de contrôleur).
- **Dans le projet** : La classe `App\Core\Router` enregistre les routes et les exécute de manière découplée et lisible.

#### 4. Association et Relations entre Objets (Object Relationships / Composition)
- **Définition** : En POO, une association permet à une classe de référencer une autre classe en tant qu'attribut (au lieu d'un simple identifiant primitif entier).
- **Dans le projet** : L'entité `Eleves` référence désormais à la fois son rôle (`$role: ?Roles`) et son tuteur légal (`$tuteur: ?Tuteurs`). Lors de la persistance ou de la lecture partielle, l'objet associé peut être simplement initialisé avec son identifiant (`new Tuteurs(id: $tuteurId)`).

#### 5. Espaces de noms (Namespaces) et Auto-chargement (PSR-4)
- **Définition** : La norme **PSR-4** définit une correspondance directe entre l'espace de noms d'une classe (`App\Model\Entity\Eleves`, `App\Core\Database`) et le chemin physique du fichier sur le système de fichiers (`src/Model/Entity/Eleves.php`, `src/Core/Database.php`).
- **Dans le projet** : Grâce à Composer (`vendor/autoload.php`), PHP résout et charge automatiquement les classes à la volée dès qu'elles sont instanciées ou référencées via `use App\...`, sans aucun `require_once` manuel.

#### 6. Propriétés / Attributs (Attributes / Properties)
- **Définition** : Ce sont les variables déclarées à l'intérieur d'une classe qui représentent les données ou l'état d'un objet.
- **Dans le projet** : Chaque colonne SQL correspond à une propriété de l'entité (ex: `$matricule`, `$nom`, `$email`, `$nom_complet`, `$telephone`).

#### 7. Encapsulation & Accesseurs / Mutateurs (Getters & Setters)
- **Définition** : L'encapsulation protège l'état interne d'un objet et offre un accès contrôlé à travers des méthodes publiques `get*()` et `set*()`.
- **Dans le projet** : Toutes les entités disposent de getters et de setters pour manipuler les données de façon standardisée.

#### 8. Visibilité et Modificateurs d'accès (`public`, `private`, `protected`)
- **Définition** : Contrôle la portée et l'accessibilité des membres (propriétés et méthodes) d'une classe :
  - `public` : Accessible partout (depuis l'intérieur de la classe, les instances externes, les contrôleurs, les vues, etc.).
  - `private` : Accessible uniquement à l'intérieur de la classe qui l'a déclarée.
  - `protected` : Accessible au sein de la classe et de ses classes dérivées (héritage).
- **Dans le projet** : Les propriétés sont accessibles tout en fournissant des méthodes d'accès conformes aux conventions POO.

#### 9. Méthode Constructeur (`__construct`)
- **Définition** : Méthode magique appelée automatiquement lors de la création d'un objet (`new NomClasse(...)`). Elle sert à initialiser les propriétés de l'objet à sa naissance.
- **Dans le projet** : Chaque entité possède un constructeur avec des paramètres optionnels et des valeurs par défaut (`null`), permettant d'instancier des objets vides, complets ou pré-remplis avec des objets de clé étrangère contenant seulement leur `id`.

#### 10. Typage Fort et Nullabilité (Type Hinting & Nullable Types)
- **Définition** : Spécification explicite du type attendu pour les propriétés et les paramètres de méthodes (`int`, `string`, `bool`, `DateTime`, ou un type d'entité comme `?Roles`, `?Tuteurs`). Le préfixe `?` indique que la valeur peut être du type spécifié ou `null`.
- **Dans le projet** : Garantit la cohérence et l'intégrité des données avant leur traitement.

#### 11. Séparation des Responsabilités (Architecture MVC & POO)
- **Définition** : Principe fondamental de conception orientée objet où chaque composant a un rôle unique et bien délimité (Single Responsibility Principle).
- **Dans le projet** :
  - **Entity** : Représentation pure des données métier.
  - **Core (Database / Router)** : Infrastructure technique réutilisable.
  - **Repository** : Responsable des interactions avec la base de données (requêtes SQL / persistance).
  - **Service** : Logique métier complexe et règles de gestion.
  - **Controller** : Réception des requêtes, orchestration et transmission aux vues.

---



