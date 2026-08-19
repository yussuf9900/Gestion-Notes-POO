<?php

declare(strict_types=1);

namespace App\Dto;

class InscriptionFilter{
    public function __construct(
        public int $idAnnee,
        public ?string $search = null,
        public ?string $classe = null,
        public ?string $statut  = null,
        public int $page = 1, 
        public int $perPage = 5
    ){
        $this->page = max(1, $this->page);
        $this->perPage = max(1, $this->perPage);
    }

    public static function fromRequest(array $query, int $defaultAnnee = 1): self 
    {
        $idAnnee = isset($query['annee']) && is_numeric($query['annee']) ? (int)$query['annee'] : $defaultAnnee;

        $search = !empty($query['search']) ? trim((string)$query['search']) : null;
        $classe = !empty($query['classe']) ? trim((string)$query['classe']) : null;
        $statut = !empty($query['statut']) ? trim((string)$query['statut']) : null;

        $page = isset($query['page']) && is_numeric($query['page']) ? max(1, (int)$query['page']) : 1;
        $perPage = isset($query['perPage']) && is_numeric($query['perPage'])
            ? max(1, (int)$query['perPage'])
            : (isset($query['per_page']) && is_numeric($query['per_page']) ? max(1, (int)$query['per_page']) : 5);

        return new self(
            idAnnee: $idAnnee,
            search: $search,
            classe: $classe,
            statut: $statut,
            page: $page,
            perPage: $perPage
        );
    }

    public function getOffset():int
    {
        return ($this->page -1) * $this->perPage;
    }

    public function hasActiveFilters(): bool 
    {
        return $this->search !== null || $this->classe !== null || $this->statut !== null;
    }
}
