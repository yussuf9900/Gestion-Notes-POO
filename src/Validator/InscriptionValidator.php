<?php

declare(strict_types=1);

namespace App\Validator;

use App\Dto\InscriptionStep1Dto;
use App\Dto\InscriptionStep2Dto;
use App\Dto\InscriptionStep3FilesDto;
use App\Dto\StagedFilesDto;
use App\Dto\UploadedFileDto;
use App\Repository\ClasseRepository;
use App\Repository\EtablissementRepository;
use App\Rule\AgeForNiveauRule;
use App\Rule\AlphaRule;
use App\Rule\DateFormatRule;
use App\Rule\DocumentFileRule;
use App\Rule\EmailRule;
use App\Rule\ImageFileRule;
use App\Rule\InListRule;
use App\Rule\MinLengthRule;
use App\Rule\NiveauForEtablissementRule;
use App\Rule\PdfOrImageFileRule;
use App\Rule\RequiredRule;
use App\Rule\TelephoneRule;
use App\Service\DocumentRequirementHelper;

class InscriptionValidator
{
    private static array $errors = [];

    public static function getErrors(): array
    {
        return self::$errors;
    }

    public static function hasErrors(): bool
    {
        return !empty(self::$errors);
    }

    public static function getError(string $field): ?string
    {
        return self::$errors[$field] ?? null;
    }

    public static function addError(string $field, string $message): void
    {
        if (!isset(self::$errors[$field])) {
            self::$errors[$field] = $message;
        }
    }

    public static function clearErrors(): void
    {
        self::$errors = [];
    }

    public static function validateStep1(InscriptionStep1Dto $dto, bool $clear = true): bool
    {
        if ($clear) {
            self::clearErrors();
        }

        $required = new RequiredRule();
        $minLength2 = new MinLengthRule(2);
        $alpha = new AlphaRule();

        if (!$required->validate($dto->prenom)) {
            self::addError('prenom', 'Le prénom de l\'élève est obligatoire.');
        } elseif (!$minLength2->validate($dto->prenom)) {
            self::addError('prenom', $minLength2->getMessage('prénom'));
        } elseif (!$alpha->validate($dto->prenom)) {
            self::addError('prenom', $alpha->getMessage('prénom'));
        }

        if (!$required->validate($dto->nom)) {
            self::addError('nom', 'Le nom de l\'élève est obligatoire.');
        } elseif (!$minLength2->validate($dto->nom)) {
            self::addError('nom', $minLength2->getMessage('nom'));
        } elseif (!$alpha->validate($dto->nom)) {
            self::addError('nom', $alpha->getMessage('nom'));
        }

        $sexeRule = new InListRule(['Masculin', 'Féminin', 'M', 'F']);
        if (!$required->validate($dto->sexe)) {
            self::addError('sexe', 'Veuillez sélectionner le sexe.');
        } elseif (!$sexeRule->validate($dto->sexe)) {
            self::addError('sexe', 'Le sexe sélectionné est invalide.');
        }

        $dateRule = new DateFormatRule();
        $dateValid = false;
        if (!$required->validate($dto->dateNaissance)) {
            self::addError('date_naissance', 'La date de naissance est obligatoire.');
        } elseif (!$dateRule->validate($dto->dateNaissance)) {
            self::addError('date_naissance', $dateRule->getMessage('date de naissance'));
        } else {
            $dateValid = true;
        }

        if (!$required->validate($dto->lieuNaissance)) {
            self::addError('lieu_naissance', 'Le lieu de naissance est obligatoire.');
        } elseif (!$minLength2->validate($dto->lieuNaissance)) {
            self::addError('lieu_naissance', $minLength2->getMessage('lieu de naissance'));
        }

        $etab = null;
        if ($dto->idEtablissement <= 0 || !($etab = EtablissementRepository::getById($dto->idEtablissement))) {
            self::addError('id_etablissement', 'Veuillez sélectionner un établissement valide.');
        }

        $niveauRule = new NiveauForEtablissementRule($dto->idEtablissement);
        if (!$required->validate($dto->niveau)) {
            self::addError('niveau', 'Veuillez sélectionner un niveau.');
        } elseif (!$niveauRule->validate($dto->niveau)) {
            self::addError('niveau', $niveauRule->getMessage('niveau'));
        }

        if ($dateValid && !empty($dto->niveau) && !isset(self::$errors['date_naissance']) && !isset(self::$errors['niveau'])) {
            $ageRule = new AgeForNiveauRule($dto->niveau);
            if (!$ageRule->validate($dto->dateNaissance)) {
                self::addError('date_naissance', $ageRule->getMessage('date de naissance'));
            }
        }

        if ($dto->idClasse !== null && $dto->idClasse > 0) {
            $classe = ClasseRepository::getById($dto->idClasse);
            if (!$classe) {
                self::addError('id_classe', 'La classe sélectionnée est invalide.');
            } elseif ($dto->idEtablissement > 0 && $classe->getEtablissement()->getId() !== $dto->idEtablissement) {
                self::addError('id_classe', 'La classe sélectionnée n\'appartient pas à l\'établissement choisi.');
            } elseif (!empty($dto->niveau) && !empty($classe->getNiveau()) && !str_contains(mb_strtolower($classe->getNom(), 'UTF-8'), 'non affect') && $classe->getNiveau() !== $dto->niveau) {
                self::addError('id_classe', "La classe sélectionnée (\"{$classe->getNom()}\") ne correspond pas au niveau choisi (\"{$dto->niveau}\").");
            }
        }

        return !self::hasErrors();
    }

