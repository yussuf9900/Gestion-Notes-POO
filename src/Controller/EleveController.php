<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Controller;
use App\Core\Database;
use App\Core\SessionManager;
use App\Dto\InscriptionFilter;
use App\Entity\Eleve;
use App\Entity\Responsable;
use App\Repository\AnneeRepository;
use App\Repository\ClasseRepository;
use App\Repository\DocumentRepository;
use App\Repository\EleveRepository;
use App\Repository\EtablissementRepository;
use App\Repository\InscriptionRepository;
use App\Repository\ResponsableRepository;
use App\Repository\StatutRepository;
use App\Service\FileUploadService;
use App\Validator\InscriptionValidator;

class EleveController extends Controller
{
    public function index(): void
    {
        $anneeActive = AnneeRepository::getAnneeActive();
        $defaultAnnee = $anneeActive ? $anneeActive->getId() : 1;

        $filter = InscriptionFilter::fromRequest($_GET, $defaultAnnee);

        $classes = ClasseRepository::getAll();
        $statuts = StatutRepository::getAll();

        $totalItems = InscriptionRepository::countFiltered($filter);
        $totalPages = max(1, (int)ceil($totalItems / $filter->perPage));

        if ($filter->page > $totalPages && $totalItems > 0) {
            $filter->page = $totalPages;
        }

        $inscriptions = InscriptionRepository::getFiltered($filter);

        $startItem = $totalItems > 0 ? ($filter->page - 1) * $filter->perPage + 1 : 0;
        $endItem = min($filter->page * $filter->perPage, $totalItems);

        $flashSuccess = SessionManager::getData('flash_success');
        if ($flashSuccess) {
            SessionManager::removeData('flash_success');
        }

        $flashError = SessionManager::getData('flash_error');
        if ($flashError) {
            SessionManager::removeData('flash_error');
        }

        $this->renderView('eleves/index', [
            'inscriptions' => $inscriptions,
            'classes'      => $classes,
            'statuts'      => $statuts,
            'anneeActive'  => $anneeActive,
            'totalItems'   => $totalItems,
            'totalPages'   => $totalPages,
            'currentPage'  => $filter->page,
            'perPage'      => $filter->perPage,
            'startItem'    => $startItem,
            'endItem'      => $endItem,
            'search'       => $filter->search,
            'classe'       => $filter->classe,
            'statut'       => $filter->statut,
            'idAnnee'      => $filter->idAnnee,
            'filter'       => $filter,
            'flashSuccess' => $flashSuccess,
            'flashError'   => $flashError,
        ]);
    }

    
    public function inscription(): void
    {
        $step = (int)($_GET['step'] ?? 1);
        if ($step < 1 || $step > 4) {
            $step = 1;
        }

        $step1 = SessionManager::getData('inscription_step1') ?? [];
        $step2 = SessionManager::getData('inscription_step2') ?? [];
        $step3Files = SessionManager::getData('inscription_step3_files') ?? [];
        $errors = SessionManager::getData('inscription_errors') ?? [];

        
        SessionManager::removeData('inscription_errors');

        $etablissements = EtablissementRepository::getAll();
        $classes = ClasseRepository::getAll();
        $anneeActive = AnneeRepository::getAnneeActive();

        
        $selectedEtablissementId = (int)($step1['id_etablissement'] ?? (isset($etablissements[0]) ? $etablissements[0]->getId() : 1));
        $selectedEtablissement = EtablissementRepository::getById($selectedEtablissementId);

        
        $selectedClasseId = (int)($step1['id_classe'] ?? 0);
        $selectedClasse = $selectedClasseId > 0 ? ClasseRepository::getById($selectedClasseId) : null;

        $this->renderView('eleves/inscription', [
            'step'                   => $step,
            'step1'                  => $step1,
            'step2'                  => $step2,
            'step3Files'             => $step3Files,
            'errors'                 => $errors,
            'etablissements'         => $etablissements,
            'classes'                => $classes,
            'anneeActive'            => $anneeActive,
            'selectedEtablissement'  => $selectedEtablissement,
            'selectedClasse'         => $selectedClasse,
        ]);
    }

    
    public function traiterInscription(): void
    {
        $action = $_POST['step_action'] ?? $_POST['action'] ?? '';
        $validator = new InscriptionValidator();

        
        if ($action === 'cancel') {
            SessionManager::removeData('inscription_step1');
            SessionManager::removeData('inscription_step2');
            SessionManager::removeData('inscription_step3_files');
            SessionManager::removeData('inscription_errors');
            header('Location: /');
            exit;
        }

        
        if ($action === 'next_1') {
            $dataStep1 = [
                'prenom'           => $_POST['prenom'] ?? '',
                'nom'              => $_POST['nom'] ?? '',
                'sexe'             => $_POST['sexe'] ?? '',
                'date_naissance'   => $_POST['date_naissance'] ?? '',
                'lieu_naissance'   => $_POST['lieu_naissance'] ?? '',
                'id_etablissement' => $_POST['id_etablissement'] ?? '',
                'niveau'           => $_POST['niveau'] ?? '',
                'id_classe'        => $_POST['id_classe'] ?? '',
            ];

            if (!$validator->validateStep1($dataStep1)) {
                SessionManager::saveData('inscription_step1', $dataStep1);
                SessionManager::saveData('inscription_errors', $validator->getErrors());
                header('Location: /inscription?step=1');
                exit;
            }

            SessionManager::saveData('inscription_step1', $dataStep1);
            header('Location: /inscription?step=2');
            exit;
        }

        
        if ($action === 'prev_2') {
            $dataStep2 = [
                'responsable_nom'       => $_POST['responsable_nom'] ?? '',
                'responsable_telephone' => $_POST['responsable_telephone'] ?? '',
                'responsable_email'     => $_POST['responsable_email'] ?? '',
                'responsable_adresse'   => $_POST['responsable_adresse'] ?? '',
                'bourse'                => $_POST['bourse'] ?? 'Aucune',
            ];
            SessionManager::saveData('inscription_step2', $dataStep2);
            header('Location: /inscription?step=1');
            exit;
        }

        
        if ($action === 'next_2') {
            $dataStep2 = [
                'responsable_nom'       => $_POST['responsable_nom'] ?? '',
                'responsable_telephone' => $_POST['responsable_telephone'] ?? '',
                'responsable_email'     => $_POST['responsable_email'] ?? '',
                'responsable_adresse'   => $_POST['responsable_adresse'] ?? '',
                'bourse'                => $_POST['bourse'] ?? 'Aucune',
            ];

            if (!$validator->validateStep2($dataStep2)) {
                SessionManager::saveData('inscription_step2', $dataStep2);
                SessionManager::saveData('inscription_errors', $validator->getErrors());
                header('Location: /inscription?step=2');
                exit;
            }

            SessionManager::saveData('inscription_step2', $dataStep2);
            header('Location: /inscription?step=3');
            exit;
        }

        
        if ($action === 'prev_3') {
            header('Location: /inscription?step=2');
            exit;
        }

        
        if ($action === 'next_3' || $action === 'skip_3') {
            if (!empty($_FILES)) {
                if (!$validator->validateStep3($_FILES)) {
                    SessionManager::saveData('inscription_errors', $validator->getErrors());
                    header('Location: /inscription?step=3');
                    exit;
                }

                $existingStaged = SessionManager::getData('inscription_step3_files') ?? [];
                $fileService = new FileUploadService();
                $sessionId = session_id() ?: 'default_session';
                $stagedFiles = $fileService->stageUploadedFiles($sessionId, $_FILES, $existingStaged);
                SessionManager::saveData('inscription_step3_files', $stagedFiles);
            }

            header('Location: /inscription?step=4');
            exit;
        }

        
        if ($action === 'prev_4') {
            header('Location: /inscription?step=3');
            exit;
        }

        
        if ($action === 'submit') {
            $step1 = SessionManager::getData('inscription_step1') ?? [];
            $step2 = SessionManager::getData('inscription_step2') ?? [];
            $step3Files = SessionManager::getData('inscription_step3_files') ?? [];

            
            $valid1 = $validator->validateStep1($step1);
            $valid2 = $validator->validateStep2($step2);

            if (!$valid1 || !$valid2) {
                SessionManager::saveData('inscription_errors', $validator->getErrors());
                header('Location: /inscription?step=1');
                exit;
            }

            $pdo = Database::getInstance();

            try {
                $pdo->beginTransaction();

                
                $matricule = EleveRepository::genererMatricule();

                
                $responsable = new Responsable(
                    nomcomplet: trim((string)$step2['responsable_nom']),
                    telephone: trim((string)$step2['responsable_telephone']),
                    adresse: trim((string)($step2['responsable_adresse'] ?? '')),
                    email: trim((string)($step2['responsable_email'] ?? '')),
                    bourse: trim((string)($step2['bourse'] ?? 'Aucune'))
                );
                $idResponsable = ResponsableRepository::create($responsable);

                
                $prenom = trim((string)$step1['prenom']);
                $nom = trim((string)$step1['nom']);
                $nomComplet = trim($prenom . ' ' . $nom);
                $sexe = trim((string)$step1['sexe']);
                $dateNaissance = new \DateTime((string)$step1['date_naissance']);
                $lieuNaissance = trim((string)$step1['lieu_naissance']);

                $eleve = new Eleve(
                    nomcomplet: $nomComplet,
                    matricule: $matricule,
                    responsable: $responsable,
                    dateNaissance: $dateNaissance,
                    prenom: $prenom,
                    nom: $nom,
                    sexe: $sexe,
                    lieuNaissance: $lieuNaissance
                );
                $idEleve = EleveRepository::create($eleve, $idResponsable);

                
                $fileService = new FileUploadService();
                $savedDocs = $fileService->persistEleveFiles($idEleve, $matricule, $step3Files);

                
                foreach ($savedDocs as $doc) {
                    if ($doc->getTypeDocument() === 'photos_identite') {
                        $updatePhotoSql = "UPDATE eleves SET photo = :photo WHERE id = :id";
                        $updateStmt = $pdo->prepare($updatePhotoSql);
                        $updateStmt->execute(['photo' => $doc->getCheminFichier(), 'id' => $idEleve]);
                        break;
                    }
                }

                
                $idClasse = !empty($step1['id_classe']) ? (int)$step1['id_classe'] : null;
                if (!$idClasse) {
                    
                    $idEtablissement = (int)($step1['id_etablissement'] ?? 1);
                    $classeNonAffecteSql = "SELECT id FROM classes WHERE id_etablissement = :idEtablissement AND LOWER(nom) LIKE '%non affect%' LIMIT 1";
                    $cStmt = $pdo->prepare($classeNonAffecteSql);
                    $cStmt->execute(['idEtablissement' => $idEtablissement]);
                    $cRow = $cStmt->fetch(\PDO::FETCH_OBJ);
                    $idClasse = $cRow ? (int)$cRow->id : 3;
                }

                $anneeActive = AnneeRepository::getAnneeActive();
                $idAnnee = $anneeActive ? $anneeActive->getId() : 1;

                
                InscriptionRepository::create($idEleve, $idAnnee, $idClasse, 1, 'EN ATTENTE');

                $pdo->commit();

                
                SessionManager::removeData('inscription_step1');
                SessionManager::removeData('inscription_step2');
                SessionManager::removeData('inscription_step3_files');
                SessionManager::removeData('inscription_errors');

                SessionManager::saveData('flash_success', "Le dossier d'inscription de {$nomComplet} (Matricule : {$matricule}) a été créé avec succès avec le statut « En étude ».");
                header('Location: /');
                exit;

            } catch (\Throwable $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                SessionManager::saveData('flash_error', "Une erreur est survenue lors de l'enregistrement du dossier : " . $e->getMessage());
                header('Location: /inscription?step=4');
                exit;
            }
        }

        
        header('Location: /inscription?step=1');
        exit;
    }
}
