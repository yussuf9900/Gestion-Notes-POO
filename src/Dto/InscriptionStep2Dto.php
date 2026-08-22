<?php

declare(strict_types=1);

namespace App\Dto;

use App\Core\Request;

class InscriptionStep2Dto
{
    public function __construct(
        public readonly string $responsableNom,
        public readonly string $responsableTelephone,
        public readonly string $responsableEmail,
        public readonly string $responsableAdresse,
        public readonly string $bourse
    ) {
    }

    public static function fromRequest(Request $request): self
    {
        return new self(
            responsableNom: trim((string)$request->post('responsable_nom', '')),
            responsableTelephone: trim((string)$request->post('responsable_telephone', '')),
            responsableEmail: trim((string)$request->post('responsable_email', '')),
            responsableAdresse: trim((string)$request->post('responsable_adresse', '')),
            bourse: trim((string)$request->post('bourse', 'Aucune'))
        );
    }

    public static function fromSession(mixed $data): ?self
    {
        if (!is_array($data)) {
            return null;
        }

        return new self(
            responsableNom: (string)($data['responsable_nom'] ?? ''),
            responsableTelephone: (string)($data['responsable_telephone'] ?? ''),
            responsableEmail: (string)($data['responsable_email'] ?? ''),
            responsableAdresse: (string)($data['responsable_adresse'] ?? ''),
            bourse: (string)($data['bourse'] ?? 'Aucune')
        );
    }

    public function toArray(): array
    {
        return [
            'responsable_nom'       => $this->responsableNom,
            'responsable_telephone' => $this->responsableTelephone,
            'responsable_email'     => $this->responsableEmail,
            'responsable_adresse'   => $this->responsableAdresse,
            'bourse'                => $this->bourse,
        ];
    }
}
