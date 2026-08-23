<?php

declare(strict_types=1);

namespace App\Dto;

use App\Core\Request;

class InscriptionStep3FilesDto
{
    public function __construct(
        public readonly ?UploadedFileDto $extraitNaissance = null,
        public readonly ?UploadedFileDto $certificatMedical = null,
        public readonly ?UploadedFileDto $anciensBulletins = null,
        public readonly ?UploadedFileDto $photosIdentite = null
    ) {
    }

    public static function fromRequest(Request $request): self
    {
        return new self(
            extraitNaissance: $request->file('extrait_naissance'),
            certificatMedical: $request->file('certificat_medical'),
            anciensBulletins: $request->file('anciens_bulletins'),
            photosIdentite: $request->file('photos_identite')
        );
    }

    public function getFile(string $key): ?UploadedFileDto
    {
        return match ($key) {
            'extrait_naissance'  => $this->extraitNaissance,
            'certificat_medical' => $this->certificatMedical,
            'anciens_bulletins'  => $this->anciensBulletins,
            'photos_identite'    => $this->photosIdentite,
            default              => null,
        };
    }

    public function hasFile(string $key): bool
    {
        $file = $this->getFile($key);
        return $file !== null && $file->hasFile();
    }

    public function hasAnyFile(): bool
    {
        return $this->hasFile('extrait_naissance')
            || $this->hasFile('certificat_medical')
            || $this->hasFile('anciens_bulletins')
            || $this->hasFile('photos_identite');
    }
}
