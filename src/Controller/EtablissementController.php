<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Request;
use App\Core\SessionManager;
use App\Dto\InscriptionFilter;
use App\Dto\InscriptionStep1Dto;
use App\Dto\InscriptionStep2Dto;
use App\Dto\InscriptionStep3FilesDto;
use App\Dto\SelectOptionDto;
use App\Dto\StagedFilesDto;
use App\Dto\View\DocumentItemViewDto;
use App\Dto\View\ElevesIndexViewDto;
use App\Dto\View\InscriptionItemViewDto;
use App\Dto\View\InscriptionViewDto;
use App\Dto\View\PageItemViewDto;
use App\Entity\Eleve;
use App\Entity\Responsable;
use App\Repository\AnneeRepository;
use App\Repository\ClasseRepository;
use App\Repository\EleveRepository;
use App\Repository\EtablissementRepository;
use App\Repository\InscriptionRepository;
use App\Repository\ResponsableRepository;
use App\Repository\StatutRepository;
use App\Service\DocumentRequirementHelper;
use App\Service\FileUploadService;
use App\Validator\InscriptionValidator;

class EtablissementController extends Controller
{
    public function index(Request $request): void
    {
        if (!SessionManager::isConnected()) {
            header('Location: /login');
            exit;
        }

        $user = SessionManager::getUser();
        $userNomComplet = $user ? $user->getNomComplet() : 'Mamadou Ba';
        $userRole = $user ? $user->getRole()->getNom() : 'Group Admin';
        $userInitiales = $user ? $user->getInitiales() : 'MB';

        $anneeActive = AnneeRepository::getAnneeActive();
        $defaultAnnee = $anneeActive ? $anneeActive->getId() : 1;

        $filter = InscriptionFilter::fromRequest($request, $defaultAnnee);

        $classes = ClasseRepository::getActiveClasses();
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

        $classeOptions = [new SelectOptionDto('', 'Toutes les classes', empty($filter->classe))];
        foreach ($classes as $cls) {
            $clsNom = $cls->getNom();
            $label = $clsNom . ($cls->getNiveau() ? ' (' . $cls->getNiveau() . ')' : '');
            $classeOptions[] = new SelectOptionDto($clsNom, $label, $filter->classe === $clsNom);
        }

        $statutOptions = [new SelectOptionDto('', 'Tous les statuts', empty($filter->statut))];
        foreach ($statuts as $st) {
            $label = ucfirst(strtolower(str_replace('_', ' ', $st)));
            $statutOptions[] = new SelectOptionDto($st, $label, $filter->statut === $st);
        }

        $perPageOptions = [];
        foreach ([3, 5, 10] as $option) {
            $perPageOptions[] = new SelectOptionDto((string)$option, (string)$option, $filter->perPage === $option);
        }

        $inscriptionItems = [];
        foreach ($inscriptions as $inscription) {
            $eleve = $inscription->getEleve();
            $responsable = $eleve->getResponsable();
            $classeObj = $inscription->getClasse();
            $etablissement = $classeObj->getEtablissement();
            $statutEnum = $inscription->getStatut();

            $mots = explode(' ', trim($eleve->getNomComplet()));
            $initiales = '';
            foreach ($mots as $m) {
                if (!empty($m)) {
                    $initiales .= mb_substr($m, 0, 1, 'UTF-8');
                }
            }
            $initiales = mb_strtoupper(mb_substr($initiales, 0, 2, 'UTF-8'), 'UTF-8');

            $dateFormatee = $eleve->getDateNaissance()->format('d/m/Y');
            $dateDetail = $dateFormatee . ($eleve->getLieuNaissance() ? ' (' . $eleve->getLieuNaissance() . ')' : '');

            $inscriptionItems[] = new InscriptionItemViewDto(
                id: $inscription->getId(),
                initiales: $initiales,
                nomComplet: $eleve->getNomComplet(),
                dateNaissanceFormatted: $eleve->getDateNaissance()->format('Y-m-d'),
                dateNaissanceDetail: $dateDetail,
                matricule: $eleve->getMatricule(),
                classeNom: $classeObj->getNom(),
                classeNiveau: $classeObj->getNiveau() ?: 'CI',
                etablissementNom: $etablissement->getNom(),
                responsableNom: $responsable->getNomComplet(),
                responsableTelephone: $responsable->getTelephone(),
                responsableEmail: $responsable->getEmail(),
                hasEmail: !empty($responsable->getEmail()),
                bourse: $inscription->getBourse(),
                hasBourse: !empty($inscription->getBourse()) && $inscription->getBourse() !== 'Aucune',
                statutLabel: $statutEnum->getLabel(),
                badgeClass: $statutEnum->getBadgeClasses(),
                dotClass: $statutEnum->getDotClasses()
            );
        }

        $pages = [];
        for ($p = 1; $p <= $totalPages; $p++) {
            $pages[] = new PageItemViewDto(
                pageNumber: $p,
                url: $filter->buildQueryString(['page' => $p]),
                isCurrent: $p === $filter->page
            );
        }

        $previousPageUrl = $filter->page > 1 ? $filter->buildQueryString(['page' => $filter->page - 1]) : '';
        $nextPageUrl = $filter->page < $totalPages ? $filter->buildQueryString(['page' => $filter->page + 1]) : '';

        $viewDto = new ElevesIndexViewDto(
            anneeActiveNom: $anneeActive ? $anneeActive->getAnnee() : '2026-2027',
            hasFlashSuccess: !empty($flashSuccess),
            flashSuccess: $flashSuccess,
            hasFlashError: !empty($flashError),
            flashError: $flashError,
            search: $filter->search ?? '',
            classe: $filter->classe ?? '',
            statut: $filter->statut ?? '',
            idAnnee: $filter->idAnnee,
            perPage: $filter->perPage,
            totalItems: $totalItems,
            totalPages: $totalPages,
            currentPage: $filter->page,
            startItem: $startItem,
            endItem: $endItem,
            hasActiveFilters: $filter->hasActiveFilters(),
            hasInscriptions: !empty($inscriptionItems),
            showPagination: $totalItems > 0,
            hasPreviousPage: $filter->page > 1,
            previousPageUrl: $previousPageUrl,
            hasNextPage: $filter->page < $totalPages,
            nextPageUrl: $nextPageUrl,
            classeOptions: $classeOptions,
            statutOptions: $statutOptions,
            perPageOptions: $perPageOptions,
            inscriptions: $inscriptionItems,
            pages: $pages,
            userNomComplet: $userNomComplet,
            userRole: $userRole,
            userInitiales: $userInitiales
        );

        $this->renderView('eleves/index', $viewDto);
    }

