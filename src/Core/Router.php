<?php

namespace App\Core;

class Router
{
    private array $routes = [];

    public function __construct()
    {
        $this->routes = [
            'GET' => [
                '/' => [
                    'controller' => 'App\Controller\EleveController',
                    'action' => 'index'
                ],
                '/eleves' => [
                    'controller' => 'App\Controller\EleveController',
                    'action' => 'index'
                ],
                '/inscription' => [
                    'controller' => 'App\Controller\EleveController',
                    'action' => 'inscription'
                ]
            ],
            'POST' => [
                '/inscription' => [
                    'controller' => 'App\Controller\EleveController',
                    'action' => 'traiterInscription'
                ]
            ]
        ];
    }

    public function redirection(): void
    {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

        if (!isset($this->routes[$method][$uri])) {
            if (isset($this->routes['GET'][$uri])) {
                $route = $this->routes['GET'][$uri];
            } else {
                http_response_code(404);
                echo "Page introuvable";
                exit;
            }
        } else {
            $route = $this->routes[$method][$uri];
        }

        $controllerClass = $route['controller'];
        $action = $route['action'];

        if (class_exists($controllerClass)) {
            $controllerInstance = new $controllerClass();

            if (method_exists($controllerInstance, $action)) {
                $controllerInstance->$action();
            } else {
                http_response_code(500);
                echo "Erreur : La méthode '$action' est introuvable.";
            }
        } else {
            http_response_code(404);
            echo "Erreur : Le contrôleur '$controllerClass' est introuvable.";
        }
    }
}
