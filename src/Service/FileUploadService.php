<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Document;
use App\Repository\DocumentRepository;

class FileUploadService
{
    private string $uploadBasePath;

    public function __construct(?string $basePath = null)
    {
        $this->uploadBasePath = $basePath ?? (dirname(__DIR__, 2) . '/public/uploads');
    }

    
    public function stageUploadedFiles(string $sessionId, array $files, array $existingStaged = []): array
    {
        $tempDir = $this->uploadBasePath . '/temp/' . preg_replace('/[^a-zA-Z0-9_\-]/', '', $sessionId);
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0777, true);
        }

        $staged = $existingStaged;

        $documentTypes = [
            'extrait_naissance' => 'extrait_naissance',
            'certificat_medical' => 'certificat_medical',
            'anciens_bulletins' => 'anciens_bulletins',
            'photos_identite'   => 'photos_identite'
        ];

        foreach ($documentTypes as $field => $typeKey) {
            if (!isset($files[$field]) || !is_array($files[$field])) {
                continue;
            }

            $file = $files[$field];
            if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK && !empty($file['tmp_name'])) {
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $tempFileName = $typeKey . '_' . time() . '.' . $ext;
                $targetPath = $tempDir . '/' . $tempFileName;

                if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                    $staged[$typeKey] = [
                        'type' => $typeKey,
                        'original_name' => $file['name'],
                        'temp_path' => $targetPath,
                        'size' => $file['size'],
                        'extension' => $ext
                    ];
                }
            }
        }

        return $staged;
    }

    
    public function persistEleveFiles(int $idEleve, string $matricule, array $stagedFiles): array
    {
        $cleanMatricule = preg_replace('/[^a-zA-Z0-9_\-]/', '', $matricule);
        $eleveDir = $this->uploadBasePath . '/eleves/' . $cleanMatricule;

        if (!is_dir($eleveDir)) {
            mkdir($eleveDir, 0777, true);
        }

        $savedDocuments = [];

        foreach ($stagedFiles as $typeKey => $info) {
            $tempPath = $info['temp_path'] ?? '';
            if (empty($tempPath) || !file_exists($tempPath)) {
                continue;
            }

            $ext = $info['extension'] ?? 'pdf';
            $finalFileName = $typeKey . '.' . $ext;
            $finalFullPath = $eleveDir . '/' . $finalFileName;
            $relativeWebPath = '/uploads/eleves/' . $cleanMatricule . '/' . $finalFileName;

            if (rename($tempPath, $finalFullPath) || copy($tempPath, $finalFullPath)) {
                @unlink($tempPath);

                $doc = new Document(
                    idEleve: $idEleve,
                    typeDocument: $typeKey,
                    nomFichier: $info['original_name'] ?? $finalFileName,
                    cheminFichier: $relativeWebPath,
                    tailleOctets: (int)($info['size'] ?? filesize($finalFullPath)),
                    dateUpload: new \DateTime()
                );

                DocumentRepository::create($doc);
                $savedDocuments[] = $doc;
            }
        }

        return $savedDocuments;
    }
}
