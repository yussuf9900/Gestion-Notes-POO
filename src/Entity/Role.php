<?php

namespace App\Entity;

class Role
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

        $role = new self(nom: $obj->nom_role ?? $obj->nom ?? '');
        if (isset($obj->role_id)) {
            $role->setId((int)$obj->role_id);
        } elseif (isset($obj->id)) {
            $role->setId((int)$obj->id);
        }
        return $role;
    }
}
