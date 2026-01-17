<?php
namespace App\Demos\Modele\DataObject;
class Bulletin extends AbstractDataObject{
    private ?int $id;
    private Utilisateur $utilisateur;
    private Question $question;

    public function __construct(?int $id, Utilisateur $utilisateur, Question $question)
    {
        $this->id = $id;
        $this->utilisateur = $utilisateur;
        $this->question = $question;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUtilisateur(): Utilisateur
    {
        return $this->utilisateur;
    }

    public function getQuestion(): Question
    {
        return $this->question;
    }

    public function setUtilisateur(Utilisateur $utilisateur): void
    {
        $this->utilisateur = $utilisateur;
    }

    public function setQuestion(Question $question): void
    {
        $this->question = $question;
    }
}