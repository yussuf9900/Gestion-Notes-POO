<?php

declare(strict_types=1);

namespace App\Rule;

interface RuleInterface
{
    public function validate(mixed $value): bool;
    public function getMessage(string $field): string;
}
