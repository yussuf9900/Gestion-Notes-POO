<?php

declare(strict_types=1);

namespace App\Entity;

class Evaluation
{
    private int $id;
    private Inscription $inscription;
    private Matiere $matiere;
    private Periode $periode;
    private float $devoir1;
    private float $devoir2;
    private float $composition;

    public function __construct(
        Inscription $inscription,
        Matiere $matiere,
        Periode $periode,
        float $devoir1 = 0.0,
        float $devoir2 = 0.0,
        float $composition = 0.0
    ) {
        $this->inscription = $inscription;
        $this->matiere = $matiere;
        $this->periode = $periode;
        $this->devoir1 = $devoir1;
        $this->devoir2 = $devoir2;
        $this->composition = $composition;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getInscription(): Inscription
    {
        return $this->inscription;
    }

    public function getMatiere(): Matiere
    {
        return $this->matiere;
    }

    public function getPeriode(): Periode
    {
        return $this->periode;
    }

    public function getDevoir1(): float
    {
        return $this->devoir1;
    }

    public function getDevoir2(): float
    {
        return $this->devoir2;
    }

    public function getComposition(): float
    {
        return $this->composition;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setInscription(Inscription $inscription): void
    {
        $this->inscription = $inscription;
    }

    public function setMatiere(Matiere $matiere): void
    {
        $this->matiere = $matiere;
    }

    public function setPeriode(Periode $periode): void
    {
        $this->periode = $periode;
    }

    public function setDevoir1(float $devoir1): void
    {
        $this->devoir1 = $devoir1;
    }

    public function setDevoir2(float $devoir2): void
    {
        $this->devoir2 = $devoir2;
    }

    public function setComposition(float $composition): void
    {
        $this->composition = $composition;
    }

    public function getMoyenne(): float
    {
        return round(($this->devoir1 + $this->devoir2 + 2.0 * $this->composition) / 4.0, 2);
    }

    public function getAppreciation(): array
    {
        $moyenne = $this->getMoyenne();
        if ($moyenne >= 16) {
            return ['label' => 'Très bien', 'cls' => ''];
        }
        if ($moyenne >= 14) {
            return ['label' => 'Bien', 'cls' => ''];
        }
        if ($moyenne >= 12) {
            return ['label' => 'Assez bien', 'cls' => ''];
        }
        if ($moyenne >= 10) {
            return ['label' => 'Passable', 'cls' => 'mid'];
        }
        return ['label' => 'Insuffisant', 'cls' => 'low'];
    }

    public static function toEntity(\stdClass|array $obj): self
    {
        if (is_array($obj)) {
            $obj = (object)$obj;
        }

        $d1 = isset($obj->devoir1) && $obj->devoir1 !== '' ? (float)$obj->devoir1 : 0.0;
        $d2 = isset($obj->devoir2) && $obj->devoir2 !== '' ? (float)$obj->devoir2 : 0.0;
        $comp = isset($obj->composition) && $obj->composition !== '' ? (float)$obj->composition : 0.0;

        $evaluation = new self(
            inscription: Inscription::toEntity($obj),
            matiere: Matiere::toEntity($obj),
            periode: Periode::toEntity($obj),
            devoir1: $d1,
            devoir2: $d2,
            composition: $comp
        );

        if (isset($obj->evaluation_id)) {
            $evaluation->setId((int)$obj->evaluation_id);
        } elseif (isset($obj->id_evaluation)) {
            $evaluation->setId((int)$obj->id_evaluation);
        } elseif (isset($obj->id)) {
            $evaluation->setId((int)$obj->id);
        }

        return $evaluation;
    }
}
