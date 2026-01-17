<?php

namespace App\Demos\Modele\DataObject;

class RoleQuestion extends AbstractDataObject
{
    private Utilisateur $utilisateur;
    private Question $question;
    private string $role;

    public function __construct(Utilisateur $utilisateur, Question $question, string $role)
    {
        $this->utilisateur = $utilisateur;
        $this->question = $question;
        $this->role = $role;
    }

    public function getUtilisateur(): Utilisateur
    {
        return $this->utilisateur;
    }

    public function getQuestion(): Question
    {
        return $this->question;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function setUtilisateur(Utilisateur $utilisateur): void
    {
        $this->utilisateur = $utilisateur;
    }

    public function setQuestion(Question $question): void
    {
        $this->question = $question;
    }

    public function setRole(string $role): void
    {
        $this->role = $role;
    }
}