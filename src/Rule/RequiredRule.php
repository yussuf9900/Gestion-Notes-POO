<?php

declare(strict_types=1);

namespace App\Rule;

class RequiredRule implements RuleInterface
{
    private ?string $customMessage;

    public function __construct(?string $customMessage = null)
    {
        $this->customMessage = $customMessage;
    }

    public function validate(mixed $value): bool
    {
        if ($value === null) {
            return false;
        }
        if (is_string($value)) {
            return trim($value) !== '';
        }
        if (is_array($value)) {
            return !empty($value);
        }
        return true;
    }

    public function getMessage(string $field): string
    {
        return $this->customMessage ?? "Le champ {$field} est obligatoire.";
    }
}
