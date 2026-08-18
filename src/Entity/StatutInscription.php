<?php

namespace App\Entity;

enum StatutInscription: string
{
    case EN_ATTENTE = "EN ATTENTE";
    case INSCRIT = "INSCRIT";
    case NON_AFFECTE = "NON AFFECTE";
}

// Alias pour compatibilité ascendante/descendante
class_alias(StatutInscription::class, 'App\Entity\StatutIncription');
