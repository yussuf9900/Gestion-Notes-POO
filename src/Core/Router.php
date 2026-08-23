<?php

declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes = [];

    public function __construct()
    {
        $this->routes = [
            'GET' => [
                '/' => [
                    'controller' => 'App\Controller\EtablissementController',
                    'action' => 'index'
                ],
                '/login' => [
                    'controller' => 'App\Controller\AuthController',
                    'action' => 'login'
                ],
                '/logout' => [
                    'controller' => 'App\Controller\AuthController',
                    'action' => 'logout'
                ],
                '/eleves' => [
                    'controller' => 'App\Controller\EtablissementController',
                    'action' => 'index'
                ],
                '/inscription' => [
                    'controller' => 'App\Controller\EtablissementController',
                    'action' => 'inscription'
                ],
                '/notes' => [
                    'controller' => 'App\Controller\NoteController',
                    'action' => 'index'
                ],
                '/gestion' => [
                    'controller' => 'App\Controller\NoteController',
                    'action' => 'index'
                ]
            ],
            'POST' => [
                '/login' => [
                    'controller' => 'App\Controller\AuthController',
                    'action' => 'login'
                ],
                '/logout' => [
                    'controller' => 'App\Controller\AuthController',
                    'action' => 'logout'
                ],
                '/inscription' => [
                    'controller' => 'App\Controller\EtablissementController',
                    'action' => 'traiterInscription'
                ],
                '/notes/save' => [
                    'controller' => 'App\Controller\NoteController',
                    'action' => 'save'
                ],
                '/gestion/save' => [
                    'controller' => 'App\Controller\NoteController',
                    'action' => 'save'
                ]
            ]
        ];
    }

    public function redirection(): void
    {
        $request = Request::fromGlobals();
        $uri = parse_url($request->getUri(), PHP_URL_PATH) ?? '/';
        $method = $request->getMethod();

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
                $controllerInstance->$action($request);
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
