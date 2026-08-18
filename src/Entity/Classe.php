<?php

namespace App\Entity;

class Classe
{
    private int $id;
    private string $nom;
    private Etablissement $etablissement;

    public function __construct(string $nom, Etablissement $etablissement)
    {
        $this->nom = $nom;
        $this->etablissement = $etablissement;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getEtablissement(): Etablissement
    {
        return $this->etablissement;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public function setEtablissement(Etablissement $etablissement): void
    {
        $this->etablissement = $etablissement;
    }

    public static function toEntity(\stdClass|array $obj): self
    {
        if (is_array($obj)) {
            $obj = (object)$obj;
        }

        $nom = $obj->classe ?? $obj->nomclasse ?? $obj->nom ?? '';
        $classe = new self(
            nom: $nom,
            etablissement: Etablissement::toEntity($obj)
        );

        if (isset($obj->classe_id)) {
            $classe->setId((int)$obj->classe_id);
        } elseif (isset($obj->id_classe)) {
            $classe->setId((int)$obj->id_classe);
        } elseif (isset($obj->id)) {
            $classe->setId((int)$obj->id);
        }

        return $classe;
    }
}
