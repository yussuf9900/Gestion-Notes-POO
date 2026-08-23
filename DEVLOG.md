# Journal de Développement (DEVLOG) - Gestion de Notes POO

## Date : 17 Août 2026

### Objectif du projet
Développement d'une application de **Gestion de Notes** en **PHP Orienté Objet (POO)** suivant l'architecture MVC (Modèle - Vue - Contrôleur).

---

#### Step 1.1 (9h00 - 10h00) : Structure de la Base de Données &  Implémentation des Entités 
### Tâches réalisées

#### 1. Structure de la Base de Données (`database/schema.sql`)
- Analyse du schéma relationnel initial :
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

---

#### Step 1.2 (10h00 - 11h00) : Mise à jour des Entités & Gestion des Clés Étrangères en Relations d'Objets
### Tâches réalisées
- Première refactorisation des entités pour substituer les identifiants scalaires de clés étrangères par des relations d'objets typés.
- Ajout de l'ensemble des accesseurs (getters) et mutateurs (setters) sur chaque entité.

---
## Date : 18 Août 2026
#### Step 1.3 (9h00 - 17h00) : Intégration de Composer & Autoloading PSR-4
### Tâches réalisées
- Configuration de `composer.json` avec la directive PSR-4 : `"App\\": "src/"`.
- Configuration du fichier `.gitignore` excluant le dossier `vendor/` et fichiers temporaires.
- Restructuration des dossiers de l'application en PascalCase pour correspondre strictement aux namespaces sous Linux :
  - `src/Entity/` (`App\Entity`)
  - `src/Repository/` (`App\Repository`)
  - `src/Controller/` (`App\Controller`)
  - `src/Core/` (`App\Core`)
- Génération de l'autoloader optimisé avec `composer dump-autoload -o`.
- Configuration du point d'entrée `public/index.php` avec `require_once __DIR__ . '/../vendor/autoload.php';`.

#### Step 1.4 : Implémentation du Noyau Technique (Core)
### Tâches réalisées
- Création de `src/Core/Database.php` : Gestionnaire de connexion PDO basé sur le patron de conception **Singleton** (gestion automatique multi-ports 5433/5432, variables d'environnement, repli socket UNIX, et helpers d'exécution `query`, `executeQuery`, `executeUpdate`, `getAllData`).
- Création de `src/Core/Router.php` : Routeur HTTP léger et expressif gérant la correspondance URL / Contrôleur (`App\Controller\EleveController`).
- Création de `src/Core/SessionManager.php` : Singleton de gestion de session PHP encapsulé (`getData`, `saveData`, `hasKey`, `currentUser`, `isConnected`, `removeData`, `destroy`).
- Création de `src/Core/Debug.php` avec la méthode statique `Debug::dd()`.

#### Step 1.5 : Refactorisation Complète et Alignement sur la Version de Référence V2
### Tâches réalisées
- **Schéma SQL (`database/schema.sql`)** :
  - Restructuration propre en 10 tables avec clés primaires `SERIAL`, contraintes `REFERENCES ... ON DELETE CASCADE / SET NULL`, contrainte `CHECK` pour les statuts d'inscription (`EN ATTENTE`, `INSCRIT`, `NON AFFECTE`), et injection des jeux de données de test.
- **Entités (`src/Entity/`)** :
  - Adoption de la nomenclature standard au singulier sous le namespace `App\Entity` :
    - `Annescolaire.php`
    - `Classe.php`
    - `Eleve.php`
    - `Etablissement.php`
    - `Inscription.php`
    - `Responsable.php`
    - `Role.php`
    - `StatutInscription.php` (Backed Enum PHP 8.1+) & `StatutIncription.php`
    - `StatutTransfert.php`
    - `Transfert.php`
    - `Utilisateur.php`
  - Propriétés privées avec getters/setters stricts.
  - Implémentation systématique de la méthode statique d'hydratation `toEntity(\stdClass $obj): self` permettant de mapper les résultats d'objets PDO vers les graphes d'objets métier typés.
- **Repository (`src/Repository/InscriptionRepository.php`)** :
  - Implémentation de la méthode `getAllInscriptionsAndEleves(int $idAnnee): array` avec requête multi-jointures SQL et hydratation récursive des objets (`Inscription`, `Eleve`, `Responsable`, `Classe`, `Etablissement`, `Annescolaire`, `Utilisateur`, `Role`, `StatutInscription`).
