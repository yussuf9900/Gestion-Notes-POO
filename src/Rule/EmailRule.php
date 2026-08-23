<?php

declare(strict_types=1);

namespace App\Rule;

class EmailRule implements RuleInterface
{
    private ?string $customMessage;

    public function __construct(?string $customMessage = null)
    {
        $this->customMessage = $customMessage;
    }

    public function validate(mixed $value): bool
    {
        if ($value === null || !is_string($value) || trim($value) === '') {
            return true;
        }
        return (bool)filter_var(trim($value), FILTER_VALIDATE_EMAIL);
    }

    public function getMessage(string $field): string
    {
        return $this->customMessage ?? "L'adresse email saisie est invalide.";
    }
}
