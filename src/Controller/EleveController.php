<?php

namespace App\Controller;

use App\Core\Controller;
use App\Repository\ClasseRepository;
use App\Repository\InscriptionRepository;
use App\Repository\StatutRepository;
use App\Dto\InscriptionFilter;

class EleveController extends Controller
{
    public function index(): void
    {
        $anneeActive = InscriptionRepository::getAnneeActive();
        $defaultAnnee = $anneeActive ? $anneeActive->getId() : 1;

        $filter = InscriptionFilter::fromRequest($_GET, $defaultAnnee);

        $classes = ClasseRepository::getAll();
        $statuts = StatutRepository::getAll();

        $totalItems = InscriptionRepository::countFiltered($filter);
        $totalPages = max(1, (int)ceil($totalItems / $filter->perPage));

        if ($filter->page > $totalPages && $totalItems > 0) {
            $filter->page = $totalPages;
        }

        $inscriptions = InscriptionRepository::getFiltered($filter);

        $startItem = $totalItems > 0 ? ($filter->page - 1) * $filter->perPage + 1 : 0;
        $endItem = min($filter->page * $filter->perPage, $totalItems);

        $this->renderView('eleves/index', [
            'inscriptions' => $inscriptions,
            'classes'      => $classes,
            'statuts'      => $statuts,
            'anneeActive'  => $anneeActive,
            'totalItems'   => $totalItems,
            'totalPages'   => $totalPages,
            'currentPage'  => $filter->page,
            'perPage'      => $filter->perPage,
            'startItem'    => $startItem,
            'endItem'      => $endItem,
            'search'       => $filter->search,
            'classe'       => $filter->classe,
            'statut'       => $filter->statut,
            'idAnnee'      => $filter->idAnnee,
            'filter'       => $filter,
        ]);
    }
}


