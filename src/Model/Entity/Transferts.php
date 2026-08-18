<?php

namespace App\Model\Entity;

use DateTime;

class Transferts
{
    public ?int $id;
    public ?TypeTransferts $type_transfert;
    public ?Inscriptions $inscription;
    public ?string $etablissement_origine;
    public ?string $etablissement_destination;
    public ?string $motif;
    public ?DateTime $date_transfert;

    public function __construct(
        ?int $id = null,
        ?TypeTransferts $type_transfert = null,
        ?Inscriptions $inscription = null,
        ?string $etablissement_origine = null,
        ?string $etablissement_destination = null,
        ?string $motif = null,
        ?DateTime $date_transfert = null
    ) {
        $this->id = $id;
        $this->type_transfert = $type_transfert;
        $this->inscription = $inscription;
        $this->etablissement_origine = $etablissement_origine;
        $this->etablissement_destination = $etablissement_destination;
        $this->motif = $motif;
        $this->date_transfert = $date_transfert;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getTypeTransfert(): ?TypeTransferts
    {
        return $this->type_transfert;
    }

    public function setTypeTransfert(?TypeTransferts $type_transfert): void
    {
        $this->type_transfert = $type_transfert;
    }

    public function getInscription(): ?Inscriptions
    {
        return $this->inscription;
    }

    public function setInscription(?Inscriptions $inscription): void
    {
        $this->inscription = $inscription;
    }

    public function getEtablissementOrigine(): ?string
    {
        return $this->etablissement_origine;
    }

    public function setEtablissementOrigine(?string $etablissement_origine): void
    {
        $this->etablissement_origine = $etablissement_origine;
    }

    public function getEtablissementDestination(): ?string
    {
        return $this->etablissement_destination;
    }

    public function setEtablissementDestination(?string $etablissement_destination): void
    {
        $this->etablissement_destination = $etablissement_destination;
    }

    public function getMotif(): ?string
    {
        return $this->motif;
    }

    public function setMotif(?string $motif): void
    {
        $this->motif = $motif;
    }

    public function getDateTransfert(): ?DateTime
    {
        return $this->date_transfert;
    }

    public function setDateTransfert(?DateTime $date_transfert): void
    {
        $this->date_transfert = $date_transfert;
    }
}
