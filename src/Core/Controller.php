<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function renderView(string $view, array $data = []): void
    {
        extract($data);

        $viewPath = dirname(__DIR__) . '/views/' . $view . '.php';
        if (!file_exists($viewPath)) {
            $viewPath = dirname(__DIR__) . '/Views/' . $view . '.php';
        }

        if (!file_exists($viewPath)) {
            throw new \RuntimeException("Erreur : La vue '{$view}' est introuvable au chemin : {$viewPath}");
        }

        require $viewPath;
    }
}