    public static function validateStep2(InscriptionStep2Dto $dto, bool $clear = true): bool
    {
        if ($clear) {
            self::clearErrors();
        }

        $required = new RequiredRule();
        $minLength3 = new MinLengthRule(3);

        if (!$required->validate($dto->responsableNom)) {
            self::addError('responsable_nom', 'Le nom complet du responsable est obligatoire.');
        } elseif (!$minLength3->validate($dto->responsableNom)) {
            self::addError('responsable_nom', $minLength3->getMessage('nom du responsable'));
        }

        $telRule = new TelephoneRule();
        if (!$required->validate($dto->responsableTelephone)) {
            self::addError('responsable_telephone', 'Le numéro de téléphone est obligatoire.');
        } elseif (!$telRule->validate($dto->responsableTelephone)) {
            self::addError('responsable_telephone', $telRule->getMessage('téléphone'));
        }

        if (!empty($dto->responsableEmail)) {
            $emailRule = new EmailRule();
            if (!$emailRule->validate($dto->responsableEmail)) {
                self::addError('responsable_email', $emailRule->getMessage('email'));
            }
        }

        $bourseRule = new InListRule([
            'Aucune',
            'Bourse entière',
            'Demi-bourse',
            'Tiers de bourse',
            'Bourse entière (100%)',
            'Demi-bourse (50%)',
            'Tiers de bourse (33%)'
        ]);
        if (!empty($dto->bourse) && !$bourseRule->validate($dto->bourse)) {
            self::addError('bourse', 'Le type de bourse sélectionné est invalide.');
        }

        return !self::hasErrors();
    }

    public static function validateStep3(InscriptionStep3FilesDto $filesDto, string $niveau, bool $clear = true): bool
    {
        if ($clear) {
            self::clearErrors();
        }

        $docRule = new DocumentFileRule();
        $imageRule = new ImageFileRule();
        $pdfOrImageRule = new PdfOrImageFileRule();

        $activeKeys = DocumentRequirementHelper::getActiveDocumentKeys($niveau);

        foreach ($activeKeys as $key) {
            $file = $filesDto->getFile($key);
            if ($file === null || !$file->hasFile()) {
                continue;
            }

            $fileArray = $file->toArray();
            $definition = DocumentRequirementHelper::getDefinition($key);
            $label = $definition ? $definition['label'] : $key;

            if ($key === 'photos_identite') {
                if (!$imageRule->validate($fileArray)) {
                    self::addError($key, $imageRule->getMessage($label));
                }
            } elseif ($key === 'extrait_naissance') {
                if (!$pdfOrImageRule->validate($fileArray)) {
                    self::addError($key, $pdfOrImageRule->getMessage($label));
                }
            } else {
                if (!$docRule->validate($fileArray)) {
                    self::addError($key, $docRule->getMessage($label));
                }
            }
        }

        return !self::hasErrors();
    }

    public static function validateAll(
        InscriptionStep1Dto $step1,
        InscriptionStep2Dto $step2,
        ?InscriptionStep3FilesDto $filesDto = null,
        ?StagedFilesDto $stagedFiles = null,
        string $niveau = ''
    ): bool {
        self::clearErrors();
        self::validateStep1($step1, false);
        self::validateStep2($step2, false);

        if ($filesDto !== null && !empty($niveau)) {
            self::validateStep3($filesDto, $niveau, false);
        }

        return !self::hasErrors();
    }
}
