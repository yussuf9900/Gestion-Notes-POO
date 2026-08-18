<?php

declare(strict_types=1);

namespace App\Core;

class Debug
{
    public static function enableErrorReporting(bool $display = true): void
    {
        error_reporting(E_ALL);
        ini_set('display_errors', $display ? '1' : '0');
        ini_set('display_startup_errors', $display ? '1' : '0');
    }

    public static function dump(mixed ...$vars): void
    {
        $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS);
        $caller = ['file' => 'unknown', 'line' => '?'];

        foreach ($trace as $step) {
            if (isset($step['file']) && $step['file'] !== __FILE__ && !in_array($step['function'] ?? '', ['dump', 'dd'], true)) {
                $caller = $step;
                break;
            }
        }

        if (PHP_SAPI === 'cli') {
            echo "\n\033[1;35m--- [DEBUG DUMP] ---\033[0m\n";
            echo "\033[33m📍 " . ($caller['file'] ?? 'unknown') . ":" . ($caller['line'] ?? '?') . "\033[0m\n";
            foreach ($vars as $var) {
                var_dump($var);
            }
            echo "\033[1;35m--------------------\033[0m\n\n";
        } else {
            echo '<div style="background:#11111b;color:#cdd6f4;padding:16px;margin:16px 0;border-radius:8px;font-family:\'Fira Code\',Consolas,Monaco,monospace;font-size:13px;border:1px solid #313244;box-shadow:0 8px 20px rgba(0,0,0,0.4);position:relative;z-index:99999;">';
            echo '<div style="margin-bottom:8px;font-size:12px;color:#a6adc8;border-bottom:1px solid #313244;padding-bottom:6px;">📍 ' . htmlspecialchars((string)($caller['file'] ?? '') . ':' . (string)($caller['line'] ?? '')) . '</div>';
            foreach ($vars as $var) {
                echo '<pre style="background:#181825;color:#a6e3a1;padding:10px;border-radius:6px;overflow-x:auto;margin:6px 0;border:1px solid #313244;line-height:1.5;">';
                ob_start();
                var_dump($var);
                echo htmlspecialchars((string)ob_get_clean());
                echo '</pre>';
            }
            echo '</div>';
        }
    }

    public static function dd(mixed ...$vars): void
    {
        self::dump(...$vars);
        exit(1);
    }
}
