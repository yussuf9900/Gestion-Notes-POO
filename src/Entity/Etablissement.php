<?php

namespace App\Entity;

class Etablissement
{
    private int $id;
    private string $nom;

    public function __construct(string $nom)
    {
        $this->nom = $nom;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public static function toEntity(\stdClass|array $obj): self
    {
        if (is_array($obj)) {
            $obj = (object)$obj;
        }

        $nom = $obj->nometablissement ?? $obj->nom ?? '';
        $etablissement = new self(nom: $nom);

        if (isset($obj->etablissement_id)) {
            $etablissement->setId((int)$obj->etablissement_id);
        } elseif (isset($obj->id_etablissement)) {
            $etablissement->setId((int)$obj->id_etablissement);
        } elseif (isset($obj->id)) {
            $etablissement->setId((int)$obj->id);
        }

        return $etablissement;
    }
}
