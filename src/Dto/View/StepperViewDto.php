<?php

declare(strict_types=1);

namespace App\Dto\View;

class StepperViewDto
{
    public readonly string $html;

    public function __construct(int $currentStep)
    {
        $line1Class = $currentStep >= 2 ? 'bg-[#1b4332]' : 'bg-gray-200';
        $line2Class = $currentStep >= 3 ? 'bg-[#1b4332]' : 'bg-gray-200';
        $line3Class = $currentStep >= 4 ? 'bg-[#1b4332]' : 'bg-gray-200';

        $steps = [
            1 => 'Élève',
            2 => 'Responsable',
            3 => 'Justificatifs',
            4 => 'Validation'
        ];

        $stepsHtml = '';
        foreach ($steps as $num => $title) {
            $circleHtml = '';
            if ($currentStep > $num) {
                $circleHtml = '<div class="w-8 h-8 rounded-full bg-[#1b4332] text-white flex items-center justify-center text-xs font-bold shadow-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>';
            } elseif ($currentStep === $num) {
                $circleHtml = '<div class="w-8 h-8 rounded-full bg-[#1b4332] text-white flex items-center justify-center text-xs font-bold ring-4 ring-emerald-100 shadow-xs">' . $num . '</div>';
            } else {
                $circleHtml = '<div class="w-8 h-8 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center text-xs font-semibold">' . $num . '</div>';
            }

            $textClass = $currentStep >= $num ? 'text-gray-900' : 'text-gray-400';

            $stepsHtml .= '
                <div class="flex flex-col items-center relative z-10">
                    ' . $circleHtml . '
                    <span class="text-[11px] font-bold mt-1.5 ' . $textClass . '">' . htmlspecialchars($title) . '</span>
                </div>';
        }

        $this->html = '
            <div class="mb-10">
                <div class="flex items-center justify-between relative max-w-3xl mx-auto">
                    <div class="absolute left-[12%] right-[62%] top-1/2 -translate-y-1/2 h-0.5 ' . $line1Class . ' -z-0"></div>
                    <div class="absolute left-[38%] right-[38%] top-1/2 -translate-y-1/2 h-0.5 ' . $line2Class . ' -z-0"></div>
                    <div class="absolute left-[62%] right-[12%] top-1/2 -translate-y-1/2 h-0.5 ' . $line3Class . ' -z-0"></div>
                    ' . $stepsHtml . '
                </div>
            </div>';
    }
}
