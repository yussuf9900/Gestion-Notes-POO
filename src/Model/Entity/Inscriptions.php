<?php

namespace App\Model\Entity;

use DateTime;

class Inscriptions
{
    public ?int $id;
    public ?Eleves $eleve;
    public ?Classes $classe;
    public ?AnneesScolaires $annee_scolaire;
    public ?Etablissements $etablissement;
    public ?DateTime $date_inscription;
    public ?StatutEleves $statut_eleve;

    public function __construct(
        ?int $id = null,
        ?Eleves $eleve = null,
        ?Classes $classe = null,
        ?AnneesScolaires $annee_scolaire = null,
        ?Etablissements $etablissement = null,
        ?DateTime $date_inscription = null,
        ?StatutEleves $statut_eleve = null
    ) {
        $this->id = $id;
        $this->eleve = $eleve;
        $this->classe = $classe;
        $this->annee_scolaire = $annee_scolaire;
        $this->etablissement = $etablissement;
        $this->date_inscription = $date_inscription;
        $this->statut_eleve = $statut_eleve;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getEleve(): ?Eleves
    {
        return $this->eleve;
    }

    public function setEleve(?Eleves $eleve): void
    {
        $this->eleve = $eleve;
    }

    public function getClasse(): ?Classes
    {
        return $this->classe;
    }

    public function setClasse(?Classes $classe): void
    {
        $this->classe = $classe;
    }

    public function getAnneeScolaire(): ?AnneesScolaires
    {
        return $this->annee_scolaire;
    }

    public function setAnneeScolaire(?AnneesScolaires $annee_scolaire): void
    {
        $this->annee_scolaire = $annee_scolaire;
    }

    public function getEtablissement(): ?Etablissements
    {
        return $this->etablissement;
    }

    public function setEtablissement(?Etablissements $etablissement): void
    {
        $this->etablissement = $etablissement;
    }

    public function getDateInscription(): ?DateTime
    {
        return $this->date_inscription;
    }

    public function setDateInscription(?DateTime $date_inscription): void
    {
        $this->date_inscription = $date_inscription;
    }

    public function getStatutEleve(): ?StatutEleves
    {
        return $this->statut_eleve;
    }

    public function setStatutEleve(?StatutEleves $statut_eleve): void
    {
        $this->statut_eleve = $statut_eleve;
    }
}
