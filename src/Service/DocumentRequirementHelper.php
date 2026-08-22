<?php

declare(strict_types=1);

namespace App\Service;

class DocumentRequirementHelper
{
    private const NIVEAUX_SANS_BULLETIN = [
        'CI',
        '6EME',
        '6Ème',
        '6ÈME',
        '6E',
        'SECONDE',
        '2NDE',
        '2ND'
    ];

    private const DOC_DEFINITIONS = [
        'extrait_naissance' => [
            'label'       => 'Extrait de naissance',
            'description' => 'Document PDF ou Image (JPG, PNG, WEBP)',
            'accept'      => '.pdf,.jpg,.jpeg,.png,.webp,application/pdf,image/jpeg,image/png,image/jpg,image/webp',
            'is_image'    => false,
        ],
        'certificat_medical' => [
            'label'       => 'Certificat médical',
            'description' => 'Document PDF, DOCX, ODT ou TXT',
            'accept'      => '.pdf,.doc,.docx,.odt,.rtf,.txt,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.oasis.opendocument.text,text/plain',
            'is_image'    => false,
        ],
        'anciens_bulletins' => [
            'label'       => 'Anciens bulletins',
            'description' => 'Document PDF, DOCX, ODT ou TXT',
            'accept'      => '.pdf,.doc,.docx,.odt,.rtf,.txt,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.oasis.opendocument.text,text/plain',
            'is_image'    => false,
        ],
        'photos_identite' => [
            'label'       => 'Photos d\'identité',
            'description' => 'Image JPG, PNG ou WEBP uniquement',
            'accept'      => 'image/jpeg,image/png,image/jpg,image/webp,.jpg,.jpeg,.png,.webp',
            'is_image'    => true,
        ],
    ];

    public static function normalizeNiveau(string $niveau): string
    {
        return mb_strtoupper(trim($niveau), 'UTF-8');
    }

    public static function isBulletinExempt(string $niveau): bool
    {
        $normalized = self::normalizeNiveau($niveau);
        return in_array($normalized, self::NIVEAUX_SANS_BULLETIN, true);
    }

    public static function getAllDocumentKeys(): array
    {
        return array_keys(self::DOC_DEFINITIONS);
    }

    public static function isDocumentDisabled(string $docKey, string $niveau): bool
    {
        if ($docKey === 'anciens_bulletins') {
            return self::isBulletinExempt($niveau);
        }
        return false;
    }

    public static function getDisabledReason(string $docKey, string $niveau): ?string
    {
        if (self::isDocumentDisabled($docKey, $niveau)) {
            return 'Non requis pour le niveau ' . ($niveau ?: 'sélectionné') . ' (première inscription)';
        }
        return null;
    }

    public static function getActiveDocumentKeys(string $niveau): array
    {
        $active = [];
        foreach (self::getAllDocumentKeys() as $key) {
            if (!self::isDocumentDisabled($key, $niveau)) {
                $active[] = $key;
            }
        }
        return $active;
    }

    public static function getRequiredDocumentKeys(string $niveau): array
    {
        return self::getActiveDocumentKeys($niveau);
    }

    public static function getDefinition(string $key): ?array
    {
        return self::DOC_DEFINITIONS[$key] ?? null;
    }

    public static function getAllDefinitions(): array
    {
        return self::DOC_DEFINITIONS;
    }
}
