<?php

namespace App\Model\Entity;

class TypeTransferts
{
    public ?int $id;
    public ?string $nom;

    public function __construct(
        ?int $id = null,
        ?string $nom = null
    ) {
        $this->id = $id;
        $this->nom = $nom;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): void
    {
        $this->nom = $nom;
    }
}
