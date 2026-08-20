<?php

declare(strict_types=1);

namespace App\Validator;

use App\Repository\EtablissementRepository;
use App\Repository\ClasseRepository;

class InscriptionValidator
{
    private array $errors = [];

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function hasErrors(): bool
    {
        return !empty($this->errors);
    }

    public function getError(string $field): ?string
    {
        return $this->errors[$field] ?? null;
    }

    public function addError(string $field, string $message): void
    {
        $this->errors[$field] = $message;
    }

    
    public function validateStep1(array $data): bool
    {
        
        $prenom = trim((string)($data['prenom'] ?? ''));
        if (empty($prenom)) {
            $this->addError('prenom', 'Le prénom de l\'élève est obligatoire.');
        } elseif (mb_strlen($prenom, 'UTF-8') < 2) {
            $this->addError('prenom', 'Le prénom doit comporter au moins 2 caractères.');
        } elseif (!preg_match('/^[\p{L}\p{M}\s\-\'\.]+$/u', $prenom)) {
            $this->addError('prenom', 'Le prénom contient des caractères non valides.');
        }

        
        $nom = trim((string)($data['nom'] ?? ''));
        if (empty($nom)) {
            $this->addError('nom', 'Le nom de l\'élève est obligatoire.');
        } elseif (mb_strlen($nom, 'UTF-8') < 2) {
            $this->addError('nom', 'Le nom doit comporter au moins 2 caractères.');
        } elseif (!preg_match('/^[\p{L}\p{M}\s\-\'\.]+$/u', $nom)) {
            $this->addError('nom', 'Le nom contient des caractères non valides.');
        }

        
        $sexe = trim((string)($data['sexe'] ?? ''));
        $allowedSexe = ['Masculin', 'Féminin', 'M', 'F'];
        if (empty($sexe)) {
            $this->addError('sexe', 'Veuillez sélectionner le sexe.');
        } elseif (!in_array($sexe, $allowedSexe, true)) {
            $this->addError('sexe', 'Le sexe sélectionné est invalide.');
        }

        
        $dateNaissance = trim((string)($data['date_naissance'] ?? ''));
        if (empty($dateNaissance)) {
            $this->addError('date_naissance', 'La date de naissance est obligatoire.');
        } else {
            $d = \DateTime::createFromFormat('Y-m-d', $dateNaissance);
            if (!$d || $d->format('Y-m-d') !== $dateNaissance) {
                $this->addError('date_naissance', 'Le format de la date de naissance est invalide (AAAA-MM-JJ).');
            } else {
                $today = new \DateTime();
                if ($d > $today) {
                    $this->addError('date_naissance', 'La date de naissance ne peut pas être dans le futur.');
                } else {
                    $age = $today->diff($d)->y;
                    if ($age < 2 || $age > 30) {
                        $this->addError('date_naissance', 'L\'âge de l\'élève doit être compris entre 2 et 30 ans.');
                    }
                }
            }
        }

        
        $lieuNaissance = trim((string)($data['lieu_naissance'] ?? ''));
        if (empty($lieuNaissance)) {
            $this->addError('lieu_naissance', 'Le lieu de naissance est obligatoire.');
        } elseif (mb_strlen($lieuNaissance, 'UTF-8') < 2) {
            $this->addError('lieu_naissance', 'Le lieu de naissance doit comporter au moins 2 caractères.');
        }

        
        $idEtablissement = (int)($data['id_etablissement'] ?? 0);
        if ($idEtablissement <= 0) {
            $this->addError('id_etablissement', 'Veuillez sélectionner un établissement valide.');
        } else {
            $etablissement = EtablissementRepository::getById($idEtablissement);
            if (!$etablissement) {
                $this->addError('id_etablissement', 'L\'établissement sélectionné n\'existe pas.');
            }
        }

        
        $niveau = trim((string)($data['niveau'] ?? ''));
        if (empty($niveau)) {
            $this->addError('niveau', 'Veuillez sélectionner un niveau.');
        }

        
        if (!empty($data['id_classe'])) {
            $idClasse = (int)$data['id_classe'];
            if ($idClasse > 0) {
                $classe = ClasseRepository::getById($idClasse);
                if (!$classe) {
                    $this->addError('id_classe', 'La classe sélectionnée est invalide.');
                }
            }
        }

        return !$this->hasErrors();
    }

    
    public function validateStep2(array $data): bool
    {
        
        $responsableNom = trim((string)($data['responsable_nom'] ?? ''));
        if (empty($responsableNom)) {
            $this->addError('responsable_nom', 'Le nom complet du responsable est obligatoire.');
        } elseif (mb_strlen($responsableNom, 'UTF-8') < 3) {
            $this->addError('responsable_nom', 'Le nom du responsable doit comporter au moins 3 caractères.');
        }

        
        $telephone = trim((string)($data['responsable_telephone'] ?? ''));
        if (empty($telephone)) {
            $this->addError('responsable_telephone', 'Le numéro de téléphone est obligatoire.');
        } else {
            
            $cleanTel = preg_replace('/[\s\-\.\(\)]/', '', $telephone);
            
            if (!preg_match('/^(\+221|00221)?(7[05678]|33)[0-9]{7}$/', $cleanTel)) {
                $this->addError('responsable_telephone', 'Numéro de téléphone sénégalais invalide (ex: +221 77 000 00 00 ou 77 123 45 67).');
            }
        }

        
        $email = trim((string)($data['responsable_email'] ?? ''));
        if (!empty($email)) {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->addError('responsable_email', 'L\'adresse email saisie est invalide.');
            }
        }

        
        
