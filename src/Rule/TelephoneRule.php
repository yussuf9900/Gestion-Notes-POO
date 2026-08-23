<?php

declare(strict_types=1);

namespace App\Rule;

class TelephoneRule implements RuleInterface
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
        $clean = preg_replace('/[\s\-\.\(\)]/', '', trim($value));
        return (bool)preg_match('/^(\+221|00221)?(7[05678]|33)[0-9]{7}$/', $clean);
    }

    public function getMessage(string $field): string
    {
        return $this->customMessage ?? "Numéro de téléphone sénégalais invalide (ex: +221 77 000 00 00 ou 77 123 45 67).";
    }
}
