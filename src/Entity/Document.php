<?php

declare(strict_types=1);

namespace App\Entity;

class Document
{
    private int $id;
    private int $idEleve;
    private string $typeDocument;
    private string $nomFichier;
    private string $cheminFichier;
    private int $tailleOctets;
    private \DateTime $dateUpload;

    public function __construct(
        int $idEleve,
        string $typeDocument,
        string $nomFichier,
        string $cheminFichier,
        int $tailleOctets = 0,
        ?\DateTime $dateUpload = null
    ) {
        $this->idEleve = $idEleve;
        $this->typeDocument = $typeDocument;
        $this->nomFichier = $nomFichier;
        $this->cheminFichier = $cheminFichier;
        $this->tailleOctets = $tailleOctets;
        $this->dateUpload = $dateUpload ?? new \DateTime();
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getIdEleve(): int
    {
        return $this->idEleve;
    }

    public function setIdEleve(int $idEleve): void
    {
        $this->idEleve = $idEleve;
    }

    public function getTypeDocument(): string
    {
        return $this->typeDocument;
    }

    public function setTypeDocument(string $typeDocument): void
    {
        $this->typeDocument = $typeDocument;
    }

    public function getNomFichier(): string
    {
        return $this->nomFichier;
    }

    public function setNomFichier(string $nomFichier): void
    {
        $this->nomFichier = $nomFichier;
    }

    public function getCheminFichier(): string
    {
        return $this->cheminFichier;
    }

    public function setCheminFichier(string $cheminFichier): void
    {
        $this->cheminFichier = $cheminFichier;
    }

    public function getTailleOctets(): int
    {
        return $this->tailleOctets;
    }

    public function setTailleOctets(int $tailleOctets): void
    {
        $this->tailleOctets = $tailleOctets;
    }

    public function getDateUpload(): \DateTime
    {
        return $this->dateUpload;
    }

    public function setDateUpload(\DateTime $dateUpload): void
    {
        $this->dateUpload = $dateUpload;
    }

    public function getLibelle(): string
    {
        return match ($this->typeDocument) {
            'extrait_naissance' => 'Extrait de naissance',
            'certificat_medical' => 'Certificat médical',
            'anciens_bulletins' => 'Anciens bulletins',
            'photos_identite' => 'Photos d\'identité',
            default => ucfirst(str_replace('_', ' ', $this->typeDocument)),
        };
    }

    public static function toEntity(\stdClass|array $obj): self
    {
        if (is_array($obj)) {
            $obj = (object)$obj;
        }

        $dateUpload = !empty($obj->date_upload)
            ? new \DateTime($obj->date_upload)
            : new \DateTime();

        $doc = new self(
            idEleve: (int)($obj->id_eleve ?? $obj->ideleve ?? 0),
            typeDocument: (string)($obj->type_document ?? $obj->typedocument ?? ''),
            nomFichier: (string)($obj->nom_fichier ?? $obj->nomfichier ?? ''),
            cheminFichier: (string)($obj->chemin_fichier ?? $obj->cheminfichier ?? ''),
            tailleOctets: (int)($obj->taille_octets ?? $obj->tailleoctets ?? 0),
            dateUpload: $dateUpload
        );

        if (isset($obj->id)) {
            $doc->setId((int)$obj->id);
        }

        return $doc;
    }
}