    public function inscription(Request $request): void
    {
        if (!SessionManager::isConnected()) {
            header('Location: /login');
            exit;
        }

        $stepVal = $request->query('step');
        $step = (isset($stepVal) && is_numeric($stepVal)) ? (int)$stepVal : 1;
        if ($step < 1 || $step > 4) {
            $step = 1;
        }

        $step1Data = SessionManager::getData('inscription_step1');
        $step2Data = SessionManager::getData('inscription_step2');
        $stagedFilesData = SessionManager::getData('inscription_step3_files');
        $errors = SessionManager::getData('inscription_errors') ?? [];

        SessionManager::removeData('inscription_errors');

        $etablissements = EtablissementRepository::getAll();
        $anneeActive = AnneeRepository::getAnneeActive();

        $defaultEtabId = isset($etablissements[0]) ? $etablissements[0]->getId() : 1;
        $selectedEtablissementId = $step1Data && isset($step1Data['id_etablissement']) && (int)$step1Data['id_etablissement'] > 0
            ? (int)$step1Data['id_etablissement']
            : $defaultEtabId;

        $selectedEtablissement = EtablissementRepository::getById($selectedEtablissementId);

        $step1 = InscriptionStep1Dto::fromSession($step1Data) ?? new InscriptionStep1Dto(
            prenom: '',
            nom: '',
            sexe: 'Féminin',
            dateNaissance: '',
            lieuNaissance: '',
            idEtablissement: $selectedEtablissementId,
            niveau: '',
            idClasse: null
        );

        $step2 = InscriptionStep2Dto::fromSession($step2Data) ?? new InscriptionStep2Dto(
            responsableNom: '',
            responsableTelephone: '',
            responsableEmail: '',
            responsableAdresse: '',
            bourse: 'Aucune'
        );

        $stagedFiles = StagedFilesDto::fromSession($stagedFilesData);

        $selectedClasse = ($step1->idClasse !== null && $step1->idClasse > 0)
            ? ClasseRepository::getById($step1->idClasse)
            : null;

        $nomComplet = trim($step1->prenom . ' ' . $step1->nom);
        if (empty($nomComplet)) {
            $nomComplet = 'Nouvel élève';
        }

        $mots = explode(' ', trim($nomComplet));
        $initiales = '';
        foreach ($mots as $m) {
            if (!empty($m)) {
                $initiales .= mb_substr($m, 0, 1, 'UTF-8');
            }
        }
        $initiales = mb_strtoupper(mb_substr($initiales, 0, 2, 'UTF-8'), 'UTF-8');

        $etablissementNom = $selectedEtablissement ? $selectedEtablissement->getNom() : 'Établissement scolaire';
        $classeNom = $selectedClasse ? $selectedClasse->getNom() : ($step1->idClasse ? 'Classe #' . $step1->idClasse : 'Non affecté pour le moment');
        $niveauNom = !empty($step1->niveau) ? $step1->niveau : 'Niveau non défini';

        $etablissementOptions = [];
        $etablissementCards = [];
        $niveauxByEtablissement = [];
        $classesByEtablissement = [];

        foreach ($etablissements as $etab) {
            $etabId = $etab->getId();
            $isSelected = ($selectedEtablissementId === $etabId) || ($selectedEtablissementId <= 0 && $etabId === 1);

            $etablissementOptions[] = new SelectOptionDto(
                (string)$etabId,
                $etab->getNom(),
                $isSelected
            );

            $etablissementCards[] = [
                'id' => $etabId,
                'nom' => $etab->getNom(),
                'type' => $etab->getType(),
                'checked' => $isSelected,
            ];

            $nOptions = [new SelectOptionDto('', '-- Choisir un niveau --', empty($step1->niveau))];
            foreach ($etab->getNiveauxAutorises() as $niv) {
                $nOptions[] = new SelectOptionDto($niv, $niv, $step1->niveau === $niv);
            }
            $niveauxByEtablissement[$etabId] = $nOptions;

            $cOptions = [new SelectOptionDto('', 'Non affecté pour le moment', empty($step1->idClasse))];
            $etabClasses = ClasseRepository::getByEtablissementActive($etabId);
            foreach ($etabClasses as $cls) {
                $cOptions[] = new SelectOptionDto(
                    (string)$cls->getId(),
                    $cls->getNom() . ($cls->getNiveau() ? ' (' . $cls->getNiveau() . ')' : ''),
                    $step1->idClasse === $cls->getId()
                );
            }
            $classesByEtablissement[$etabId] = $cOptions;
        }

        $sexeOptions = [
            new SelectOptionDto('Féminin', 'Féminin', $step1->sexe === 'Féminin'),
            new SelectOptionDto('Masculin', 'Masculin', $step1->sexe === 'Masculin'),
        ];

        $allowedNiveaux = $selectedEtablissement ? $selectedEtablissement->getNiveauxAutorises() : Etablissement::getAllNiveaux();
        $niveauOptions = [new SelectOptionDto('', '-- Choisir un niveau --', empty($step1->niveau))];
        foreach ($allowedNiveaux as $niv) {
            $niveauOptions[] = new SelectOptionDto($niv, $niv, $step1->niveau === $niv);
        }

        $activeClasses = ClasseRepository::getActiveClasses();
        $classeOptions = [new SelectOptionDto('', 'Non affecté pour le moment', empty($step1->idClasse))];
        foreach ($activeClasses as $cls) {
            $etab = $cls->getEtablissement();
            $label = $cls->getNom() . ($cls->getNiveau() ? ' (' . $cls->getNiveau() . ')' : '') . ' — ' . $etab->getNom();
            $classeOptions[] = new SelectOptionDto(
                (string)$cls->getId(),
                $label,
                $step1->idClasse === $cls->getId()
            );
        }

        $bourses = ['Aucune', 'Bourse entière (100%)', 'Demi-bourse (50%)', 'Tiers de bourse (33%)'];
        $bourseOptions = [];
        foreach ($bourses as $b) {
            $bourseOptions[] = new SelectOptionDto($b, $b, $step2->bourse === $b);
        }

        $allDocKeys = DocumentRequirementHelper::getAllDocumentKeys();
        $documentItems = [];
        $fournisList = [];

        foreach ($allDocKeys as $docKey) {
            $def = DocumentRequirementHelper::getDefinition($docKey);
            if (!$def) {
                continue;
            }

            $isDisabled = DocumentRequirementHelper::isDocumentDisabled($docKey, $step1->niveau);
            $disabledReason = DocumentRequirementHelper::getDisabledReason($docKey, $step1->niveau);

            $isProvided = !$isDisabled && $stagedFiles->has($docKey);
            $originalName = $isProvided ? $stagedFiles->getOriginalName($docKey) : null;

            if ($isDisabled) {
                $badgeText = 'Non requis';
                $badgeClass = 'bg-slate-100 text-slate-500 border-slate-200';
                $dotClass = 'bg-slate-400';
                $cardBorderClass = 'border-slate-200 bg-slate-50/70 opacity-70';
                $iconBgClass = 'bg-slate-100 text-slate-400';
                $statusText = $disabledReason ?? ('Non applicable pour le niveau ' . $step1->niveau);
                $statusTextClass = 'text-slate-500 italic';
            } elseif ($isProvided) {
                $fournisList[] = $def['label'];
                $badgeText = 'Fourni';
                $badgeClass = 'bg-emerald-50 text-emerald-800 border-emerald-200';
                $dotClass = 'bg-emerald-500';
                $cardBorderClass = 'border-emerald-300 bg-emerald-50/20';
                $iconBgClass = 'bg-emerald-100 text-emerald-800';
                $statusText = ($originalName ?: $def['label']);
                $statusTextClass = 'text-emerald-700 font-semibold';
            } else {
                $badgeText = 'Manquant';
                $badgeClass = 'bg-amber-50 text-amber-800 border-amber-200';
                $dotClass = 'bg-amber-500';
                $cardBorderClass = 'border-gray-200/90';
                $iconBgClass = 'bg-gray-100 text-gray-600';
                $statusText = 'À fournir plus tard';
                $statusTextClass = 'text-amber-700';
            }

            $documentItems[] = new DocumentItemViewDto(
                key: $docKey,
                label: $def['label'],
                description: $def['description'],
                accept: $def['accept'],
                isImage: (bool)$def['is_image'],
                isProvided: $isProvided,
                badgeText: $badgeText,
                badgeClass: $badgeClass,
                dotClass: $dotClass,
                cardBorderClass: $cardBorderClass,
                iconBgClass: $iconBgClass,
                statusText: $statusText,
                statusTextClass: $statusTextClass,
                isDisabled: $isDisabled,
                disabledReason: $disabledReason,
                error: $errors[$docKey] ?? null
            );
        }

        $piecesFourniesText = empty($fournisList)
            ? 'Aucune pour le moment — dossier à compléter plus tard'
            : implode(', ', $fournisList);

        $viewDto = new InscriptionViewDto(
            step: $step,
            step1: $step1,
            step2: $step2,
            stagedFiles: $stagedFiles,
            errors: $errors,
            etablissementOptions: $etablissementOptions,
            sexeOptions: $sexeOptions,
            niveauOptions: $niveauOptions,
            classeOptions: $classeOptions,
            bourseOptions: $bourseOptions,
            documents: $documentItems,
            nomComplet: $nomComplet,
            initiales: $initiales,
            etablissementNom: $etablissementNom,
            classeNom: $classeNom,
            niveauNom: $niveauNom,
            dateNaissanceFormatted: $step1->dateNaissance ?: 'Non renseignée',
            lieuNaissance: $step1->lieuNaissance,
            responsableNom: $step2->responsableNom,
            responsableTelephone: $step2->responsableTelephone,
            responsableEmail: $step2->responsableEmail,
            responsableAdresse: $step2->responsableAdresse,
            bourse: $step2->bourse ?: 'Aucune',
            piecesFourniesText: $piecesFourniesText,
            etablissementCards: $etablissementCards,
            niveauxByEtablissement: $niveauxByEtablissement,
            classesByEtablissement: $classesByEtablissement
        );

        $this->renderView('eleves/inscription', $viewDto);
    }