- **Contrôleur (`src/Controller/EleveController.php`)** :
  - Récupération du paramètre d'année scolaire et exécution de l'action avec affichage d'inspection POO (`Debug::dd()`).
- **Point d'Entrée (`public/index.php`)** :
  - Routage automatique et exécution du dispatch MVC.
- **Optimisation Autoload** :
  - Exécution réussie de `composer dump-autoload -o`.

#### Step 1.6 : Réalisation de la Vue "Élèves & Inscriptions" Conforme à la Maquette
### Tâches réalisées
- **Alignement des données PostgreSQL (`database/schema.sql`)** :
  - Insertion des 5 élèves exactement identiques à la maquette (`Awa Fall`, `Mariama Ba`, `Cheikh Tidiane`, `Mouhamed Diop`, `Aïssatou Ndiaye`), leurs matricules, dates de naissance, responsables, et statuts (`INSCRIT`, `NON AFFECTE`, `EN ATTENTE`).
  - Ajout de la propriété et colonne `niveau` dans l'entité `Classe` (`src/Entity/Classe.php`).
- **Mise à jour du Repository (`src/Repository/InscriptionRepository.php`)** :
  - Ajout de la sélection du niveau de classe `c.niveau AS niveauclasse`, tri par ID croissant (`ORDER BY i.id ASC`), et ajout de la méthode `getAnneeActive()`.
- **Mise à jour du Contrôleur (`src/Controller/EleveController.php`)** :
  - Transmission des données d'inscription et de l'année scolaire active à la vue HTML/PHP.
