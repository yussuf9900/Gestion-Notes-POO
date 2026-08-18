<?php

declare(strict_types=1);

use App\Core\Debug;

if (!function_exists('dump')) {
    function dump(mixed ...$vars): void
    {
        Debug::dump(...$vars);
    }
}

if (!function_exists('dd')) {
    function dd(mixed ...$vars): void
    {
        Debug::dd(...$vars);
    }
}
