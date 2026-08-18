<?php

namespace App\Model\Entity;

class Utilisateurs
{
    public ?int $id;
    public ?string $prenom;
    public ?string $nom;
    public ?string $email;
    public ?string $mot_de_passe;
    public ?Roles $role;
    public ?Etablissements $etablissement;

    public function __construct(
        ?int $id = null,
        ?string $prenom = null,
        ?string $nom = null,
        ?string $email = null,
        ?string $mot_de_passe = null,
        ?Roles $role = null,
        ?Etablissements $etablissement = null
    ) {
        $this->id = $id;
        $this->prenom = $prenom;
        $this->nom = $nom;
        $this->email = $email;
        $this->mot_de_passe = $mot_de_passe;
        $this->role = $role;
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

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(?string $prenom): void
    {
        $this->prenom = $prenom;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): void
    {
        $this->nom = $nom;
    }

    public function getNomComplet(): string
    {
        return trim(($this->prenom ?? '') . ' ' . ($this->nom ?? ''));
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function getMotDePasse(): ?string
    {
        return $this->mot_de_passe;
    }

    public function setMotDePasse(?string $mot_de_passe): void
    {
        $this->mot_de_passe = $mot_de_passe;
    }

    public function getRole(): ?Roles
    {
        return $this->role;
    }

    public function setRole(?Roles $role): void
    {
        $this->role = $role;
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
