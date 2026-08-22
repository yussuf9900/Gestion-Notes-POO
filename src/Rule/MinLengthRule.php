<?php

declare(strict_types=1);

namespace App\Rule;

class MinLengthRule implements RuleInterface
{
    private int $min;
    private ?string $customMessage;

    public function __construct(int $min, ?string $customMessage = null)
    {
        $this->min = $min;
        $this->customMessage = $customMessage;
    }

    public function validate(mixed $value): bool
    {
        if ($value === null) {
            return false;
        }
        $str = is_string($value) ? trim($value) : (string)$value;
        return mb_strlen($str, 'UTF-8') >= $this->min;
    }

    public function getMessage(string $field): string
    {
        return $this->customMessage ?? "Le champ {$field} doit comporter au moins {$this->min} caractères.";
    }
}
