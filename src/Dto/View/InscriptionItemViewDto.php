<?php

declare(strict_types=1);

namespace App\Dto\View;

class InscriptionItemViewDto
{
    public readonly string $emailRowHtml;
    public readonly string $bourseRowHtml;

    public function __construct(
        public readonly int $id,
        public readonly string $initiales,
        public readonly string $nomComplet,
        public readonly string $dateNaissanceFormatted,
        public readonly string $dateNaissanceDetail,
        public readonly string $matricule,
        public readonly string $classeNom,
        public readonly string $classeNiveau,
        public readonly string $etablissementNom,
        public readonly string $responsableNom,
        public readonly string $responsableTelephone,
        public readonly ?string $responsableEmail,
        public readonly bool $hasEmail,
        public readonly ?string $bourse,
        public readonly bool $hasBourse,
        public readonly string $statutLabel,
        public readonly string $badgeClass,
        public readonly string $dotClass,
        ?string $emailRowHtml = null,
        ?string $bourseRowHtml = null
    ) {
        $this->emailRowHtml = $emailRowHtml ?? ($this->hasEmail ? '
            <div class="flex justify-between py-1.5 border-b border-gray-50">
                <span class="text-gray-400 font-medium">Email :</span>
                <span class="font-semibold text-gray-800">' . htmlspecialchars((string)$this->responsableEmail) . '</span>
            </div>' : '');

        $this->bourseRowHtml = $bourseRowHtml ?? ($this->hasBourse ? '
            <div class="flex justify-between py-1.5 border-b border-gray-50">
                <span class="text-gray-400 font-medium">Bourse :</span>
                <span class="font-semibold text-gray-800">' . htmlspecialchars((string)$this->bourse) . '</span>
            </div>' : '');
    }
}
