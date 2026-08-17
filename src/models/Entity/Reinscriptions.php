<?php

namespace App\Model\Entity;

class Reinscriptions
{
    public ?int $id;
    public ?int $inscription_id;
    public ?int $annee_scolaire_id;

    public function __construct(
        ?int $id = null,
        ?int $inscription_id = null,
        ?int $annee_scolaire_id = null
    ) {
        $this->id = $id;
        $this->inscription_id = $inscription_id;
        $this->annee_scolaire_id = $annee_scolaire_id;
    }

}
