<?php

namespace App\Entity;

class Inscription
{
    private int $id;
    private Eleve $eleve;
    private Classe $classe;
    private Annescolaire $annescolaire;
    private Utilisateur $utilisateur;
    private StatutInscription $statut;
    private string $bourse = 'Aucune';

    public function __construct(
        Eleve $eleve,
        Classe $classe,
        Annescolaire $annescolaire,
        Utilisateur $utilisateur,
        StatutInscription $statut = StatutInscription::EN_ATTENTE,
        string $bourse = 'Aucune'
    ) {
        $this->eleve = $eleve;
        $this->classe = $classe;
        $this->annescolaire = $annescolaire;
        $this->utilisateur = $utilisateur;
        $this->statut = $statut;
        $this->bourse = $bourse;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getEleve(): Eleve
    {
        return $this->eleve;
    }

    public function getClasse(): Classe
    {
        return $this->classe;
    }

    public function getAnnescolaire(): Annescolaire
    {
        return $this->annescolaire;
    }

    public function getUtilisateur(): Utilisateur
    {
        return $this->utilisateur;
    }

    public function getStatut(): StatutInscription
    {
        return $this->statut;
    }

    public function getBourse(): string
    {
        return $this->bourse;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setEleve(Eleve $eleve): void
    {
        $this->eleve = $eleve;
    }

    public function setClasse(Classe $classe): void
    {
        $this->classe = $classe;
    }

    public function setAnnescolaire(Annescolaire $annescolaire): void
    {
        $this->annescolaire = $annescolaire;
    }

    public function setUtilisateur(Utilisateur $utilisateur): void
    {
        $this->utilisateur = $utilisateur;
    }

    public function setStatut(StatutInscription $statut): void
    {
        $this->statut = $statut;
    }

    public function setBourse(string $bourse): void
    {
        $this->bourse = $bourse;
    }

    public static function toEntity(\stdClass|array $obj): self
    {
        if (is_array($obj)) {
            $obj = (object)$obj;
        }

        $inscription = new self(
            eleve: Eleve::toEntity($obj),
            classe: Classe::toEntity($obj),
            annescolaire: Annescolaire::toEntity($obj),
            utilisateur: Utilisateur::toEntity($obj),
            statut: StatutInscription::fromValue($obj->statut ?? null),
            bourse: $obj->bourse ?? 'Aucune'
        );

        if (isset($obj->inscription_id)) {
            $inscription->setId((int)$obj->inscription_id);
        } elseif (isset($obj->id)) {
            $inscription->setId((int)$obj->id);
        }

        return $inscription;
    }
}
