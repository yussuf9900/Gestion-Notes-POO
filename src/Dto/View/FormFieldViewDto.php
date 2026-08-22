<?php

declare(strict_types=1);

namespace App\Dto\View;

class FormFieldViewDto
{
    public readonly string $inputClass;
    public readonly string $errorHtml;

    public function __construct(
        public readonly string $value,
        public readonly ?string $error = null,
        string $baseClass = 'border-gray-200',
        string $errorClass = 'border-rose-400 ring-2 ring-rose-100'
    ) {
        $hasError = !empty($this->error);
        $this->inputClass = $hasError ? $errorClass : $baseClass;
        $this->errorHtml = $hasError
            ? '<p class="text-rose-600 text-[11px] font-medium mt-1">' . htmlspecialchars($this->error) . '</p>'
            : '';
    }
}
