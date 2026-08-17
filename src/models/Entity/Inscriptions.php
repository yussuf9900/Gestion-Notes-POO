<?php

namespace App\Model\Entity;

use DateTime;

class Inscriptions
{
    public ?int $id;
    public ?int $eleve_id;
    public ?int $classe_id;
    public ?int $annee_scolaire_id;
    public ?DateTime $date_inscription;
    public ?int $statut_eleve_id;

    public function __construct(
        ?int $id = null,
        ?int $eleve_id = null,
        ?int $classe_id = null,
        ?int $annee_scolaire_id = null,
        ?DateTime $date_inscription = null,
        ?int $statut_eleve_id = null
    ) {
        $this->id = $id;
        $this->eleve_id = $eleve_id;
        $this->classe_id = $classe_id;
        $this->annee_scolaire_id = $annee_scolaire_id;
        $this->date_inscription = $date_inscription;
        $this->statut_eleve_id = $statut_eleve_id;
    }

}
