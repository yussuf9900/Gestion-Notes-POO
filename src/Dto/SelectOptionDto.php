<?php

declare(strict_types=1);

namespace App\Dto;

class SelectOptionDto
{
    public readonly string $selectedAttr;

    public function __construct(
        public readonly string $value,
        public readonly string $label,
        public readonly bool $isSelected = false,
        ?string $selectedAttr = null
    ) {
        $this->selectedAttr = $selectedAttr ?? ($this->isSelected ? 'selected' : '');
    }
}
