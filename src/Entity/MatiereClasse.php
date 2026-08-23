<?php

declare(strict_types=1);

namespace App\Entity;

class MatiereClasse
{
    private int $id;
    private Classe $classe;
    private Matiere $matiere;

    public function __construct(Classe $classe, Matiere $matiere)
    {
        $this->classe = $classe;
        $this->matiere = $matiere;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getClasse(): Classe
    {
        return $this->classe;
    }

    public function getMatiere(): Matiere
    {
        return $this->matiere;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setClasse(Classe $classe): void
    {
        $this->classe = $classe;
    }

    public function setMatiere(Matiere $matiere): void
    {
        $this->matiere = $matiere;
    }

    public static function toEntity(\stdClass|array $obj): self
    {
        if (is_array($obj)) {
            $obj = (object)$obj;
        }

        $mc = new self(
            classe: Classe::toEntity($obj),
            matiere: Matiere::toEntity($obj)
        );

        if (isset($obj->matiere_classe_id)) {
            $mc->setId((int)$obj->matiere_classe_id);
        } elseif (isset($obj->id)) {
            $mc->setId((int)$obj->id);
        }

        return $mc;
    }
}