    public function traiterInscription(Request $request): void
    {
        if (!SessionManager::isConnected()) {
            header('Location: /login');
            exit;
        }

        $action = (string)($request->post('step_action') ?? $request->post('action') ?? '');

        if ($action === 'cancel') {
            SessionManager::removeData('inscription_step1');
            SessionManager::removeData('inscription_step2');
            SessionManager::removeData('inscription_step3_files');
            SessionManager::removeData('inscription_errors');
            header('Location: /eleves');
            exit;
        }

        if ($action === 'next_1') {
            $step1Dto = InscriptionStep1Dto::fromRequest($request);

            if (!InscriptionValidator::validateStep1($step1Dto)) {
                SessionManager::saveData('inscription_step1', $step1Dto->toArray());
                SessionManager::saveData('inscription_errors', InscriptionValidator::getErrors());
                header('Location: /inscription?step=1');
                exit;
            }

            SessionManager::saveData('inscription_step1', $step1Dto->toArray());
            header('Location: /inscription?step=2');
            exit;
        }

        if ($action === 'prev_2') {
            $step2Dto = InscriptionStep2Dto::fromRequest($request);
            SessionManager::saveData('inscription_step2', $step2Dto->toArray());
            header('Location: /inscription?step=1');
            exit;
        }

        if ($action === 'next_2') {
            $step2Dto = InscriptionStep2Dto::fromRequest($request);

            if (!InscriptionValidator::validateStep2($step2Dto)) {
                SessionManager::saveData('inscription_step2', $step2Dto->toArray());
                SessionManager::saveData('inscription_errors', InscriptionValidator::getErrors());
                header('Location: /inscription?step=2');
                exit;
            }

            SessionManager::saveData('inscription_step2', $step2Dto->toArray());
            header('Location: /inscription?step=3');
            exit;
        }

        if ($action === 'prev_3') {
            header('Location: /inscription?step=2');
            exit;
        }

        if ($action === 'next_3' || $action === 'skip_3') {
            $step1Data = SessionManager::getData('inscription_step1');
            $niveau = (string)($step1Data['niveau'] ?? '');
            $filesDto = InscriptionStep3FilesDto::fromRequest($request);

            if ($filesDto->hasAnyFile()) {
                if (!InscriptionValidator::validateStep3($filesDto, $niveau)) {
                    SessionManager::saveData('inscription_errors', InscriptionValidator::getErrors());
                    header('Location: /inscription?step=3');
                    exit;
                }

                $existingStaged = StagedFilesDto::fromSession(SessionManager::getData('inscription_step3_files'));
                $fileService = new FileUploadService();
                $sessionId = session_id() ?: 'default_session';
                $stagedFiles = $fileService->stageUploadedFiles($sessionId, $filesDto, $existingStaged, $niveau);
                SessionManager::saveData('inscription_step3_files', $stagedFiles->toArray());
            }

            header('Location: /inscription?step=4');
            exit;
        }

        if ($action === 'prev_4') {
            header('Location: /inscription?step=3');
            exit;
        }

        if ($action === 'submit') {
            $step1Data = SessionManager::getData('inscription_step1');
            $step2Data = SessionManager::getData('inscription_step2');
            $stagedFilesData = SessionManager::getData('inscription_step3_files');

            $step1Dto = InscriptionStep1Dto::fromSession($step1Data);
            $step2Dto = InscriptionStep2Dto::fromSession($step2Data);
            $stagedFilesDto = StagedFilesDto::fromSession($stagedFilesData);

            if (!$step1Dto || !$step2Dto || !InscriptionValidator::validateAll($step1Dto, $step2Dto, null, $stagedFilesDto, $step1Dto->niveau)) {
                SessionManager::saveData('inscription_errors', InscriptionValidator::getErrors());
                header('Location: /inscription?step=1');
                exit;
            }

            $pdo = Database::getInstance();
            $matricule = '';
            $fileService = new FileUploadService();

            try {
                $pdo->beginTransaction();

                $matricule = EleveRepository::genererMatricule();

                $telResp = $step2Dto->responsableTelephone;
                $nomResp = $step2Dto->responsableNom;
                $adrResp = $step2Dto->responsableAdresse;
                $emailResp = $step2Dto->responsableEmail;
                $bourse = $step2Dto->bourse ?: 'Aucune';

                $existingResponsable = ResponsableRepository::findByTelephone($telResp);

                if ($existingResponsable !== null) {
                    $idResponsable = $existingResponsable->getId();
                    $responsable = $existingResponsable;

                    if ((empty($existingResponsable->getEmail()) && !empty($emailResp)) ||
                        (empty($existingResponsable->getAdresse()) && !empty($adrResp))) {
                        ResponsableRepository::updateContactInfo($idResponsable, $adrResp ?: null, $emailResp ?: null);
                    }
                } else {
                    $responsable = new Responsable(
                        nomcomplet: $nomResp,
                        telephone: $telResp,
                        adresse: $adrResp,
                        email: $emailResp
                    );
                    $idResponsable = ResponsableRepository::create($responsable);
                }

                $prenom = $step1Dto->prenom;
                $nom = $step1Dto->nom;
                $nomComplet = trim($prenom . ' ' . $nom);
                $sexe = $step1Dto->sexe;
                $dateNaissance = new \DateTime($step1Dto->dateNaissance);
                $lieuNaissance = $step1Dto->lieuNaissance;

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

                $savedDocs = $fileService->persistEleveFiles($idEleve, $matricule, $stagedFilesDto);

                foreach ($savedDocs as $doc) {
                    if ($doc->getTypeDocument() === 'photos_identite') {
                        $updatePhotoSql = "UPDATE eleves SET photo = :photo WHERE id = :id";
                        $updateStmt = $pdo->prepare($updatePhotoSql);
                        $updateStmt->execute(['photo' => $doc->getCheminFichier(), 'id' => $idEleve]);
                        break;
                    }
                }

                $idClasse = $step1Dto->idClasse;
                if (!$idClasse) {
                    $idEtablissement = $step1Dto->idEtablissement > 0 ? $step1Dto->idEtablissement : 1;
                    $classeNonAffecteSql = "SELECT id FROM classes WHERE id_etablissement = :idEtablissement AND LOWER(nom) LIKE '%non affect%' LIMIT 1";
                    $cStmt = $pdo->prepare($classeNonAffecteSql);
                    $cStmt->execute(['idEtablissement' => $idEtablissement]);
                    $cRow = $cStmt->fetch(\PDO::FETCH_OBJ);
                    $idClasse = $cRow ? (int)$cRow->id : 3;
                }

                $anneeActive = AnneeRepository::getAnneeActive();
                $idAnnee = $anneeActive ? $anneeActive->getId() : 1;

                InscriptionRepository::create($idEleve, $idAnnee, $idClasse, 1, 'EN ATTENTE', $bourse);

                $pdo->commit();

                SessionManager::removeData('inscription_step1');
                SessionManager::removeData('inscription_step2');
                SessionManager::removeData('inscription_step3_files');
                SessionManager::removeData('inscription_errors');

                SessionManager::saveData('flash_success', "Le dossier d'inscription de {$nomComplet} (Matricule : {$matricule}) a été créé avec succès avec le statut « En étude ».");
                header('Location: /eleves');
                exit;

            } catch (\Throwable $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                if (!empty($matricule)) {
                    $fileService->cleanupEleveFiles($matricule);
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
