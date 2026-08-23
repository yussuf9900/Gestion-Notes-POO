<?php

declare(strict_types=1);

namespace App\Repository;

use App\Core\Database;
use App\Entity\Document;

class DocumentRepository
{
    public static function create(Document $doc): int
    {
        $sql = "INSERT INTO documents (id_eleve, type_document, nom_fichier, chemin_fichier, taille_octets, date_upload)
                VALUES (:idEleve, :typeDocument, :nomFichier, :cheminFichier, :tailleOctets, :dateUpload)";

        $pdo = Database::getInstance();
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'idEleve' => $doc->getIdEleve(),
            'typeDocument' => $doc->getTypeDocument(),
            'nomFichier' => $doc->getNomFichier(),
            'cheminFichier' => $doc->getCheminFichier(),
            'tailleOctets' => $doc->getTailleOctets(),
            'dateUpload' => $doc->getDateUpload()->format('Y-m-d H:i:s')
        ]);

        $id = (int)$pdo->lastInsertId();
        $doc->setId($id);
        return $id;
    }

    
    public static function getByEleveId(int $idEleve): array
    {
        $sql = "SELECT id, id_eleve, type_document, nom_fichier, chemin_fichier, taille_octets, date_upload
                FROM documents
                WHERE id_eleve = :idEleve
                ORDER BY id ASC";

        $rows = Database::executeQuery($sql, ['idEleve' => $idEleve], false);

        $docs = [];
        if (is_array($rows)) {
            $docs = array_map(fn($row) => Document::toEntity($row), $rows);
        }
        return $docs;
    }
}
