<?php

declare(strict_types=1);

namespace App\Rule;

use App\Entity\Etablissement;
use App\Repository\EtablissementRepository;

class NiveauForEtablissementRule implements RuleInterface
{
    private int $idEtablissement;
    private ?Etablissement $etablissement = null;
    private array $allowedNiveaux = [];

    public function __construct(int $idEtablissement)
    {
        $this->idEtablissement = $idEtablissement;
        if ($this->idEtablissement > 0) {
            $this->etablissement = EtablissementRepository::getById($this->idEtablissement);
            if ($this->etablissement !== null) {
                $this->allowedNiveaux = $this->etablissement->getNiveauxAutorises();
            }
        }
    }

    public function validate(mixed $value): bool
    {
        if ($value === null || !is_string($value) || trim($value) === '') {
            return false;
        }

        if (empty($this->allowedNiveaux)) {
            return true;
        }

        return in_array(trim($value), $this->allowedNiveaux, true);
    }

    public function getMessage(string $field): string
    {
        $nomEtab = $this->etablissement ? $this->etablissement->getNom() : 'cet établissement';
        $typeEtab = $this->etablissement ? ' (type ' . $this->etablissement->getType() . ')' : '';
        $liste = implode(', ', $this->allowedNiveaux);
        return "Le niveau sélectionné n'est pas dispensé dans l'établissement \"{$nomEtab}\"{$typeEtab}. Niveaux autorisés : {$liste}.";
    }

    public function getAllowedNiveaux(): array
    {
        return $this->allowedNiveaux;
    }
}
