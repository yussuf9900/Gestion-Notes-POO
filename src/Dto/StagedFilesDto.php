<?php

declare(strict_types=1);

namespace App\Dto;

class StagedFilesDto
{
    private array $items = [];

    public function __construct(array $items = [])
    {
        foreach ($items as $key => $item) {
            if ($item instanceof StagedFileItemDto) {
                $this->items[$key] = $item;
            } elseif (is_array($item)) {
                $this->items[$key] = StagedFileItemDto::fromArray($item);
            }
        }
    }

    public static function fromSession(mixed $data): self
    {
        if (!is_array($data)) {
            return new self([]);
        }

        $items = [];
        foreach ($data as $key => $val) {
            if (is_array($val)) {
                $items[$key] = StagedFileItemDto::fromArray($val);
            } elseif ($val instanceof StagedFileItemDto) {
                $items[$key] = $val;
            }
        }

        return new self($items);
    }

    public function has(string $key): bool
    {
        return isset($this->items[$key]);
    }

    public function get(string $key): ?StagedFileItemDto
    {
        return $this->items[$key] ?? null;
    }

    public function getOriginalName(string $key): ?string
    {
        $item = $this->get($key);
        return $item ? $item->originalName : null;
    }

    public function withItem(string $key, StagedFileItemDto $item): self
    {
        $newItems = $this->items;
        $newItems[$key] = $item;
        return new self($newItems);
    }

    public function toArray(): array
    {
        $result = [];
        foreach ($this->items as $key => $item) {
            $result[$key] = $item->toArray();
        }
        return $result;
    }

    public function isEmpty(): bool
    {
        return empty($this->items);
    }

    public function all(): array
    {
        return $this->items;
    }
}
