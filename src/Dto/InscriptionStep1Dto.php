<?php

declare(strict_types=1);

namespace App\Dto;

use App\Core\Request;

class InscriptionStep1Dto
{
    public function __construct(
        public readonly string $prenom,
        public readonly string $nom,
        public readonly string $sexe,
        public readonly string $dateNaissance,
        public readonly string $lieuNaissance,
        public readonly int $idEtablissement,
        public readonly string $niveau,
        public readonly ?int $idClasse = null
    ) {
    }

    public static function fromRequest(Request $request): self
    {
        $idClasseVal = $request->post('id_classe');
        $idClasse = (!empty($idClasseVal) && is_numeric($idClasseVal)) ? (int)$idClasseVal : null;

        return new self(
            prenom: trim((string)$request->post('prenom', '')),
            nom: trim((string)$request->post('nom', '')),
            sexe: trim((string)$request->post('sexe', '')),
            dateNaissance: trim((string)$request->post('date_naissance', '')),
            lieuNaissance: trim((string)$request->post('lieu_naissance', '')),
            idEtablissement: (int)$request->post('id_etablissement', 0),
            niveau: trim((string)$request->post('niveau', '')),
            idClasse: $idClasse
        );
    }

    public static function fromSession(mixed $data): ?self
    {
        if (!is_array($data)) {
            return null;
        }

        $idClasseVal = $data['id_classe'] ?? null;
        $idClasse = (!empty($idClasseVal) && is_numeric($idClasseVal)) ? (int)$idClasseVal : null;

        return new self(
            prenom: (string)($data['prenom'] ?? ''),
            nom: (string)($data['nom'] ?? ''),
            sexe: (string)($data['sexe'] ?? ''),
            dateNaissance: (string)($data['date_naissance'] ?? ''),
            lieuNaissance: (string)($data['lieu_naissance'] ?? ''),
            idEtablissement: (int)($data['id_etablissement'] ?? 0),
            niveau: (string)($data['niveau'] ?? ''),
            idClasse: $idClasse
        );
    }

    public function toArray(): array
    {
        return [
            'prenom'           => $this->prenom,
            'nom'              => $this->nom,
            'sexe'             => $this->sexe,
            'date_naissance'   => $this->dateNaissance,
            'lieu_naissance'   => $this->lieuNaissance,
            'id_etablissement' => $this->idEtablissement,
            'niveau'           => $this->niveau,
            'id_classe'        => $this->idClasse,
        ];
    }
}
