<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Controller;
use App\Core\Request;
use App\Core\SessionManager;
use App\Dto\SelectOptionDto;
use App\Dto\View\NoteIndexViewDto;
use App\Dto\View\NoteItemViewDto;
use App\Repository\AnneeRepository;
use App\Repository\ClasseRepository;
use App\Repository\EvaluationRepository;
use App\Repository\MatiereRepository;
use App\Repository\PeriodeRepository;

class NoteController extends Controller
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
        $anneeId = $anneeActive ? $anneeActive->getId() : 1;
        $anneeNom = $anneeActive ? $anneeActive->getAnnee() : '2026-2027';

        $classes = ClasseRepository::getActiveClasses();
        $validClasseIds = array_map(fn($c) => $c->getId(), $classes);

        $selectedClasseId = (int)($request->query('classe_id') ?? $request->query('classe') ?? ($validClasseIds[0] ?? 1));
        if (!in_array($selectedClasseId, $validClasseIds, true) && !empty($validClasseIds)) {
            $selectedClasseId = $validClasseIds[0];
        }

        $matieres = MatiereRepository::getByClasseId($selectedClasseId);
        $validMatiereIds = array_map(fn($m) => $m->getId(), $matieres);

        $selectedMatiereId = (int)($request->query('matiere_id') ?? $request->query('matiere') ?? ($validMatiereIds[0] ?? 1));
        if (!in_array($selectedMatiereId, $validMatiereIds, true) && !empty($validMatiereIds)) {
            $selectedMatiereId = $validMatiereIds[0];
        }

        $periodes = PeriodeRepository::getAll();
        $validPeriodeIds = array_map(fn($p) => $p->getId(), $periodes);

        $selectedPeriodeId = (int)($request->query('periode_id') ?? $request->query('periode') ?? ($validPeriodeIds[0] ?? 1));
        if (!in_array($selectedPeriodeId, $validPeriodeIds, true) && !empty($validPeriodeIds)) {
            $selectedPeriodeId = $validPeriodeIds[0];
        }

        $evaluations = EvaluationRepository::getElevesNotes($anneeId, $selectedClasseId, $selectedMatiereId, $selectedPeriodeId);
        $moyenneClasseMatiere = EvaluationRepository::getMoyenneClasseMatiere($anneeId, $selectedClasseId, $selectedMatiereId, $selectedPeriodeId);
        $moyenneGeneraleClasse = EvaluationRepository::getMoyenneGeneraleClasse($anneeId, $selectedClasseId, $selectedPeriodeId);

        $flashSuccess = SessionManager::getData('flash_success');
        if ($flashSuccess) {
            SessionManager::removeData('flash_success');
        }

        $flashError = SessionManager::getData('flash_error');
        if ($flashError) {
            SessionManager::removeData('flash_error');
        }

        $classeOptions = [];
        foreach ($classes as $cls) {
            $etabNom = $cls->getEtablissement() ? ' — ' . $cls->getEtablissement()->getNom() : '';
            $label = $cls->getNom() . ($cls->getNiveau() ? ' (' . $cls->getNiveau() . ')' : '') . $etabNom;
            $classeOptions[] = new SelectOptionDto((string)$cls->getId(), $label, $cls->getId() === $selectedClasseId);
        }

        $matiereOptions = [];
        foreach ($matieres as $mat) {
            $matiereOptions[] = new SelectOptionDto((string)$mat->getId(), $mat->getNom(), $mat->getId() === $selectedMatiereId);
        }

        $periodeOptions = [];
        foreach ($periodes as $per) {
            $periodeOptions[] = new SelectOptionDto((string)$per->getId(), $per->getNom(), $per->getId() === $selectedPeriodeId);
        }

        $items = [];
        foreach ($evaluations as $idx => $eval) {
            $inscription = $eval->getInscription();
            $eleve = $inscription->getEleve();
            $app = $eval->getAppreciation();

            $mots = explode(' ', trim($eleve->getNomComplet()));
            $initiales = '';
            foreach ($mots as $m) {
                if (!empty($m)) {
                    $initiales .= mb_substr($m, 0, 1, 'UTF-8');
                }
            }
            $initiales = strtoupper(mb_substr($initiales, 0, 2, 'UTF-8')) ?: 'EL';

            $items[] = new NoteItemViewDto(
                index: $idx + 1,
                inscriptionId: $inscription->getId(),
                initiales: $initiales,
                nomComplet: $eleve->getNomComplet(),
                matricule: $eleve->getMatricule(),
                devoir1: $eval->getDevoir1(),
                devoir2: $eval->getDevoir2(),
                composition: $eval->getComposition(),
                moyenne: $eval->getMoyenne(),
                appreciationLabel: $app['label'],
                appreciationClass: $app['cls']
            );
        }

        $viewDto = new NoteIndexViewDto(
            anneeActiveNom: $anneeNom,
            userNomComplet: $userNomComplet,
            userRole: $userRole,
            userInitiales: $userInitiales,
            classeOptions: $classeOptions,
            matiereOptions: $matiereOptions,
            periodeOptions: $periodeOptions,
            selectedClasseId: $selectedClasseId,
            selectedMatiereId: $selectedMatiereId,
            selectedPeriodeId: $selectedPeriodeId,
            moyenneClasseMatiere: $moyenneClasseMatiere,
            moyenneGeneraleClasse: $moyenneGeneraleClasse,
            items: $items,
            hasFlashSuccess: !empty($flashSuccess),
            flashSuccess: $flashSuccess,
            hasFlashError: !empty($flashError),
            flashError: $flashError
        );

        $this->renderView('notes/index', $viewDto);
    }

    public function save(Request $request): void
    {
        if (!SessionManager::isConnected()) {
            header('Location: /login');
            exit;
        }

        if ($request->isPost()) {
            $classeId = (int)($request->post('classe_id') ?? 1);
            $matiereId = (int)($request->post('matiere_id') ?? 1);
            $periodeId = (int)($request->post('periode_id') ?? 1);
            $notes = (array)($request->post('notes') ?? []);

            $success = EvaluationRepository::saveNotes($matiereId, $periodeId, $notes);

            if ($success) {
                SessionManager::saveData('flash_success', 'Les notes ont été enregistrées avec succès en base de données.');
            } else {
                SessionManager::saveData('flash_error', 'Une erreur est survenue lors de l\'enregistrement des notes.');
            }

            header("Location: /notes?classe_id={$classeId}&matiere_id={$matiereId}&periode_id={$periodeId}");
            exit;
        }

        header('Location: /notes');
        exit;
    }
}
