<?php

namespace App\Controller;

use App\Core\Debug;
use App\Repository\InscriptionRepository;

class EleveController
{
    public function index(): void
    {
        $idAnnee = isset($_GET['annee']) ? (int)$_GET['annee'] : 1;
        $inscriptions = InscriptionRepository::getAllInscriptionsAndEleves($idAnnee);

        $viewPath = dirname(__DIR__) . '/View/eleves/index.php';
        if (file_exists($viewPath)) {
            require $viewPath;
        } else {
            Debug::dd($inscriptions);
        }
    }
}
