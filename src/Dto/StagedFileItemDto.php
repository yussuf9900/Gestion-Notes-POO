<?php

declare(strict_types=1);

namespace App\Dto;

class StagedFileItemDto
{
    public function __construct(
        public readonly string $type,
        public readonly string $originalName,
        public readonly string $tempPath,
        public readonly int $size,
        public readonly string $extension
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            type: (string)($data['type'] ?? ''),
            originalName: (string)($data['original_name'] ?? ''),
            tempPath: (string)($data['temp_path'] ?? ''),
            size: (int)($data['size'] ?? 0),
            extension: (string)($data['extension'] ?? '')
        );
    }

    public function toArray(): array
    {
        return [
            'type'          => $this->type,
            'original_name' => $this->originalName,
            'temp_path'     => $this->tempPath,
            'size'          => $this->size,
            'extension'     => $this->extension,
        ];
    }
}
