<?php

namespace App\Entity;

class Annescolaire
{
    private int $id;
    private string $annee;
    private int $estActif;

    public function __construct(string $annee, int $estActif = 0)
    {
        $this->annee = $annee;
        $this->estActif = $estActif;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getAnnee(): string
    {
        return $this->annee;
    }

    public function getEstActif(): int
    {
        return $this->estActif;
    }

    public function isActif(): bool
    {
        return $this->estActif === 1;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setAnnee(string $annee): void
    {
        $this->annee = $annee;
    }

    public function setEstActif(int $estActif): void
    {
        $this->estActif = $estActif;
    }

    public static function toEntity(\stdClass|array $obj): self
    {
        if (is_array($obj)) {
            $obj = (object)$obj;
        }

        $annee = $obj->annee ?? '';
        $estActif = isset($obj->estactif)
            ? (int)$obj->estactif
            : (isset($obj->estActif) ? (int)$obj->estActif : 0);

        $as = new self(annee: $annee, estActif: $estActif);

        if (isset($obj->annee_id)) {
            $as->setId((int)$obj->annee_id);
        } elseif (isset($obj->id_annee)) {
            $as->setId((int)$obj->id_annee);
        } elseif (isset($obj->id)) {
            $as->setId((int)$obj->id);
        }

        return $as;
    }
}
