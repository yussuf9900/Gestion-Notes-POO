<?php

namespace App\Model\Entity;

class Roles
{
    public ?int $id;
    public ?string $libelle;

    public function __construct(
        ?int $id = null,
        ?string $libelle = null
    ) {
        $this->id = $id;
        $this->libelle = $libelle;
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
}
