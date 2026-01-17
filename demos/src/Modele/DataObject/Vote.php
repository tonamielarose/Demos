<?php
namespace App\Demos\Modele\DataObject;
class Vote extends AbstractDataObject
{
    private ?int $id;
    private Bulletin $bulletin;
    private Proposition $proposition;
    private int $valeurVote;

    public function __construct(?int $id, Bulletin $bulletin, Proposition $proposition, int $valeurVote)
    {
        $this->id = $id;
        $this->bulletin = $bulletin;
        $this->proposition = $proposition;
        $this->valeurVote = $valeurVote;
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getBulletin(): Bulletin
    {
        return $this->bulletin;
    }

    public function setBulletin(Bulletin $bulletin): void
    {
        $this->bulletin = $bulletin;
    }

    public function getProposition(): Proposition
    {
        return $this->proposition;
    }

    public function setProposition(Proposition $proposition): void
    {
        $this->proposition = $proposition;
    }

    public function getValeurVote(): int
    {
        return $this->valeurVote;
    }

    public function setValeurVote(int $valeurVote): void
    {
        $this->valeurVote = $valeurVote;
    }


}