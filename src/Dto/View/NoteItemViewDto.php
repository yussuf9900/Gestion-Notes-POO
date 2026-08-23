<?php

declare(strict_types=1);

namespace App\Dto\View;

class NoteItemViewDto
{
    public function __construct(
        public readonly int $index,
        public readonly int $inscriptionId,
        public readonly string $initiales,
        public readonly string $nomComplet,
        public readonly string $matricule,
        public readonly float $devoir1,
        public readonly float $devoir2,
        public readonly float $composition,
        public readonly float $moyenne,
        public readonly string $appreciationLabel,
        public readonly string $appreciationClass
    ) {
    }
}
