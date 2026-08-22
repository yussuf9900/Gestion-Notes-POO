<?php

declare(strict_types=1);

namespace App\Rule;

class InListRule implements RuleInterface
{
    private array $allowed;
    private ?string $customMessage;

    public function __construct(array $allowed, ?string $customMessage = null)
    {
        $this->allowed = $allowed;
        $this->customMessage = $customMessage;
    }

    public function validate(mixed $value): bool
    {
        if ($value === null) {
            return false;
        }
        return in_array($value, $this->allowed, true);
    }

    public function getMessage(string $field): string
    {
        return $this->customMessage ?? "La valeur sélectionnée pour {$field} est invalide.";
    }
}
