<?php

declare(strict_types=1);

namespace App\Dto;

use App\Core\Request;

class InscriptionFilter
{
    public function __construct(
        public int $idAnnee,
        public ?string $search = null,
        public ?string $classe = null,
        public ?string $statut = null,
        public int $page = 1,
        public int $perPage = 5
    ) {
        $this->page = max(1, $this->page);
        $this->perPage = max(1, $this->perPage);
    }

    public static function fromRequest(Request $request, int $defaultAnnee = 1): self
    {
        $anneeVal = $request->query('annee');
        $idAnnee = (isset($anneeVal) && is_numeric($anneeVal)) ? (int)$anneeVal : $defaultAnnee;

        $searchVal = $request->query('search');
        $search = (!empty($searchVal) && is_string($searchVal)) ? trim($searchVal) : null;

        $classeVal = $request->query('classe');
        $classe = (!empty($classeVal) && is_string($classeVal)) ? trim($classeVal) : null;

        $statutVal = $request->query('statut');
        $statut = (!empty($statutVal) && is_string($statutVal)) ? trim($statutVal) : null;

        $pageVal = $request->query('page');
        $page = (isset($pageVal) && is_numeric($pageVal)) ? max(1, (int)$pageVal) : 1;

        $perPageVal = $request->query('perPage') ?? $request->query('per_page');
        $perPage = (isset($perPageVal) && is_numeric($perPageVal)) ? max(1, (int)$perPageVal) : 5;

        return new self(
            idAnnee: $idAnnee,
            search: $search,
            classe: $classe,
            statut: $statut,
            page: $page,
            perPage: $perPage
        );
    }

    public function getOffset(): int
    {
        return ($this->page - 1) * $this->perPage;
    }

    public function hasActiveFilters(): bool
    {
        return $this->search !== null || $this->classe !== null || $this->statut !== null;
    }

    public function toQueryParams(array $override = []): array
    {
        $params = [];
        if ($this->search !== null && $this->search !== '') {
            $params['search'] = $this->search;
        }
        if ($this->classe !== null && $this->classe !== '') {
            $params['classe'] = $this->classe;
        }
        if ($this->statut !== null && $this->statut !== '') {
            $params['statut'] = $this->statut;
        }
        if ($this->idAnnee > 0) {
            $params['annee'] = $this->idAnnee;
        }
        if ($this->perPage > 0) {
            $params['perPage'] = $this->perPage;
        }
        if ($this->page > 0) {
            $params['page'] = $this->page;
        }

        foreach ($override as $key => $value) {
            if ($value === null || $value === '') {
                unset($params[$key]);
            } else {
                $params[$key] = $value;
            }
        }

        return $params;
    }

    public function buildQueryString(array $override = []): string
    {
        $params = $this->toQueryParams($override);
        return empty($params) ? '?' : '?' . http_build_query($params);
    }
}