- **Création de la Vue (`src/views/eleves/index.php`)** :
  - Réalisation pixel-perfect avec Tailwind CSS et la typographie *Plus Jakarta Sans*.
  - En-tête avec nom de l'établissement *ÉCOLE PRIMAIRE AL AMAL*, badge de l'année scolaire *2026-2027*, et profil *Mariama Faye (Administrateur d'établissement)*.
  - Cartes d'action rapides (*Inscription*, *Réinscription*, *Transfert entrant*, *Transfert sortant*).
  - Barre de recherche en temps réel et filtres dynamiques (par classe et par statut).
  - Tableau interactif avec badges de statut colorés (*Inscrit*, *Non affecté*, *En attente*), initiales automatiques des élèves et fenêtres modales de détail et d'inscription.

#### Step 1.7 : Filtrage Dynamique en Base de Données, Pagination
### Tâches réalisées
- **Peuplement et Insertion de 10 nouveaux élèves (`database/schema.sql`)** :
  - Insertion de 10 nouveaux élèves (ID 6 à 15), 10 responsables légaux associés et 10 inscriptions (totalisant 15 élèves).
  - Peuplement officiel de la table `statuts` (`INSCRIT`, `NON AFFECTE`, `EN ATTENTE`).
  - Réalignement automatique des séquences PostgreSQL (`roles_id_seq`, `eleves_id_seq`, etc.).
- **Nouveaux Repositories (`src/Repository/`)** :
  - `ClasseRepository.php` : Récupération dynamique de toutes les classes enregistrées en base de données (`ClasseRepository::getAll()`).
  - `StatutRepository.php` : Récupération dynamique de tous les statuts autorisés depuis la table `statuts` (`StatutRepository::getAll()`).
- **Évolution de `InscriptionRepository.php`** :
  - Implémentation de `countFiltered()` pour compter dynamiquement les enregistrements selon les critères combinés (`search`, `classe`, `statut`).
  - Implémentation de `getFiltered()` avec pagination sécurisée (`LIMIT :limit OFFSET :offset`).
- **Évolution du Contrôleur (`src/Controller/EleveController.php`)** :
  - Réception et assainissement des filtres `GET` (`search`, `classe`, `statut`, `page`).
  - Calcul dynamique de la pagination (5 élèves par page, calcul de `$totalPages`, `$startItem`, `$endItem`).
  - Transmission des options de filtres issues de la BDD et des données paginées à la vue.

---

### Concepts POO Utilisés et Explications


#### 1. Classes et Objets (Classes & Instanciation)
- **Définition** : Une **classe** est un modèle (moule / blueprint) qui définit la structure, l'état et le comportement d'un concept métier. Un **objet** est une instance concrète de cette classe créée en mémoire avec le mot-clé `new`.
- **Dans le projet** : Chaque table de la base de données est représentée par une classe Entity (`Eleve`, `Classe`, `Utilisateur`, `Responsable`, `Inscription`, etc.) permettant de manipuler des objets plutôt que de simples tableaux associatifs.

#### 2. Patron de Conception Singleton (Singleton Pattern)
- **Définition** : Patron de conception créationnel garantissant qu'une classe ne possède qu'une et une seule instance active tout au long du cycle de vie de l'application, et fournissant un point d'accès global à cette instance.
- **Dans le projet** :
  - `App\Core\Database` : Constructeur privé `private function __construct() {}` et méthode statique `getInstance(): \PDO` pour mutualiser la connexion PostgreSQL.
  - `App\Core\SessionManager` : Gestion centralisée et sécurisée de la session PHP.

#### 3. Routage HTTP et Dispatch (Front Controller & Routing)
- **Définition** : Mécanisme qui intercepte l'URI de la requête cliente afin d'instancier dynamiquement le contrôleur responsable et d'exécuter la méthode associée.
- **Dans le projet** : La classe `App\Core\Router` mappe la route `/` vers `App\Controller\EleveController@index`.

#### 4. Association, Composition et Relations d'Objets (Object Graph Composition)
- **Définition** : En POO, une association permet à une entité de référencer une autre instance d'objet en tant qu'attribut au lieu d'un simple entier scalaire.
- **Dans le projet** : L'entité `Inscription` encapsule un objet `Eleve`, un objet `Classe`, un objet `Annescolaire`, un objet `Utilisateur` et une énumération `StatutInscription`. L'élève lui-même encapsule son `Responsable` légal et sa date de naissance en tant qu'instance `\DateTime`.

#### 5. Méthodes d'Hydratation Statiques (Static Factory / Hydrator Pattern)
- **Définition** : Méthode statique (ex: `toEntity(\stdClass $obj): self`) responsable de convertir un résultat brut de base de données en une instance d'entité métier complètement typée et initialisée.
- **Dans le projet** : Chaque entité possède sa méthode `toEntity()`, ce qui permet au Repository de construire des graphes d'objets imbriqués de manière fluide et robuste.

#### 6. Énumérations Typées (Backed Enums PHP 8.1+)
- **Définition** : Type de données strict représentant un ensemble fini de valeurs constantes associées à une valeur scalaire (chaîne ou entier).
- **Dans le projet** : `App\Entity\StatutInscription` définit les statuts d'inscription autorisés (`EN ATTENTE`, `INSCRIT`, `NON AFFECTE`), empêchant tout état incohérent au niveau du code.

#### 7. Espaces de noms (Namespaces) et Auto-chargement (PSR-4)
- **Définition** : La norme **PSR-4** définit une correspondance directe entre l'espace de noms d'une classe (`App\Entity\Eleve`, `App\Core\Database`) et le chemin physique du fichier (`src/Entity/Eleve.php`, `src/Core/Database.php`).
- **Dans le projet** : Grâce à Composer (`vendor/autoload.php`), PHP charge automatiquement les classes à la volée dès qu'elles sont appelées.

#### 8. Encapsulation & Accesseurs / Mutateurs (Getters & Setters)
- **Définition** : Principe consistant à rendre les propriétés privées (`private`) et à fournir des méthodes d'accès contrôlées (`getId()`, `getNomComplet()`, `setNomComplet()`).
- **Dans le projet** : Toutes les entités respectent l'encapsulation avec propriétés privées et accesseurs typés.

#### 9. Séparation des Responsabilités (Architecture MVC & POO)
- **Définition** : Principe fondamental (Single Responsibility Principle) où chaque composant a un rôle unique et bien délimité.
- **Dans le projet** :
  - **Entity** : Structure et intégrité des données métier.
  - **Core** : Outils techniques réutilisables (Database, Router, SessionManager, Debug, Controller).
  - **Repository** : Requêtage SQL, persistance et hydratation d'objets.
  - **Controller** : Réception des paramètres, orchestration du flux et transmission à la vue.
  - **View** : Rendu de l'interface utilisateur sans logique métier.

---

#### Step 1.8 : Intégration du Contrôleur de Base Abstrait `renderView()` & Sélecteur Dynamique d'Éléments par Page
### Tâches réalisées
- **Création du Contrôleur de Base Abstrait (`src/Core/Controller.php`)** :
  - Implémentation de la classe abstraite `App\Core\Controller`.
  - Ajout de la méthode `protected function renderView(string $view, array $data = []): void` qui utilise `extract($data)` pour injecter les variables de manière sécurisée dans la portée de la vue PHP.
- **Refactorisation de `EleveController.php` (`src/Controller/EleveController.php`)** :
  - `EleveController` hérite désormais de `App\Core\Controller` (`extends Controller`).
  - Remplacement de l'inclusion manuelle de fichier par l'appel expressif et standardisé `$this->renderView('eleves/index', [...])`.
- **Amélioration du DTO `InscriptionFilter.php` (`src/Dto/InscriptionFilter.php`)** :
  - Correction de l'extraction du paramètre `annee` dans `fromRequest()`.
  - Prise en charge native et sécurisée de `perPage` et `per_page`.
- **Sélecteur Dynamique du Nombre d'Éléments par Page (`src/views/eleves/index.php`)** :
  - Remplacement de la valeur statique `5` dans `(Affichage de 1 à 5 sur 15 élève(s))` par un formulaire natif avec sélecteur `<select name="perPage">` (options `3`, `5`, `10`) et bouton de validation explicite `<button type="submit">OK</button>`, sans aucun JavaScript (`onchange`).
  - Préservation transparente de tous les critères de recherche et filtres actifs (`search`, `classe`, `statut`, `annee`) sous forme de champs masqués (`<input type="hidden">`).
  - Mise à jour du helper d'URL `$buildPageUrl` et du formulaire principal de filtrage pour conserver la valeur choisie de `perPage`.

---

#### 10. Héritage et Classe Abstraite (Abstract Base Controller Pattern)
- **Définition** : L'**héritage** (`extends`) permet à une classe enfant de réutiliser et d'étendre les comportements définis dans une classe parente. Une **classe abstraite** (`abstract class`) sert de contrat et de socle commun sans pouvoir être instanciée directement.
- **Dans le projet** : `App\Core\Controller` centralise la méthode `renderView()` pour tous les futurs contrôleurs de l'application, garantissant une uniformité totale du moteur de rendu MVC.

---

## Date : 20 Août 2026

#### Step 1.9 : Module d'Inscription Multi-étapes (100% PHP/HTML/CSS sans JS), Validateur & Gestion Documentaire par Dossier Élève

### Tâches réalisées

1. **Évolution du Schéma de la Base de Données (`database/schema.sql`)** :
   - Mise à jour de la table `eleves` : ajout des colonnes `prenom`, `nom`, `sexe`, `lieu_naissance`, `photo`.
   - Mise à jour de la table `responsables` : ajout des colonnes `email`, `bourse`.
   - Création de la table `documents` : stockage des pièces justificatives avec clés étrangères (`id_eleve`), types (`extrait_naissance`, `certificat_medical`, `anciens_bulletins`, `photos_identite`), noms originaux et chemins d'accès web relatifs.
   - Insertion de l'établissement `CEM Al Amal` et des classes correspondantes (`6ème A`, `6ème B`, `5ème A`, `Non affecté`).

2. **Création du Validateur Métier (`src/Validator/InscriptionValidator.php`)** :
   - Validation stricte des données étape par étape (`validateStep1`, `validateStep2`, `validateStep3`).
   - Contrôle des formats : dates de naissance avec âges réalistes, numéros de téléphones sénégalais (`+221 7X XXX XX XX`, `7X XXX XX XX`), adresses email RFC.
   - Contrôle des pièces jointes : types MIME réels (`finfo`), extensions autorisées (`.pdf`, `.jpg`, `.jpeg`, `.png`), taille maximale (5 Mo par fichier).
   - Mode non-bloquant pour les documents manquants marqués comme « À fournir plus tard ».

3. **Création du Service Documentaire (`src/Service/FileUploadService.php`)** :
   - Organisation du stockage physique : création automatique d'un dossier dédié pour chaque élève `public/uploads/eleves/{matricule}/` (ex: `public/uploads/eleves/JE-26023/`).
   - Gestion du staging temporaire de session et persistance sécurisée des pièces avec mise à jour des liaisons en base de données.

4. **Évolution des Entités et Repositories POO** :
   - `App\Entity\Eleve` : intégration des nouvelles propriétés et méthode `getInitiales()`.
   - `App\Entity\Responsable` : intégration de l'email et de la bourse.
   - `App\Entity\Document` : nouvelle entité représentant une pièce jointe d'un élève.
   - `App\Repository\DocumentRepository` : persistance et requêtage des documents d'élèves.
   - `App\Repository\EleveRepository` : méthode `genererMatricule()` calculant automatiquement le prochain matricule `JE-26XXX`, et méthode d'insertion `create()`.
   - `App\Repository\ResponsableRepository` : persistance des responsables.
   - `App\Repository\EtablissementRepository` : sélecteur d'établissements.
   - `App\Repository\ClasseRepository` & `InscriptionRepository` : enrichissement des méthodes d'insertion et de recherche.

5. **Noyau Technique & Contrôleur (`src/Core/Router.php`, `src/Controller/EleveController.php`)** :
   - Prise en charge des requêtes HTTP `GET` et `POST` dans le routeur.
   - Action `inscription()` : gestion d'affichage multi-étapes (`step=1|2|3|4`) avec pré-remplissage depuis `SessionManager`.
   - Action `traiterInscription()` : pilotage des transitions `next_1`, `prev_2`, `next_2`, `prev_3`, `next_3`, `skip_3`, `prev_4`, `submit`, `cancel` 100% via requêtes POST natives.
   - Transaction PDO sécurisée à l'étape finale avec création conjointe du responsable, de l'élève, du dossier sur disque, des documents et de l'inscription.

6. **Vues Pixel-Perfect 100% PHP/HTML/CSS sans aucun JavaScript (`src/views/eleves/inscription.php`, `src/views/eleves/index.php`)** :
   - **Étape 1 (Image 1)** : Identité de l'élève & Affectation scolaire (Établissement, Niveau, Classe).
   - **Étape 2 (Image 2)** : Responsable légal (Nom, Téléphone, Email, Adresse, Bourse).
   - **Étape 3 (Image 3)** : Téléversement des 4 justificatifs avec badges d'état (*• Fourni* / *• Manquant*) et bouton *Compléter plus tard*.
   - **Étape 4 (Image 4)** : Fiche de synthèse avec initiales, badge *• Préinscription*, données complètes, alerte informative et bouton de validation finale *✓ Créer le dossier*.
   - **Index** : Intégration des liens directs vers `/inscription?step=1` et bannière de notification Flash de succès.

---

#### Step 1.10 : Refactorisation InscriptionValidator Statique, Bourse dans Inscription, Déduplication Responsable & Cache Année Active

### Tâches réalisées

1. **Refactorisation Statique de `InscriptionValidator` (`src/Validator/InscriptionValidator.php`)** :
   - Remplacement complet des méthodes d'instance par des méthodes statiques : `validateStep1()`, `validateStep2()`, `validateStep3()`, `validateAll()`, `getErrors()`, `hasErrors()`, `getError()`, `addError()`, `clearErrors()`.
   - Utilisation directe dans `EtablissementController` sans instanciation `new InscriptionValidator()`.

2. **Déplacement de la colonne `bourse` vers la table `inscriptions`** :
   - **BDD (`database/schema.sql` et PostgreSQL)** : Migration de la colonne `bourse` de la table `responsables` vers `inscriptions`.
   - **Entités (`src/Entity/`)** : Suppression de `bourse` dans `Responsable.php` et ajout dans `Inscription.php` (constructeur, getter, setter, `toEntity()`).
   - **Repositories (`src/Repository/`)** : Adaptation de `ResponsableRepository` (retrait de bourse) et `InscriptionRepository` (sélection `i.bourse` et insertion dans `create()`).
   - **Vues (`src/views/eleves/`)** : Lecture de `$inscription->getBourse()` dans la modale de détails (`index.php`) et affichage de la bourse dans la fiche de synthèse (`inscription.php`).

3. **Déduplication et Réutilisation Intelligente du Responsable (`src/Repository/ResponsableRepository.php`)** :
   - Ajout de la méthode `ResponsableRepository::findByTelephone(string $telephone)` avec recherche normalisée (insensible aux espaces, tirets et indicatifs).
   - Dans le contrôleur : réutilisation de l'ID du responsable existant lorsqu'un parent a plusieurs enfants à inscrire, avec mise à jour des coordonnées manquantes via `updateContactInfo()`.

4. **Mise en Cache Session de l'Année Scolaire Active (`src/Repository/AnneeRepository.php`)** :
   - Lecture prioritaire depuis `SessionManager::getData('annee_active')` avant toute exécution de requête SQL, éliminant les requêtes redondantes.

5. **Délégation 100% de la Validation à PHP (`src/views/eleves/inscription.php`)** :
   - Suppression des attributs HTML `required` sur les champs des étapes 1 et 2 pour confier l'intégralité du contrôle des formulaires au validateur PHP et afficher les messages d'erreurs contextualisés.

---

#### Step 1.11 : Architecture `src/Rule/` Anti-DRY, Contrôle Fichiers & Âges, et Transaction Atomique Globale

### Tâches réalisées

1. **Création du Module `src/Rule/` (`App\Rule\*`)** :
   - Mise en place d'une architecture modulaire orientée objet avec `RuleInterface` pour centraliser et réutiliser l'ensemble des règles de validation :
     - `RuleInterface` : contrat standard (`validate()`, `getMessage()`).
     - `RequiredRule` : vérification des champs non vides.
     - `MinLengthRule` : vérification de la longueur minimale en UTF-8.
     - `AlphaRule` : validation des chaînes alphabétiques avec gestion des accents, tirets et apostrophes.
     - `TelephoneRule` : validation normalisée des numéros sénégalais (+221, 7x, 33).
     - `EmailRule` : validation du format de l'adresse email.
     - `DateFormatRule` : validation du format de date AAAA-MM-JJ et rejet des dates futures.
     - `AgeForNiveauRule` : contrôle de l'âge de l'élève par rapport à la grille officielle (`CI` à `Terminale`).
     - `InListRule` : validation d'appartenance à une liste autorisée (sexe, bourse, niveau).
     - `DocumentFileRule` : contrôle multi-formats pour les pièces administratives (PDF, DOC, DOCX, ODT, RTF, TXT) avec vérification de taille (5 Mo max) et du type MIME réel.
     - `ImageFileRule` : contrôle strict pour les photos d'identité (JPG, PNG, WEBP) avec vérification de taille et du type MIME réel (rejet systématique des documents).

2. **Refactorisation de `InscriptionValidator` (`src/Validator/InscriptionValidator.php`)** :
   - Réduction drastique des répétitions de code (100% DRY) en déléguant chaque règle aux classes du namespace `App\Rule`.

3. **Transaction PDO Atomique & Nettoyage Disque (`src/Controller/EtablissementController.php` & `src/Service/FileUploadService.php`)** :
   - Encapsulation des 4 étapes d'inscription dans une transaction PDO globale.
   - Ajout de `FileUploadService::cleanupEleveFiles()` pour nettoyer automatiquement les dossiers et fichiers sur le disque en cas de rollback lors d'une erreur.

4. **Conformité Stricte aux Directives** :
   - 0 commentaire dans le code produit.

---

#### Step 1.12 : Contrôle Établissement/Niveau & Affichage avec Désactivation des Pièces Justificatives

### Tâches réalisées

1. **Contrôle Établissement et Niveaux (`src/Entity/Etablissement.php` & `src/Rule/NiveauForEtablissementRule.php`)** :
   - Définition des niveaux autorisés par type d'établissement :
     - Primaire : `CI`, `CP`, `CE1`, `CE2`, `CM1`, `CM2`.
     - CEM : `6ème`, `5ème`, `4ème`, `3ème`.
   - Création de la règle métier `NiveauForEtablissementRule` (`App\Rule\NiveauForEtablissementRule`) vérifiant que le niveau choisi correspond aux niveaux dispensés par l'établissement.
   - Intégration dans `InscriptionValidator::validateStep1()` avec contrôle d'appartenance de la classe à l'établissement choisi.
   - Synchronisation dynamique dans la vue `step_1_identite.php` pour filtrer instantanément les niveaux et classes dès le changement d'établissement.

2. **Affichage et Désactivation des Pièces Justificatives (`src/Service/DocumentRequirementHelper.php`, `src/Dto/View/DocumentItemViewDto.php`, `src/views/eleves/steps/step_3_justificatifs.php`)** :
   - Maintien des 4 cartes de pièces justificatives toujours visibles à l'étape 3 (`Extrait de naissance`, `Certificat médical`, `Anciens bulletins`, `Photos d'identité`).
   - Désactivation visuelle et fonctionnelle (carte grisée, badge *Non requis*, motif informatif, input file `disabled`) pour les pièces non applicables au niveau (ex: *Anciens bulletins* pour le *CI*).
   - Prise en charge dans `DocumentItemViewDto` (`isDisabled`, `disabledReason`, `requiredAttr`) et adaptation de `validateStep3()` et `FileUploadService` pour ne valider et persister que les pièces actives.

3. **Prise en charge PDF & Image pour l'Extrait de Naissance (`src/Rule/PdfOrImageFileRule.php` & `src/Validator/InscriptionValidator.php`)** :
   - Création de la règle `PdfOrImageFileRule` (`App\Rule\PdfOrImageFileRule`) acceptant les fichiers `.pdf`, `.jpg`, `.jpeg`, `.png`, `.webp` avec contrôle strict des types MIME réels (`application/pdf`, `image/*`) et de la taille maximale (5 Mo).
   - Application spécifique sur `extrait_naissance` dans `InscriptionValidator::validateStep3()`.
   - Mise à jour de la description et de l'attribut HTML `accept` dans `DocumentRequirementHelper` et de l'aide contextuelle dans la vue `step_3_justificatifs.php`.

---

## Date : 23 Août 2026

#### Step 1.13 : Fusion Intégrale des Deux Projets (Inscriptions & Gestion des Notes / Évaluations)

### Tâches réalisées

1. **Unification du Schéma de Base de Données (`database/schema.sql`)** :
   - Intégration relationnelle complète des modules d'inscriptions et de notes au sein d'une même base PostgreSQL :
     - `matieres` : gestion des disciplines scolaires (Français, Mathématiques, SVT, Philosophie, etc.).
     - `periodes` : gestion des semestres / trimestres scolaires.
     - `matiere_classes` : association matière-classe avec coefficients et volumes horaires.
     - `evaluations` : enregistrement des notes par élève, matière, période et année scolaire.

2. **Harmonisation des Entités POO (`src/Entity/`)** :
   - Fusion des entités `Evaluation`, `Matiere`, `MatiereClasse`, `Periode` avec le graphe d'objets existant (`Eleve`, `Classe`, `Etablissement`, `Inscription`, `Responsable`, `Utilisateur`, `Role`, `Document`).
   - Implémentation systématique de la méthode statique d'hydratation `toEntity(\stdClass $obj): self` sur chaque nouvelle entité.

3. **Contrôleurs et Routage Unifiés (`src/Core/Router.php`, `src/Controller/`)** :
   - Routage unifié :
     - `/eleves` : Liste des élèves et inscriptions (`EtablissementController@index`).
     - `/eleves/nouveau` : Processus d'inscription multi-étapes (`EtablissementController@inscription`).
     - `/notes` : Saisie et consultation des notes par classe et période (`NoteController@index`, `NoteController@sauvegarder`).

4. **Interface Unifiée 100% PHP/HTML/CSS sans JavaScript (`src/views/notes/index.php`)** :
   - Tableau de saisie dynamique des notes par élève et par matière.
   - Calculs automatiques des moyennes pondérées par coefficient, notes sur 20 et navigation croisée avec le module élèves.

---

#### Step 1.14 : Extension Complète de la Structure Pédagogique (CI à Terminale) & Récupération Dynamique BDD

### Tâches réalisées

1. **Peuplement Intégral des Classes de CI à Terminale (`database/schema.sql`)** :
   - Intégration de l'ensemble des 20 classes (17 actives + 3 techniques) couvrant l'ensemble des cycles d'enseignement sénégalais :
     - Primaire : `CI A`, `CP A`, `CE1 A`, `CE2 A`, `CM1 A`, `CM2 A`.
     - CEM (Collège) : `6ème A`, `6ème B`, `5ème A`, `4ème A`, `3ème A`.
     - Lycée : `Seconde L`, `Seconde S`, `Première L`, `Première S`, `Terminale L`, `Terminale S`.

2. **Récupération Dynamique via Repositories (`src/Repository/`)** :
   - `ClasseRepository::getActiveClasses()` : récupération de toutes les classes actives sans codage en dur.
   - `ClasseRepository::getNiveauxDistincts()` : extraction dynamique de tous les niveaux enregistrés.
   - `MatiereRepository::getByClasseId(int $idClasse)` : chargement dynamique des matières et coefficients associés à la classe sélectionnée.

---

#### Step 1.15 : Authentification Group Admin (Mamadou Ba) & Résolution du Bogue Booléen PostgreSQL

### Tâches réalisées

1. **Configuration du Profil Group Admin (`src/Controller/AuthController.php`, `src/views/auth/login.php`)** :
   - Activation exclusive du profil Group Admin (`Mamadou Ba` / `GROUP_ADMIN`) sur la page `/login`.
   - Désactivation visuelle et fonctionnelle des profils Direction et Administration.
   - Support des alias d'identifiants (`groupadmin`, `mba@alamal.sn`, `admin`) et vérification multi-mots de passe dans `UtilisateurRepository::findByIdentifier()`.

2. **Correction du Type Booléen PostgreSQL (`src/Repository/AnneeRepository.php`)** :
   - Résolution de l'erreur SQL 500 (`operator does not exist: boolean = integer`) en remplaçant `WHERE estactif = 1` par la clause standard PostgreSQL `WHERE estactif IS TRUE`.

---

#### Step 1.16 : Matrice des Pièces Justificatives par Cycle & Badge « Manquant »

### Tâches réalisées

1. **Règles Métier par Cycle Scolaire (`src/Service/DocumentRequirementHelper.php`)** :
   - **Début de cycle (`CI`, `6ème`, `Seconde`)** :
     - `extrait_naissance` : **ACTIF** (Obligatoire).
     - `certificat_medical` : **ACTIF** (Obligatoire).
     - `photos_identite` : **ACTIF** (Obligatoire).
     - `anciens_bulletins` : **DÉSACTIVÉ** (*Non applicable pour un début de cycle*).
   - **En cours de cycle (`CP` à `CM2`, `5ème` à `3ème`, `Première`, `Terminale`)** :
     - `anciens_bulletins` : **ACTIF** (Obligatoire - bulletins de l'année précédente).
     - `extrait_naissance`, `certificat_medical`, `photos_identite` : **DÉSACTIVÉS** (*Non applicables car déjà fournis à l'entrée du cycle*).

2. **Remplacement du Badge « Obligatoire » par « Manquant » (`src/Controller/EtablissementController.php`, `src/Dto/View/DocumentItemViewDto.php`)** :
   - Utilisation du badge ambre **« Manquant »** et du statut **« À fournir plus tard »** pour refléter la possibilité pour l'utilisateur de continuer sans blocage.

---

#### Step 1.17 : Retour Visuel Instantané 100% Pur CSS (0% JS) sur les Pièces Justificatives

### Tâches réalisées

1. **Mécanisme Pur CSS `:valid` & `:has()` (`src/Dto/View/DocumentItemViewDto.php`, `src/views/eleves/steps/step_3_justificatifs.php`)** :
   - Application de l'attribut HTML5 `required` sur les inputs fichiers non encore fournis.
   - Dès la sélection d'un fichier dans la boîte de dialogue du système d'exploitation, l'état HTML5 passe instantanément à `:valid`.
   - Le sélecteur CSS `group-has-[input:valid]` bascule automatiquement en temps réel :
     - Badge ambre « Manquant » -> Badge vert émeraude **« Sélectionné »**.
     - Statut -> **« ✓ Fichier prêt pour l'envoi »**.
     - Bouton -> **« Changer de fichier »**.
     - Bordure de la carte -> surbrillance verte.
2. **Garantie de Non-Blocage Navigateur (`formnovalidate`)** :
   - Présence systématique de l'attribut `formnovalidate` sur tous les boutons de soumission pour permettre à l'utilisateur d'avancer à tout moment.

---

#### Step 1.18 : Restauration et Organisation du Formulaire d'Inscription Standard via `<optgroup>`

### Tâches réalisées

1. **Préservation Stricte de la Vue et du Formulaire d'Origine (`src/views/eleves/steps/step_1_identite.php`)** :
   - Maintien des 3 menus déroulants `<select>` standards (`select_etablissement`, `select_niveau`, `select_classe`).
2. **Organisation Catégorisée par Établissement (`<optgroup>`)** :
   - Regroupement lisible des niveaux et classes par établissement (*Primaire Al Amal*, *CEM Al Amal*, *Lycée Al Amal*) directement à l'intérieur des balises `<select>`, facilitant le choix de l'utilisateur.

---

### Nouveaux Concepts POO Utilisés et Explications

#### 11. DTO de Vue Spécialisé et Découplage Présentation / Métier (View DTO Pattern)
- **Définition** : Un **View DTO** (`DocumentItemViewDto`, `InscriptionViewDto`, `LoginViewDto`) encapsule l'intégralité de l'état graphique (classes CSS, badges, libellés) préparé en amont par le contrôleur ou les services métier.
- **Dans le projet** : La vue HTML/PHP n'effectue aucun calcul conditionnel lourd et se contente d'afficher les propriétés typées du DTO.

#### 12. Helper Métier Centralisé (Service Helper Pattern)
- **Définition** : Classe utilitaire orientée objet (`App\Service\DocumentRequirementHelper`) regroupant la logique décisionnelle métier indépendamment de la couche de stockage et de la couche de présentation.
- **Dans le projet** : `DocumentRequirementHelper` détermine les règles d'exemption, d'activation et de validation des pièces justificatives selon le cycle scolaire.
