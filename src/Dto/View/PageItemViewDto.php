<?php

declare(strict_types=1);

namespace App\Dto\View;

class PageItemViewDto
{
    public readonly string $itemHtml;

    public function __construct(
        public readonly int $pageNumber,
        public readonly string $url,
        public readonly bool $isCurrent,
        ?string $itemHtml = null
    ) {
        $this->itemHtml = $itemHtml ?? ($this->isCurrent
            ? '<span class="w-7 h-7 rounded-lg bg-brand-950 text-white font-bold text-xs flex items-center justify-center shadow-2xs">' . $this->pageNumber . '</span>'
            : '<a href="' . htmlspecialchars($this->url) . '" class="w-7 h-7 rounded-lg bg-white border border-gray-200/80 hover:bg-gray-50 text-gray-700 font-semibold text-xs flex items-center justify-center shadow-2xs transition-colors">' . $this->pageNumber . '</a>');
    }
}
