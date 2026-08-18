<?php

namespace App\Entity;

class Responsable
{
    private int $id;
    private string $nomcomplet;
    private string $telephone;
    private string $adresse = '';

    public function __construct(string $nomcomplet, string $telephone, string $adresse = '')
    {
        $this->nomcomplet = $nomcomplet;
        $this->telephone = $telephone;
        $this->adresse = $adresse;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNomComplet(): string
    {
        return $this->nomcomplet;
    }

    public function getTelephone(): string
    {
        return $this->telephone;
    }

    public function getAdresse(): string
    {
        return $this->adresse;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setNomComplet(string $nomcomplet): void
    {
        $this->nomcomplet = $nomcomplet;
    }

    public function setTelephone(string $telephone): void
    {
        $this->telephone = $telephone;
    }

    public function setAdresse(string $adresse): void
    {
        $this->adresse = $adresse;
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
            $nomcomplet = $obj->nomcomplet ?? '';
        }

        $telephone = $obj->numero ?? $obj->telephone ?? '';
        $adresse = $obj->adresse ?? '';

        $responsable = new self(
            nomcomplet: $nomcomplet,
            telephone: $telephone,
            adresse: $adresse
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
