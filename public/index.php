<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Router;
use App\Model\Entity\Eleves;
use App\Model\Entity\Roles;
use App\Model\Entity\Tuteurs;

$router = new Router();

$router->get('/', function () {
    echo "<h1>Système de Gestion de Notes</h1>";
    echo "<p>Bienvenue sur l'application MVC POO.</p>";
});

$router->get('/eleves', function () {
    $tuteur = new Tuteurs(
        id: 1,
        nom_complet: 'Moussa Diop',
        telephone: '771234567'
    );

    $eleve = new Eleves(
        id: 1,
        matricule: 'MAT-2026-001',
        nom: 'Diop',
        prenom: 'Awa',
        role: new Roles(id: 2, libelle: 'ELEVE'),
        tuteur: $tuteur
    );

    echo "<h2>Fiche Élève</h2>";
    echo "<ul>";
    echo "<li><strong>Matricule :</strong> " . htmlspecialchars($eleve->getMatricule()) . "</li>";
    echo "<li><strong>Nom complet :</strong> " . htmlspecialchars($eleve->getPrenom() . ' ' . $eleve->getNom()) . "</li>";
    echo "<li><strong>Rôle :</strong> " . htmlspecialchars($eleve->getRole()->getLibelle()) . "</li>";
    echo "<li><strong>Tuteur :</strong> " . htmlspecialchars($eleve->getTuteur()->getNomComplet()) . " (Tél: " . htmlspecialchars($eleve->getTuteur()->getTelephone()) . ")</li>";
    echo "</ul>";
});

$router->run();
