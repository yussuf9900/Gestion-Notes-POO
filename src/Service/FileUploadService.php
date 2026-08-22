<?php

declare(strict_types=1);

namespace App\Service;

use App\Dto\InscriptionStep3FilesDto;
use App\Dto\StagedFileItemDto;
use App\Dto\StagedFilesDto;
use App\Entity\Document;
use App\Repository\DocumentRepository;

class FileUploadService
{
    private string $uploadBasePath;

    public function __construct(?string $basePath = null)
    {
        $this->uploadBasePath = $basePath ?? (dirname(__DIR__, 2) . '/public/uploads');
    }

    public function stageUploadedFiles(
        string $sessionId,
        InscriptionStep3FilesDto $filesDto,
        StagedFilesDto $existingStaged,
        string $niveau
    ): StagedFilesDto {
        $tempDir = $this->uploadBasePath . '/temp/' . preg_replace('/[^a-zA-Z0-9_\-]/', '', $sessionId);
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0777, true);
        }

        $activeKeys = DocumentRequirementHelper::getActiveDocumentKeys($niveau);
        $staged = $existingStaged;

        foreach ($activeKeys as $key) {
            $file = $filesDto->getFile($key);
            if ($file === null || !$file->isValid()) {
                continue;
            }

            $ext = $file->extension;
            $tempFileName = $key . '_' . time() . '.' . $ext;
            $targetPath = $tempDir . '/' . $tempFileName;

            if (move_uploaded_file($file->tmpName, $targetPath)) {
                $item = new StagedFileItemDto(
                    type: $key,
                    originalName: $file->name,
                    tempPath: $targetPath,
                    size: $file->size,
                    extension: $ext
                );
                $staged = $staged->withItem($key, $item);
            }
        }

        return $staged;
    }

    public function persistEleveFiles(int $idEleve, string $matricule, StagedFilesDto $stagedFiles): array
    {
        $cleanMatricule = preg_replace('/[^a-zA-Z0-9_\-]/', '', $matricule);
        $eleveDir = $this->uploadBasePath . '/eleves/' . $cleanMatricule;

        if (!is_dir($eleveDir)) {
            mkdir($eleveDir, 0777, true);
        }

        $savedDocuments = [];

        foreach ($stagedFiles->all() as $typeKey => $info) {
            $tempPath = $info->tempPath;
            if (empty($tempPath) || !file_exists($tempPath)) {
                continue;
            }

            $ext = $info->extension ?: 'pdf';
            $finalFileName = $typeKey . '.' . $ext;
            $finalFullPath = $eleveDir . '/' . $finalFileName;
            $relativeWebPath = '/uploads/eleves/' . $cleanMatricule . '/' . $finalFileName;

            if (rename($tempPath, $finalFullPath) || copy($tempPath, $finalFullPath)) {
                @unlink($tempPath);

                $doc = new Document(
                    idEleve: $idEleve,
                    typeDocument: $typeKey,
                    nomFichier: $info->originalName ?: $finalFileName,
                    cheminFichier: $relativeWebPath,
                    tailleOctets: $info->size ?: (int)filesize($finalFullPath),
                    dateUpload: new \DateTime()
                );

                DocumentRepository::create($doc);
                $savedDocuments[] = $doc;
            }
        }

        return $savedDocuments;
    }

    public function cleanupEleveFiles(string $matricule): void
    {
        $cleanMatricule = preg_replace('/[^a-zA-Z0-9_\-]/', '', $matricule);
        $eleveDir = $this->uploadBasePath . '/eleves/' . $cleanMatricule;

        if (is_dir($eleveDir)) {
            $files = glob($eleveDir . '/*');
            if ($files !== false) {
                foreach ($files as $file) {
                    if (is_file($file)) {
                        @unlink($file);
                    }
                }
            }
            @rmdir($eleveDir);
        }
    }
}
