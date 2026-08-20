<?php

declare(strict_types=1);

namespace App\Entity;

class Responsable
{
    private int $id;
    private string $nomcomplet;
    private string $telephone;
    private string $adresse = '';
    private string $email = '';
    private string $bourse = 'Aucune';

    public function __construct(
        string $nomcomplet,
        string $telephone,
        string $adresse = '',
        string $email = '',
        string $bourse = 'Aucune'
    ) {
        $this->nomcomplet = $nomcomplet;
        $this->telephone = $telephone;
        $this->adresse = $adresse;
        $this->email = $email;
        $this->bourse = $bourse;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getNomComplet(): string
    {
        return $this->nomcomplet;
    }

    public function setNomComplet(string $nomcomplet): void
    {
        $this->nomcomplet = $nomcomplet;
    }

    public function getTelephone(): string
    {
        return $this->telephone;
    }

    public function setTelephone(string $telephone): void
    {
        $this->telephone = $telephone;
    }

    public function getAdresse(): string
    {
        return $this->adresse;
    }

    public function setAdresse(string $adresse): void
    {
        $this->adresse = $adresse;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getBourse(): string
    {
        return $this->bourse;
    }

    public function setBourse(string $bourse): void
    {
        $this->bourse = $bourse;
    }

    public static function toEntity(\stdClass|array $obj): self
    {
        if (is_array($obj)) {
            $obj = (object)$obj;
        }

        $prenom = $obj->prenomresponsable ?? $obj->prenom ?? '';
        $nom = $obj->nomresponsable ?? $obj->nom ?? '';
        $nomcomplet = trim($prenom . ' ' . $nom);
        if (empty($nomcomplet)) {
            $nomcomplet = $obj->nomcomplet ?? $obj->responsable_nom ?? '';
        }

        $telephone = $obj->numero ?? $obj->telephone ?? $obj->responsable_telephone ?? '';
        $adresse = $obj->adresse ?? $obj->responsable_adresse ?? '';
        $email = $obj->email ?? $obj->responsable_email ?? '';
        $bourse = $obj->bourse ?? 'Aucune';

        $responsable = new self(
            nomcomplet: $nomcomplet,
            telephone: $telephone,
            adresse: $adresse,
            email: $email,
            bourse: $bourse
        );

        if (isset($obj->responsable_id)) {
            $responsable->setId((int)$obj->responsable_id);
        } elseif (isset($obj->id_responsable)) {
            $responsable->setId((int)$obj->id_responsable);
        } elseif (isset($obj->id)) {
            $responsable->setId((int)$obj->id);
        }

        return $responsable;
    }
}
