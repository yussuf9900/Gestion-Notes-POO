<?php

declare(strict_types=1);

namespace App\Rule;

class DocumentFileRule implements RuleInterface
{
    private int $maxSizeBytes;
    private array $allowedExtensions;
    private array $allowedMimes;
    private ?string $lastError = null;

    public function __construct(
        int $maxSizeBytes = 5242880,
        array $allowedExtensions = ['pdf', 'doc', 'docx', 'odt', 'rtf', 'txt'],
        array $allowedMimes = [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.oasis.opendocument.text',
            'application/rtf',
            'text/rtf',
            'text/plain'
        ]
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
            $this->lastError = "Erreur lors du téléversement du document.";
            return false;
        }

        $size = (int)($value['size'] ?? 0);
        if ($size > $this->maxSizeBytes) {
            $maxMo = round($this->maxSizeBytes / (1024 * 1024), 1);
            $this->lastError = "Le document dépasse la taille maximale autorisée de {$maxMo} Mo.";
            return false;
        }

        $name = (string)($value['name'] ?? '');
        $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        if (!in_array($extension, $this->allowedExtensions, true)) {
            $allowedStr = strtoupper(implode(', ', $this->allowedExtensions));
            $this->lastError = "Format de document non autorisé. Formats acceptés : {$allowedStr}.";
            return false;
        }

        $tmpName = (string)($value['tmp_name'] ?? '');
        if (!empty($tmpName) && file_exists($tmpName)) {
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($tmpName);

            if (!in_array($mime, $this->allowedMimes, true) && $mime !== 'application/octet-stream') {
                $this->lastError = "Type MIME de fichier non valide pour un document ({$mime}).";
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
        return "Le fichier fourni pour {$field} n'est pas un document valide.";
    }
}
