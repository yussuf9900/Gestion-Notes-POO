<?php

declare(strict_types=1);

namespace App\Rule;

class AlphaRule implements RuleInterface
{
    private ?string $customMessage;

    public function __construct(?string $customMessage = null)
    {
        $this->customMessage = $customMessage;
    }

    public function validate(mixed $value): bool
    {
        if ($value === null || !is_string($value) || trim($value) === '') {
            return false;
        }
        return (bool)preg_match('/^[\p{L}\p{M}\s\-\'\.]+$/u', trim($value));
    }

    public function getMessage(string $field): string
    {
        return $this->customMessage ?? "Le champ {$field} contient des caractères non valides.";
    }
}
