<?php

namespace App\Model\Entity;

class Eleves
{
    public ?int $id;
    public ?string $matricule;
    public ?string $nom;
    public ?string $prenom;
    public ?int $role_id;

    public function __construct(
        ?int $id = null,
        ?string $matricule = null,
        ?string $nom = null,
        ?string $prenom = null,
        ?int $role_id = null
    ) {
        $this->id = $id;
        $this->matricule = $matricule;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->role_id = $role_id;
    }

}
