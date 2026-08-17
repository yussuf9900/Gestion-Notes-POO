<?php

namespace App\Model\Entity;

class StatutEleves
{
    public ?int $id;
    public ?string $nom;

    public function __construct(
        ?int $id = null,
        ?string $nom = null
    ) {
        $this->id = $id;
        $this->nom = $nom;
    }

}
