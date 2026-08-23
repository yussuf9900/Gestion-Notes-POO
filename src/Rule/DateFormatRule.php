<?php

declare(strict_types=1);

namespace App\Rule;

class DateFormatRule implements RuleInterface
{
    private string $format;
    private bool $allowFuture;
    private ?string $lastError = null;

    public function __construct(string $format = 'Y-m-d', bool $allowFuture = false)
    {
        $this->format = $format;
        $this->allowFuture = $allowFuture;
    }

    public function validate(mixed $value): bool
    {
        if ($value === null || !is_string($value) || trim($value) === '') {
            $this->lastError = "La date est obligatoire.";
            return false;
        }

        $dateStr = trim($value);
        $d = \DateTime::createFromFormat($this->format, $dateStr);

        if (!$d || $d->format($this->format) !== $dateStr) {
            $this->lastError = "Le format de la date est invalide (AAAA-MM-JJ).";
            return false;
        }

        if (!$this->allowFuture) {
            $today = new \DateTime();
            if ($d > $today) {
                $this->lastError = "La date ne peut pas être dans le futur.";
                return false;
            }
        }

        $this->lastError = null;
        return true;
    }

    public function getMessage(string $field): string
    {
        return $this->lastError ?? "La date saisie pour {$field} est invalide.";
    }
}