        $bourse = trim((string)($data['bourse'] ?? 'Aucune'));
        $allowedBourses = ['Aucune', 'Bourse entière', 'Demi-bourse', 'Tiers de bourse', 'Bourse entière (100%)', 'Demi-bourse (50%)', 'Tiers de bourse (33%)'];
        if (!empty($bourse) && !in_array($bourse, $allowedBourses, true)) {
            $this->addError('bourse', 'Le type de bourse sélectionné est invalide.');
        }

        return !$this->hasErrors();
    }

    
    public function validateStep3(array $files): bool
    {
        $maxSizeBytes = 5 * 1024 * 1024; 
        $allowedMimes = ['application/pdf', 'image/jpeg', 'image/png', 'image/jpg'];
        $allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png'];

        $documentFields = [
            'extrait_naissance' => 'Extrait de naissance',
            'certificat_medical' => 'Certificat médical',
            'anciens_bulletins' => 'Anciens bulletins',
            'photos_identite'   => 'Photos d\'identité'
        ];

        foreach ($documentFields as $field => $label) {
            if (!isset($files[$field]) || !is_array($files[$field])) {
                continue;
            }

            $file = $files[$field];
            $errorCode = $file['error'] ?? UPLOAD_ERR_NO_FILE;

            
            if ($errorCode === UPLOAD_ERR_NO_FILE) {
                continue;
            }

            if ($errorCode !== UPLOAD_ERR_OK) {
                $this->addError($field, "Erreur lors du téléversement du document : {$label}.");
                continue;
            }

            
            if ($file['size'] > $maxSizeBytes) {
                $this->addError($field, "Le document {$label} dépasse la taille maximale autorisée de 5 Mo.");
                continue;
            }

            
            $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (!in_array($extension, $allowedExtensions, true)) {
                $this->addError($field, "Format non autorisé pour {$label}. Formats acceptés : PDF, JPG, PNG.");
                continue;
            }

            
            if (!empty($file['tmp_name']) && file_exists($file['tmp_name'])) {
                $finfo = new \finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($file['tmp_name']);
                if (!in_array($mime, $allowedMimes, true)) {
                    $this->addError($field, "Type de fichier invalide pour {$label}. Formats acceptés : PDF, JPG, PNG.");
                }
            }
        }

        return !$this->hasErrors();
    }
}
