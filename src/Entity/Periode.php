<?php

declare(strict_types=1);

namespace App\Entity;

class Periode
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

        $nom = $obj->nomperiode ?? $obj->nomPeriode ?? $obj->nom ?? '';
        $periode = new self(nom: $nom);

        if (isset($obj->periode_id)) {
            $periode->setId((int)$obj->periode_id);
        } elseif (isset($obj->id_periode)) {
            $periode->setId((int)$obj->id_periode);
        } elseif (isset($obj->id)) {
            $periode->setId((int)$obj->id);
        }

        return $periode;
    }
}
