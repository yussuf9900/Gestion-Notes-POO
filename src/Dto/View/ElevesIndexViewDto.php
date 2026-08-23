<?php

declare(strict_types=1);

namespace App\Dto\View;

use App\Dto\SelectOptionDto;

class ElevesIndexViewDto
{
    public readonly string $flashSuccessHtml;
    public readonly string $flashErrorHtml;
    public readonly string $hiddenFiltersHtml;
    public readonly string $resetButtonHtml;
    public readonly string $emptyStateHtml;
    public readonly string $paginationHtml;

    public function __construct(
        public readonly string $anneeActiveNom,
        public readonly bool $hasFlashSuccess,
        public readonly ?string $flashSuccess,
        public readonly bool $hasFlashError,
        public readonly ?string $flashError,
        public readonly string $search,
        public readonly string $classe,
        public readonly string $statut,
        public readonly int $idAnnee,
        public readonly int $perPage,
        public readonly int $totalItems,
        public readonly int $totalPages,
        public readonly int $currentPage,
        public readonly int $startItem,
        public readonly int $endItem,
        public readonly bool $hasActiveFilters,
        public readonly bool $hasInscriptions,
        public readonly bool $showPagination,
        public readonly bool $hasPreviousPage,
        public readonly string $previousPageUrl,
        public readonly bool $hasNextPage,
        public readonly string $nextPageUrl,
        public readonly array $classeOptions,
        public readonly array $statutOptions,
        public readonly array $perPageOptions,
        public readonly array $inscriptions,
        public readonly array $pages,
        public readonly string $userNomComplet = 'Mamadou Ba',
        public readonly string $userRole = 'Group Admin',
        public readonly string $userInitiales = 'MB',
        ?string $flashSuccessHtml = null,
        ?string $flashErrorHtml = null,
        ?string $hiddenFiltersHtml = null,
        ?string $resetButtonHtml = null,
        ?string $emptyStateHtml = null,
        ?string $paginationHtml = null
    ) {
        $this->flashSuccessHtml = $flashSuccessHtml ?? ($this->hasFlashSuccess ? '
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-brand-900 rounded-2xl p-4 flex items-center justify-between shadow-xs">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <span class="text-xs sm:text-sm font-semibold">' . htmlspecialchars((string)$this->flashSuccess) . '</span>
                </div>
                <a href="/eleves" class="text-emerald-700 hover:text-emerald-900 text-xs font-bold px-2 py-1">✕</a>
            </div>' : '');

        $this->flashErrorHtml = $flashErrorHtml ?? ($this->hasFlashError ? '
            <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-900 rounded-2xl p-4 flex items-center justify-between shadow-xs">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </div>
                    <span class="text-xs sm:text-sm font-semibold">' . htmlspecialchars((string)$this->flashError) . '</span>
                </div>
                <a href="/eleves" class="text-rose-700 hover:text-rose-900 text-xs font-bold px-2 py-1">✕</a>
            </div>' : '');

        $hiddenHtml = '';
        if (!empty($this->idAnnee)) {
            $hiddenHtml .= '<input type="hidden" name="annee" value="' . htmlspecialchars((string)$this->idAnnee) . '">';
        }
        if (!empty($this->perPage)) {
            $hiddenHtml .= '<input type="hidden" name="perPage" value="' . htmlspecialchars((string)$this->perPage) . '">';
        }
        $this->hiddenFiltersHtml = $hiddenFiltersHtml ?? $hiddenHtml;

        $this->resetButtonHtml = $resetButtonHtml ?? ($this->hasActiveFilters ? '
            <a href="/eleves" class="inline-flex items-center justify-center gap-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold text-xs px-3 py-2.5 rounded-xl transition-all cursor-pointer" title="Effacer tous les filtres">
                <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                <span>Réinitialiser</span>
            </a>' : '');

        $this->emptyStateHtml = $emptyStateHtml ?? (!$this->hasInscriptions ? '
            <tr>
                <td colspan="7" class="py-12 text-center">
                    <div class="flex flex-col items-center justify-center gap-3 text-gray-400">
                        <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <p class="text-xs font-medium text-gray-500">Aucun élève ne correspond aux critères de recherche.</p>
                        <a href="/inscription?step=1" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 font-semibold text-xs transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Inscrire un élève</span>
                        </a>
                    </div>
                </td>
            </tr>' : '');

        $paginationHtmlContent = '';
        if ($this->showPagination) {
            $hiddenPaginationInputs = '';
            if (!empty($this->search)) {
                $hiddenPaginationInputs .= '<input type="hidden" name="search" value="' . htmlspecialchars($this->search) . '">';
            }
            if (!empty($this->classe)) {
                $hiddenPaginationInputs .= '<input type="hidden" name="classe" value="' . htmlspecialchars($this->classe) . '">';
            }
            if (!empty($this->statut)) {
                $hiddenPaginationInputs .= '<input type="hidden" name="statut" value="' . htmlspecialchars($this->statut) . '">';
            }
            if (!empty($this->idAnnee)) {
                $hiddenPaginationInputs .= '<input type="hidden" name="annee" value="' . htmlspecialchars((string)$this->idAnnee) . '">';
            }

            $perPageOptionsHtml = '';
            foreach ($this->perPageOptions as $opt) {
                $perPageOptionsHtml .= '<option value="' . htmlspecialchars($opt->value) . '" ' . $opt->selectedAttr . '>' . htmlspecialchars($opt->label) . '</option>';
            }

            $pagesNavHtml = '';
            if ($this->totalPages > 1) {
                $prevBtnHtml = $this->hasPreviousPage ? '
                    <a href="' . htmlspecialchars($this->previousPageUrl) . '" class="px-2.5 py-1.5 rounded-lg bg-white border border-gray-200/80 text-gray-700 hover:bg-gray-50 font-semibold text-xs shadow-2xs transition-colors flex items-center gap-1" title="Page précédente">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        <span>Précédent</span>
                    </a>' : '
                    <span class="px-2.5 py-1.5 rounded-lg bg-gray-50 border border-gray-100 text-gray-300 font-semibold text-xs cursor-not-allowed flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        <span>Précédent</span>
                    </span>';

                $pagesListHtml = '';
                foreach ($this->pages as $page) {
                    $pagesListHtml .= $page->itemHtml;
                }

                $nextBtnHtml = $this->hasNextPage ? '
                    <a href="' . htmlspecialchars($this->nextPageUrl) . '" class="px-2.5 py-1.5 rounded-lg bg-white border border-gray-200/80 text-gray-700 hover:bg-gray-50 font-semibold text-xs shadow-2xs transition-colors flex items-center gap-1" title="Page suivante">
                        <span>Suivant</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>' : '
                    <span class="px-2.5 py-1.5 rounded-lg bg-gray-50 border border-gray-100 text-gray-300 font-semibold text-xs cursor-not-allowed flex items-center gap-1">
                        <span>Suivant</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </span>';

                $pagesNavHtml = '
                    <div class="flex items-center gap-1.5">
                        ' . $prevBtnHtml . '
                        ' . $pagesListHtml . '
                        ' . $nextBtnHtml . '
                    </div>';
            }

            $paginationHtmlContent = '
                <div class="flex flex-col sm:flex-row items-center justify-between py-4 text-xs text-gray-500 border-t border-gray-100 mt-4 gap-3">
                    <form method="GET" action="/eleves" class="flex items-center gap-2 m-0">
                        ' . $hiddenPaginationInputs . '
                        <input type="hidden" name="page" value="1">

                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>

                        <span class="inline-flex items-center gap-1.5 text-xs text-gray-500">
                            Affichage de <strong class="text-gray-800 font-bold">' . $this->startItem . '</strong> à 
                            <select name="perPage" class="bg-white border border-gray-200/90 rounded-lg px-2 py-0.5 text-xs font-bold text-gray-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 shadow-2xs cursor-pointer">
                                ' . $perPageOptionsHtml . '
                            </select>
                            <button type="submit" class="inline-flex items-center justify-center bg-brand-950 hover:bg-brand-900 text-white font-bold text-[10px] px-2 py-0.5 rounded-md shadow-2xs transition-colors cursor-pointer" title="Appliquer le nombre d\'éléments par page">
                                OK
                            </button>
                            sur <strong class="text-gray-800 font-bold">' . $this->totalItems . '</strong> élève(s)
                        </span>
                    </form>
                    ' . $pagesNavHtml . '
                </div>';
        }
        $this->paginationHtml = $paginationHtml ?? $paginationHtmlContent;
    }
}
