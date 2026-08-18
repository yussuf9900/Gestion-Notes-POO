<?php

namespace App\Entity;

class Eleve
{
    private int $id;
    private string $nomcomplet;
    private string $matricule;
    private Responsable $responsable;
    private \DateTime $dateNaissance;

    public function __construct(string $nomcomplet, string $matricule, Responsable $responsable, \DateTime $dateNaissance)
    {
        $this->nomcomplet = $nomcomplet;
        $this->matricule = $matricule;
        $this->responsable = $responsable;
        $this->dateNaissance = $dateNaissance;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNomComplet(): string
    {
        return $this->nomcomplet;
    }

    public function getMatricule(): string
    {
        return $this->matricule;
    }

    public function getResponsable(): Responsable
    {
        return $this->responsable;
    }

    public function getDateNaissance(): \DateTime
    {
        return $this->dateNaissance;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setNomComplet(string $nomcomplet): void
    {
        $this->nomcomplet = $nomcomplet;
    }

    public function setMatricule(string $matricule): void
    {
        $this->matricule = $matricule;
    }

    public function setResponsable(Responsable $responsable): void
    {
        $this->responsable = $responsable;
    }

    public function setDateNaissance(\DateTime $dateNaissance): void
    {
        $this->dateNaissance = $dateNaissance;
    }

    public static function toEntity(\stdClass|array $obj): self
    {
        if (is_array($obj)) {
            $obj = (object)$obj;
        }

        $dateNaissance = !empty($obj->date_naissance)
            ? new \DateTime($obj->date_naissance)
            : new \DateTime('2000-01-01');

        $eleve = new self(
            nomcomplet: $obj->nomcomplet ?? '',
            matricule: $obj->matricule ?? '',
            responsable: Responsable::toEntity($obj),
            dateNaissance: $dateNaissance
        );

        if (isset($obj->eleve_id)) {
            $eleve->setId((int)$obj->eleve_id);
        } elseif (isset($obj->id_eleve)) {
            $eleve->setId((int)$obj->id_eleve);
        } elseif (isset($obj->id)) {
            $eleve->setId((int)$obj->id);
        }

        return $eleve;
    }
}
