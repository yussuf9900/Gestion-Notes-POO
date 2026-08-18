<?php

namespace App\Model\Entity;

class Classes
{
    public ?int $id;
    public ?string $nom;
    public ?string $niveau;
    public ?Etablissements $etablissement;

    public function __construct(
        ?int $id = null,
        ?string $nom = null,
        ?string $niveau = null,
        ?Etablissements $etablissement = null
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->niveau = $niveau;
        $this->etablissement = $etablissement;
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

    public function getNiveau(): ?string
    {
        return $this->niveau;
    }

    public function setNiveau(?string $niveau): void
    {
        $this->niveau = $niveau;
    }

    public function getEtablissement(): ?Etablissements
    {
        return $this->etablissement;
    }

    public function setEtablissement(?Etablissements $etablissement): void
    {
        $this->etablissement = $etablissement;
    }
}
