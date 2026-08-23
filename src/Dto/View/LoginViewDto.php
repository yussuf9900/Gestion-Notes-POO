<?php

declare(strict_types=1);

namespace App\Dto\View;

class LoginViewDto
{
    public function __construct(
        public readonly bool $hasError = false,
        public readonly ?string $error = null,
        public readonly string $email = ''
    ) {
    }
}
