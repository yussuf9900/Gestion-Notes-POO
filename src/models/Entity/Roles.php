<?php

namespace App\Model\Entity;

class Roles
{
    public ?int $id;
    public ?string $libelle;

    public function __construct(
        ?int $id = null,
        ?string $libelle = null
    ) {
        $this->id = $id;
        $this->libelle = $libelle;
    }

}
