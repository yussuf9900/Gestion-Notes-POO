<?php

namespace App\Entity;

enum StatutInscription: string
{
    case EN_ATTENTE = "EN ATTENTE";
    case INSCRIT = "INSCRIT";
    case NON_AFFECTE = "NON AFFECTE";

    public function getLabel(): string
    {
        return match ($this) {
            self::INSCRIT => 'Inscrit',
            self::NON_AFFECTE => 'Non affecté',
            self::EN_ATTENTE => 'En attente',
        };
    }

    public function getBadgeClasses(): string
    {
        return match ($this) {
            self::INSCRIT => 'bg-emerald-50 text-emerald-800 border-emerald-200/50',
            self::NON_AFFECTE => 'bg-rose-50 text-rose-700 border-rose-200/50',
            self::EN_ATTENTE => 'bg-amber-50 text-amber-800 border-amber-200/50',
        };
    }

    public function getDotClasses(): string
    {
        return match ($this) {
            self::INSCRIT => 'bg-emerald-500',
            self::NON_AFFECTE => 'bg-rose-500',
            self::EN_ATTENTE => 'bg-amber-500',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function fromValue(?string $value): self
    {
        if (empty($value)) {
            return self::EN_ATTENTE;
        }

        $formatted = strtoupper(trim(str_replace('_', ' ', $value)));
        return self::tryFrom($formatted) ?? self::EN_ATTENTE;
    }
}

