<?php

declare(strict_types=1);

namespace App\Dto\View;

use App\Dto\InscriptionStep1Dto;
use App\Dto\InscriptionStep2Dto;
use App\Dto\SelectOptionDto;
use App\Dto\StagedFilesDto;

class InscriptionViewDto
{
    public readonly string $stepperHtml;
    public readonly string $currentStepPartial;

    public readonly FormFieldViewDto $prenomField;
    public readonly FormFieldViewDto $nomField;
    public readonly FormFieldViewDto $sexeField;
    public readonly FormFieldViewDto $dateNaissanceField;
    public readonly FormFieldViewDto $lieuNaissanceField;
    public readonly FormFieldViewDto $idEtablissementField;
    public readonly FormFieldViewDto $niveauField;
    public readonly FormFieldViewDto $idClasseField;

    public readonly FormFieldViewDto $responsableNomField;
    public readonly FormFieldViewDto $responsableTelephoneField;
    public readonly FormFieldViewDto $responsableEmailField;
    public readonly FormFieldViewDto $responsableAdresseField;
    public readonly FormFieldViewDto $bourseField;

    public function __construct(
        public readonly int $step,
        public readonly InscriptionStep1Dto $step1,
        public readonly InscriptionStep2Dto $step2,
        public readonly StagedFilesDto $stagedFiles,
        public readonly array $errors,
        public readonly array $etablissementOptions,
        public readonly array $sexeOptions,
        public readonly array $niveauOptions,
        public readonly array $classeOptions,
        public readonly array $bourseOptions,
        public readonly array $documents,
        public readonly string $nomComplet,
        public readonly string $initiales,
        public readonly string $etablissementNom,
        public readonly string $classeNom,
        public readonly string $niveauNom,
        public readonly string $dateNaissanceFormatted,
        public readonly string $lieuNaissance,
        public readonly string $responsableNom,
        public readonly string $responsableTelephone,
        public readonly string $responsableEmail,
        public readonly string $responsableAdresse,
        public readonly string $bourse,
        public readonly string $piecesFourniesText,
        public readonly array $etablissementCards = [],
        public readonly array $niveauxByEtablissement = [],
        public readonly array $classesByEtablissement = [],
        ?string $stepperHtml = null,
        ?string $currentStepPartial = null
    ) {
        $this->stepperHtml = $stepperHtml ?? (new StepperViewDto($this->step))->html;

        $stepPartialMap = [
            1 => 'steps/step_1_identite.php',
            2 => 'steps/step_2_responsable.php',
            3 => 'steps/step_3_justificatifs.php',
            4 => 'steps/step_4_validation.php',
        ];
        $this->currentStepPartial = $currentStepPartial ?? ($stepPartialMap[$this->step] ?? 'steps/step_1_identite.php');

        $this->prenomField = new FormFieldViewDto($this->step1->prenom, $this->getError('prenom'));
        $this->nomField = new FormFieldViewDto($this->step1->nom, $this->getError('nom'));
        $this->sexeField = new FormFieldViewDto($this->step1->sexe, $this->getError('sexe'));
        $this->dateNaissanceField = new FormFieldViewDto($this->step1->dateNaissance, $this->getError('date_naissance'));
        $this->lieuNaissanceField = new FormFieldViewDto($this->step1->lieuNaissance, $this->getError('lieu_naissance'));
        $this->idEtablissementField = new FormFieldViewDto((string)$this->step1->idEtablissement, $this->getError('id_etablissement'));
        $this->niveauField = new FormFieldViewDto($this->step1->niveau, $this->getError('niveau'));
        $this->idClasseField = new FormFieldViewDto((string)($this->step1->idClasse ?? ''), $this->getError('id_classe'));

        $this->responsableNomField = new FormFieldViewDto($this->step2->responsableNom, $this->getError('responsable_nom'));
        $this->responsableTelephoneField = new FormFieldViewDto($this->step2->responsableTelephone, $this->getError('responsable_telephone'));
        $this->responsableEmailField = new FormFieldViewDto($this->step2->responsableEmail, $this->getError('responsable_email'));
        $this->responsableAdresseField = new FormFieldViewDto($this->step2->responsableAdresse, $this->getError('responsable_adresse'));
        $this->bourseField = new FormFieldViewDto($this->step2->bourse, $this->getError('bourse'));
    }

    public function getError(string $field): ?string
    {
        return $this->errors[$field] ?? null;
    }

    public function hasError(string $field): bool
    {
        return isset($this->errors[$field]);
    }
}
