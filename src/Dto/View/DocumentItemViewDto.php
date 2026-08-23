<?php

declare(strict_types=1);

namespace App\Dto\View;

class DocumentItemViewDto
{
    public readonly string $iconSvg;
    public readonly string $badgeHtml;
    public readonly string $statusHtml;
    public readonly string $cardExtraClass;
    public readonly string $iconExtraClass;
    public readonly string $requiredAttr;
    public readonly string $errorHtml;

    public function __construct(
        public readonly string $key,
        public readonly string $label,
        public readonly string $description,
        public readonly string $accept,
        public readonly bool $isImage,
        public readonly bool $isProvided,
        public readonly string $badgeText,
        public readonly string $badgeClass,
        public readonly string $dotClass,
        public readonly string $cardBorderClass,
        public readonly string $iconBgClass,
        public readonly string $statusText,
        public readonly string $statusTextClass,
        public readonly bool $isDisabled = false,
        public readonly ?string $disabledReason = null,
        ?string $error = null
    ) {
        $imageSvg = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>';

        $fileSvg = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
        </svg>';

        $this->iconSvg = $this->isImage ? $imageSvg : $fileSvg;

        if ($this->isDisabled) {
            $this->badgeHtml = '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full ' . $this->badgeClass . ' text-[10px] font-bold">
                <span class="w-1.5 h-1.5 rounded-full ' . $this->dotClass . '"></span>
                ' . htmlspecialchars($this->badgeText) . '
            </span>';
            $this->statusHtml = '<p class="text-[11px] ' . $this->statusTextClass . ' mb-3">' . htmlspecialchars($this->statusText) . '</p>';
            $this->cardExtraClass = 'opacity-70 bg-slate-50/70 border-dashed';
            $this->iconExtraClass = 'opacity-60';
            $this->requiredAttr = 'disabled';
        } elseif ($this->isProvided) {
            $this->badgeHtml = '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-[10px] font-bold">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                Fourni
            </span>';
            $this->statusHtml = '<p class="text-[11px] text-emerald-700 font-semibold mb-3">✓ ' . htmlspecialchars($this->statusText) . '</p>';
            $this->cardExtraClass = 'border-emerald-300 bg-emerald-50/20';
            $this->iconExtraClass = 'bg-emerald-100 text-emerald-800';
            $this->requiredAttr = '';
        } else {
            $this->badgeHtml = '<span class="inline-flex group-has-[input:valid]:hidden items-center gap-1 px-2 py-0.5 rounded-full ' . $this->badgeClass . ' text-[10px] font-bold">
                <span class="w-1.5 h-1.5 rounded-full ' . $this->dotClass . '"></span>
                ' . htmlspecialchars($this->badgeText) . '
            </span>
            <span class="hidden group-has-[input:valid]:inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-[10px] font-bold">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                Sélectionné
            </span>';
            $this->statusHtml = '<p class="text-[11px] ' . $this->statusTextClass . ' mb-3 group-has-[input:valid]:hidden">' . htmlspecialchars($this->statusText) . '</p>
                <p class="text-[11px] text-emerald-700 font-semibold mb-3 hidden group-has-[input:valid]:block">✓ Fichier prêt pour l\'envoi</p>';
            $this->cardExtraClass = 'has-[input:valid]:border-emerald-300 has-[input:valid]:bg-emerald-50/20';
            $this->iconExtraClass = 'group-has-[input:valid]:bg-emerald-100 group-has-[input:valid]:text-emerald-800';
            $this->requiredAttr = 'required';
        }

        $this->errorHtml = !empty($error) ? '<p class="text-rose-600 text-[11px] font-medium mt-1.5">' . htmlspecialchars($error) . '</p>' : '';
    }
}
