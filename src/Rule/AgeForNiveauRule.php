<?php

declare(strict_types=1);

namespace App\Rule;

class AgeForNiveauRule implements RuleInterface
{
    public const LIMITS = [
        'CI'        => ['min' => 5,  'max' => 7],
        'CP'        => ['min' => 6,  'max' => 8],
        'CE1'       => ['min' => 7,  'max' => 9],
        'CE2'       => ['min' => 8,  'max' => 10],
        'CM1'       => ['min' => 9,  'max' => 11],
        'CM2'       => ['min' => 10, 'max' => 13],
        '6ème'      => ['min' => 11, 'max' => 15],
        '5ème'      => ['min' => 12, 'max' => 16],
        '4ème'      => ['min' => 13, 'max' => 17],
        '3ème'      => ['min' => 14, 'max' => 18],
        'Seconde'   => ['min' => 15, 'max' => 19],
        'Première'  => ['min' => 16, 'max' => 20],
        'Terminale' => ['min' => 17, 'max' => 22],
    ];

    private string $niveau;
    private ?int $calculatedAge = null;
    private ?int $minAge = null;
    private ?int $maxAge = null;

    public function __construct(string $niveau)
    {
        $this->niveau = trim($niveau);
    }

    public static function getLimits(string $niveau): ?array
    {
        return self::LIMITS[$niveau] ?? null;
    }

    public function validate(mixed $value): bool
    {
        if ($value === null || !is_string($value) || trim($value) === '') {
            return false;
        }

        $limits = self::getLimits($this->niveau);
        if ($limits === null) {
            return true;
        }

        $this->minAge = $limits['min'];
        $this->maxAge = $limits['max'];

        $d = \DateTime::createFromFormat('Y-m-d', trim($value));
        if (!$d) {
            return false;
        }

        $today = new \DateTime();
        $this->calculatedAge = $today->diff($d)->y;

        return $this->calculatedAge >= $this->minAge && $this->calculatedAge <= $this->maxAge;
    }

    public function getMessage(string $field): string
    {
        if ($this->calculatedAge !== null && $this->minAge !== null && $this->maxAge !== null) {
            return "Âge non conforme pour le niveau {$this->niveau} : l'élève a {$this->calculatedAge} ans, or l'âge autorisé est entre {$this->minAge} et {$this->maxAge} ans.";
        }
        return "L'âge de l'élève n'est pas conforme au niveau {$this->niveau}.";
    }

    public function getCalculatedAge(): ?int
    {
        return $this->calculatedAge;
    }
}
