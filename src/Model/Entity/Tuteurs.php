<?php

namespace App\Model\Entity;

class Tuteurs
{
    public ?int $id;
    public ?string $nom_complet;
    public ?string $telephone;

    public function __construct(
        ?int $id = null,
        ?string $nom_complet = null,
        ?string $telephone = null
    ) {
        $this->id = $id;
        $this->nom_complet = $nom_complet;
        $this->telephone = $telephone;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getNomComplet(): ?string
    {
        return $this->nom_complet;
    }

    public function setNomComplet(?string $nom_complet): void
    {
        $this->nom_complet = $nom_complet;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(?string $telephone): void
    {
        $this->telephone = $telephone;
    }
}
