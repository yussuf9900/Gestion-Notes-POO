<?php

namespace App\Model\Entity;

use DateTime;

class AnneesScolaires
{
    public ?int $id;
    public ?string $libelle;
    public ?bool $est_active;
    public ?DateTime $created_at;

    public function __construct(
        ?int $id = null,
        ?string $libelle = null,
        ?bool $est_active = false,
        ?DateTime $created_at = null
    ) {
        $this->id = $id;
        $this->libelle = $libelle;
        $this->est_active = $est_active;
        $this->created_at = $created_at;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getLibelle(): ?string
    {
        return $this->libelle;
    }

    public function setLibelle(?string $libelle): void
    {
        $this->libelle = $libelle;
    }

    public function isEstActive(): ?bool
    {
        return $this->est_active;
    }

    public function setEstActive(?bool $est_active): void
    {
        $this->est_active = $est_active;
    }

    public function getCreatedAt(): ?DateTime
    {
        return $this->created_at;
    }

    public function setCreatedAt(?DateTime $created_at): void
    {
        $this->created_at = $created_at;
    }
}
