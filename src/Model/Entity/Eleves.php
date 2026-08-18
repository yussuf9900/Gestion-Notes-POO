<?php

namespace App\Model\Entity;

use DateTime;

class Eleves
{
    public ?int $id;
    public ?string $matricule;
    public ?string $nom;
    public ?string $prenom;
    public ?DateTime $date_naissance;
    public ?Roles $role;
    public ?Tuteurs $tuteur;

    public function __construct(
        ?int $id = null,
        ?string $matricule = null,
        ?string $nom = null,
        ?string $prenom = null,
        ?DateTime $date_naissance = null,
        ?Roles $role = null,
        ?Tuteurs $tuteur = null
    ) {
        $this->id = $id;
        $this->matricule = $matricule;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->date_naissance = $date_naissance;
        $this->role = $role;
        $this->tuteur = $tuteur;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getMatricule(): ?string
    {
        return $this->matricule;
    }

    public function setMatricule(?string $matricule): void
    {
        $this->matricule = $matricule;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): void
    {
        $this->nom = $nom;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(?string $prenom): void
    {
        $this->prenom = $prenom;
    }

    public function getNomComplet(): string
    {
        return trim(($this->prenom ?? '') . ' ' . ($this->nom ?? ''));
    }

    public function getDateNaissance(): ?DateTime
    {
        return $this->date_naissance;
    }

    public function setDateNaissance(?DateTime $date_naissance): void
    {
        $this->date_naissance = $date_naissance;
    }

    public function getRole(): ?Roles
    {
        return $this->role;
    }

    public function setRole(?Roles $role): void
    {
        $this->role = $role;
    }

    public function getTuteur(): ?Tuteurs
    {
        return $this->tuteur;
    }

    public function setTuteur(?Tuteurs $tuteur): void
    {
        $this->tuteur = $tuteur;
    }
}
