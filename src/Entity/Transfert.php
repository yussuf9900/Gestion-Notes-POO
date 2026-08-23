<?php

namespace App\Entity;

class Transfert
{
    private int $id;
    private string $etablissement_sortant;
    private string $etablissement_entrant;
    private ?Inscription $inscription = null;
    private string $statut;

    public function __construct(
        string $etablissement_sortant,
        string $etablissement_entrant,
        ?Inscription $inscription = null,
        string $statut = 'EN ATTENTE'
    ) {
        $this->etablissement_sortant = $etablissement_sortant;
        $this->etablissement_entrant = $etablissement_entrant;
        $this->inscription = $inscription;
        $this->statut = $statut;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getEtablissementEntrant(): string
    {
        return $this->etablissement_entrant;
    }

    public function getEtablissementSortant(): string
    {
        return $this->etablissement_sortant;
    }

    public function getInscription(): ?Inscription
    {
        return $this->inscription;
    }

    public function getStatut(): string
    {
        return $this->statut;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setEtablissementEntrant(string $etablissement_entrant): void
    {
        $this->etablissement_entrant = $etablissement_entrant;
    }

    public function setEtablissementSortant(string $etablissement_sortant): void
    {
        $this->etablissement_sortant = $etablissement_sortant;
    }

    public function setStatut(string $statut): void
    {
        $this->statut = $statut;
    }

    public function setInscription(?Inscription $inscription): void
    {
        $this->inscription = $inscription;
    }

    public static function toEntity(\stdClass|array $obj): self
    {
        if (is_array($obj)) {
            $obj = (object)$obj;
        }

        $transfert = new self(
            etablissement_sortant: $obj->etablissement_sortant ?? '',
            etablissement_entrant: $obj->etablissement_entrant ?? '',
            inscription: (isset($obj->inscription_id) || isset($obj->id_inscription)) ? Inscription::toEntity($obj) : null,
            statut: $obj->statut ?? 'EN ATTENTE'
        );

        if (isset($obj->transfert_id)) {
            $transfert->setId((int)$obj->transfert_id);
        } elseif (isset($obj->id)) {
            $transfert->setId((int)$obj->id);
        }

        return $transfert;
    }
}
