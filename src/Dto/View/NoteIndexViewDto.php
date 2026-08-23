<?php

declare(strict_types=1);

namespace App\Dto\View;

class NoteIndexViewDto
{
    public readonly string $flashSuccessHtml;
    public readonly string $flashErrorHtml;

    public function __construct(
        public readonly string $anneeActiveNom,
        public readonly string $userNomComplet,
        public readonly string $userRole,
        public readonly string $userInitiales,
        public readonly array $classeOptions,
        public readonly array $matiereOptions,
        public readonly array $periodeOptions,
        public readonly int $selectedClasseId,
        public readonly int $selectedMatiereId,
        public readonly int $selectedPeriodeId,
        public readonly float $moyenneClasseMatiere,
        public readonly float $moyenneGeneraleClasse,
        public readonly array $items,
        public readonly bool $hasFlashSuccess = false,
        public readonly ?string $flashSuccess = null,
        public readonly bool $hasFlashError = false,
        public readonly ?string $flashError = null,
        ?string $flashSuccessHtml = null,
        ?string $flashErrorHtml = null
    ) {
        $this->flashSuccessHtml = $flashSuccessHtml ?? ($this->hasFlashSuccess ? '
            <div class="flash-banner flash-success">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" width="20" height="20">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
                <span>' . htmlspecialchars((string)$this->flashSuccess) . '</span>
            </div>' : '');

        $this->flashErrorHtml = $flashErrorHtml ?? ($this->hasFlashError ? '
            <div class="flash-banner flash-error">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" width="20" height="20">
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <span>' . htmlspecialchars((string)$this->flashError) . '</span>
            </div>' : '');
    }
}
