<?php

declare(strict_types=1);

namespace App\Entity;

class Matiere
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

        $nom = $obj->nommatiere ?? $obj->nomMatiere ?? $obj->nom ?? '';
        $matiere = new self(nom: $nom);

        if (isset($obj->matiere_id)) {
            $matiere->setId((int)$obj->matiere_id);
        } elseif (isset($obj->id_matiere)) {
            $matiere->setId((int)$obj->id_matiere);
        } elseif (isset($obj->id)) {
            $matiere->setId((int)$obj->id);
        }

        return $matiere;
    }
}
