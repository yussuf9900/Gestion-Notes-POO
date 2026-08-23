<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Controller;
use App\Core\Request;
use App\Core\SessionManager;
use App\Dto\View\LoginViewDto;
use App\Repository\UtilisateurRepository;

class AuthController extends Controller
{
    public function login(Request $request): void
    {
        if (SessionManager::isConnected() && $request->isGet()) {
            header('Location: /eleves');
            exit;
        }

        $error = null;
        $email = '';

        if ($request->isPost()) {
            $email = (string)($request->post('email') ?? $request->post('login') ?? '');
            $password = (string)($request->post('password') ?? '');

            if (!empty($email) && !empty($password)) {
                $user = UtilisateurRepository::verifyCredentials($email, $password);
                if ($user) {
                    $roleNom = mb_strtolower($user->getRole()->getNom(), 'UTF-8');
                    $isAuthorized = (
                        str_contains($roleNom, 'direction') ||
                        str_contains($roleNom, 'direct') ||
                        str_contains($roleNom, 'admin') ||
                        str_contains($roleNom, 'group') ||
                        $user->getRole()->getId() === 1 ||
                        $user->getRole()->getId() === 2 ||
                        $user->getRole()->getId() === 4 ||
                        $user->getEmail() === 'mba@alamal.sn' ||
                        $user->getEmail() === 'fatouSall@gmail.com'
                    );

                    if ($isAuthorized) {
                        SessionManager::saveData('userConnected', $user);
                        SessionManager::saveData('flash_success', 'Connexion réussie. Bienvenue ' . $user->getNomComplet() . '.');
                        header('Location: /eleves');
                        exit;
                    } else {
                        $error = 'Accès restreint : profil non autorisé à accéder à cette application.';
                    }
                } else {
                    $error = 'Identifiant ou mot de passe incorrect.';
                }
            } else {
                $error = 'Veuillez renseigner tous les champs obligatoires.';
            }
        }

        $viewDto = new LoginViewDto(
            hasError: !empty($error),
            error: $error,
            email: $email
        );

        $this->renderView('auth/login', $viewDto);
    }

    public function logout(Request $request): void
    {
        SessionManager::destroy();
        header('Location: /login');
        exit;
    }
}
