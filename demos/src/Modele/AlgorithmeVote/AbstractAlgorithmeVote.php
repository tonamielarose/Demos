<?php

namespace App\Demos\Modele\AlgorithmeVote;

use App\Demos\Modele\DataObject\Question;
use App\Demos\Modele\Repository\PropositionRepository;


abstract class AbstractAlgorithmeVote
{

    protected array $listeProposition;

    protected $listeBulletin;

    protected $resultat;

    public function __construct(Question $question, PropositionRepository $propositionRepo)
    {
        $propositions = $propositionRepo->recupererParColonnes(['idQuestion' => $question->getId(), 'enPlace' => 1]);
        $this->listeProposition = array_map(fn($p) => (string)$p->getId(), $propositions);

        $this->listeBulletin = [];
        $this->resultat = [];
    }

    public abstract function calculerResultat(): array;
}