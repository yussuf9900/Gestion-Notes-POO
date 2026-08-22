<?php

namespace App\Entity;

class Etablissement
{
    public const NIVEAUX_PRIMAIRE = ['CI', 'CP', 'CE1', 'CE2', 'CM1', 'CM2'];
    public const NIVEAUX_CEM = ['6ème', '5ème', '4ème', '3ème'];
    public const NIVEAUX_LYCEE = ['Seconde', 'Première', 'Terminale'];
    public const ALL_NIVEAUX = ['CI', 'CP', 'CE1', 'CE2', 'CM1', 'CM2', '6ème', '5ème', '4ème', '3ème', 'Seconde', 'Première', 'Terminale'];

    public static function getAllNiveaux(): array
    {
        return self::ALL_NIVEAUX;
    }

    private int $id;
    private string $nom;

    public function __construct(string $nom)
    {
        $this->nom = $nom;
    }

    public function getType(): string
    {
        $nomLower = mb_strtolower($this->nom, 'UTF-8');
        if (str_contains($nomLower, 'primaire') || str_contains($nomLower, 'elementaire') || str_contains($nomLower, 'élémentaire')) {
            return 'PRIMAIRE';
        }
        if (str_contains($nomLower, 'cem') || str_contains($nomLower, 'college') || str_contains($nomLower, 'collège')) {
            return 'CEM';
        }
        if (str_contains($nomLower, 'lycee') || str_contains($nomLower, 'lycée')) {
            return 'LYCEE';
        }
        return 'AUTRE';
    }

    public function getNiveauxAutorises(): array
    {
        return match ($this->getType()) {
            'PRIMAIRE' => self::NIVEAUX_PRIMAIRE,
            'CEM'      => self::NIVEAUX_CEM,
            'LYCEE'    => self::NIVEAUX_LYCEE,
            default    => array_merge(self::NIVEAUX_PRIMAIRE, self::NIVEAUX_CEM),
        };
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public static function toEntity(\stdClass|array $obj): self
    {
        if (is_array($obj)) {
            $obj = (object)$obj;
        }

        $nom = $obj->nometablissement ?? $obj->nom ?? '';
        $etablissement = new self(nom: $nom);

        if (isset($obj->etablissement_id)) {
            $etablissement->setId((int)$obj->etablissement_id);
        } elseif (isset($obj->id_etablissement)) {
            $etablissement->setId((int)$obj->id_etablissement);
        } elseif (isset($obj->id)) {
            $etablissement->setId((int)$obj->id);
        }

        return $etablissement;
    }
}
