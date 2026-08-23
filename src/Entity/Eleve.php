<?php

declare(strict_types=1);

namespace App\Entity;

class Eleve
{
    private int $id;
    private string $nomcomplet;
    private string $prenom = '';
    private string $nom = '';
    private string $sexe = '';
    private string $lieuNaissance = '';
    private string $photo = '';
    private string $matricule;
    private Responsable $responsable;
    private \DateTime $dateNaissance;
    
    private array $documents = [];

    public function __construct(
        string $nomcomplet,
        string $matricule,
        Responsable $responsable,
        \DateTime $dateNaissance,
        string $prenom = '',
        string $nom = '',
        string $sexe = '',
        string $lieuNaissance = '',
        string $photo = ''
    ) {
        $this->nomcomplet = $nomcomplet;
        $this->matricule = $matricule;
        $this->responsable = $responsable;
        $this->dateNaissance = $dateNaissance;
        $this->prenom = $prenom;
        $this->nom = $nom;
        $this->sexe = $sexe;
        $this->lieuNaissance = $lieuNaissance;
        $this->photo = $photo;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getNomComplet(): string
    {
        if (empty($this->nomcomplet) && (!empty($this->prenom) || !empty($this->nom))) {
            return trim($this->prenom . ' ' . $this->nom);
        }
        return $this->nomcomplet;
    }

    public function setNomComplet(string $nomcomplet): void
    {
        $this->nomcomplet = $nomcomplet;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): void
    {
        $this->prenom = $prenom;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public function getSexe(): string
    {
        return $this->sexe;
    }

    public function setSexe(string $sexe): void
    {
        $this->sexe = $sexe;
    }

    public function getLieuNaissance(): string
    {
        return $this->lieuNaissance;
    }

    public function setLieuNaissance(string $lieuNaissance): void
    {
        $this->lieuNaissance = $lieuNaissance;
    }

    public function getPhoto(): string
    {
        return $this->photo;
    }

    public function setPhoto(string $photo): void
    {
        $this->photo = $photo;
    }

    public function getMatricule(): string
    {
        return $this->matricule;
    }

    public function setMatricule(string $matricule): void
    {
        $this->matricule = $matricule;
    }

    public function getResponsable(): Responsable
    {
        return $this->responsable;
    }

    public function setResponsable(Responsable $responsable): void
    {
        $this->responsable = $responsable;
    }

    public function getDateNaissance(): \DateTime
    {
        return $this->dateNaissance;
    }

    public function setDateNaissance(\DateTime $dateNaissance): void
    {
        $this->dateNaissance = $dateNaissance;
    }

    
    public function getDocuments(): array
    {
        return $this->documents;
    }

    
    public function setDocuments(array $documents): void
    {
        $this->documents = $documents;
    }

    public function addDocument(Document $document): void
    {
        $this->documents[] = $document;
    }

    public function getInitiales(): string
    {
        $nomComplet = $this->getNomComplet();
        $mots = explode(' ', trim($nomComplet));
        $initiales = '';
        foreach ($mots as $m) {
            if (!empty($m)) {
                $initiales .= mb_substr($m, 0, 1, 'UTF-8');
            }
        }
        return mb_strtoupper(mb_substr($initiales, 0, 2, 'UTF-8'), 'UTF-8');
    }

    public static function toEntity(\stdClass|array $obj): self
    {
        if (is_array($obj)) {
            $obj = (object)$obj;
        }

        $dateNaissance = !empty($obj->date_naissance)
            ? new \DateTime($obj->date_naissance)
            : new \DateTime('2000-01-01');

        $nomcomplet = $obj->nomcomplet ?? '';
        $prenom = $obj->prenomeleve ?? $obj->prenom ?? '';
        $nom = $obj->nomeleve ?? $obj->nom ?? '';

        if (empty($nomcomplet) && (!empty($prenom) || !empty($nom))) {
            $nomcomplet = trim($prenom . ' ' . $nom);
        }

        $eleve = new self(
            nomcomplet: $nomcomplet,
            matricule: $obj->matricule ?? '',
            responsable: Responsable::toEntity($obj),
            dateNaissance: $dateNaissance,
            prenom: $prenom,
            nom: $nom,
            sexe: $obj->sexe ?? '',
            lieuNaissance: $obj->lieu_naissance ?? $obj->lieunaissance ?? '',
            photo: $obj->photo ?? ''
        );

        if (isset($obj->eleve_id)) {
            $eleve->setId((int)$obj->eleve_id);
        } elseif (isset($obj->id_eleve)) {
            $eleve->setId((int)$obj->id_eleve);
        } elseif (isset($obj->id)) {
            $eleve->setId((int)$obj->id);
        }

        return $eleve;
    }
}
