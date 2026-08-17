<?php

namespace App\Model\Entity;

class Transferts
{
    public ?int $id;
    public ?string $type_transfert;
    public ?int $inscription_id;

    public function __construct(
        ?int $id = null,
        ?string $type_transfert = null,
        ?int $inscription_id = null
    ) {
        $this->id = $id;
        $this->type_transfert = $type_transfert;
        $this->inscription_id = $inscription_id;
    }

}
