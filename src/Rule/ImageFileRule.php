<?php

declare(strict_types=1);

namespace App\Rule;

class ImageFileRule implements RuleInterface
{
    private int $maxSizeBytes;
    private array $allowedExtensions;
    private array $allowedMimes;
    private ?string $lastError = null;

    public function __construct(
        int $maxSizeBytes = 5242880,
        array $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'],
        array $allowedMimes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp']
    ) {
        $this->maxSizeBytes = $maxSizeBytes;
        $this->allowedExtensions = array_map('strtolower', $allowedExtensions);
        $this->allowedMimes = $allowedMimes;
    }

    public function validate(mixed $value): bool
    {
        if (!is_array($value)) {
            return true;
        }

        $error = $value['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($error === UPLOAD_ERR_NO_FILE) {
            return true;
        }

        if ($error !== UPLOAD_ERR_OK) {
            $this->lastError = "Erreur lors du téléversement de l'image.";
            return false;
        }

        $size = (int)($value['size'] ?? 0);
        if ($size > $this->maxSizeBytes) {
            $maxMo = round($this->maxSizeBytes / (1024 * 1024), 1);
            $this->lastError = "L'image dépasse la taille maximale autorisée de {$maxMo} Mo.";
            return false;
        }

        $name = (string)($value['name'] ?? '');
        $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        if (!in_array($extension, $this->allowedExtensions, true)) {
            $allowedStr = strtoupper(implode(', ', $this->allowedExtensions));
            $this->lastError = "Format d'image non autorisé. Seuls les formats d'image sont acceptés ({$allowedStr}) et les documents ne sont pas autorisés.";
            return false;
        }

        $tmpName = (string)($value['tmp_name'] ?? '');
        if (!empty($tmpName) && file_exists($tmpName)) {
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($tmpName);

            if (!in_array($mime, $this->allowedMimes, true)) {
                $this->lastError = "Type MIME invalide ({$mime}). Le fichier doit obligatoirement être une image.";
                return false;
            }
        }

        $this->lastError = null;
        return true;
    }

    public function getMessage(string $field): string
    {
        if ($this->lastError !== null) {
            return "{$field} : {$this->lastError}";
        }
        return "Le fichier fourni pour {$field} n'est pas une image valide.";
    }
}
