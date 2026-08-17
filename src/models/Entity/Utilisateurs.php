<?php

namespace App\Model\Entity;

class Utilisateurs
{
    public ?int $id;
    public ?string $nom;
    public ?string $email;
    public ?string $mot_de_passe;
    public ?int $role_id;

    public function __construct(
        ?int $id = null,
        ?string $nom = null,
        ?string $email = null,
        ?string $mot_de_passe = null,
        ?int $role_id = null
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->email = $email;
        $this->mot_de_passe = $mot_de_passe;
        $this->role_id = $role_id;
    }

}
