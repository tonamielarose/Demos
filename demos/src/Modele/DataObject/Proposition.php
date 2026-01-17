<?php

namespace App\Demos\Modele\DataObject;

class Proposition extends AbstractDataObject
{
    private ?string $id;
    private Utilisateur $auteur;
    private Question $question;
    private string $titre;
    private ?string $position;
    private \DateTime $dateCreation;

    private int $enPlace;

    private ?Dossier $dossier;

    public function __construct(?string $id, Utilisateur $auteur, Question $question, string $titre, ?string $position, \DateTime $dateCreation, int $enPlace, ?Dossier $dossier = null)
    {
        $this->id = $id;
        $this->auteur = $auteur;
        $this->question = $question;
        $this->titre = $titre;
        $this->position = $position;
        $this->dateCreation = $dateCreation;
        $this->enPlace = $enPlace;
        $this->dossier = $dossier;
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $idProposition): void
    {
        $this->id = $idProposition;
    }

    public function getQuestion(): Question
    {
        return $this->question;
    }

    public function setQuestion(Question $question): void
    {
        $this->question = $question;
    }

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): void
    {
        $this->titre = $titre;
    }

    public function getAuteur(): Utilisateur
    {
        return $this->auteur;
    }

    public function setAuteur(Utilisateur $auteur): void
    {
        $this->auteur = $auteur;
    }

    public function getPosition(): ?string{
        return $this->position;
    }

    public function setPosition(?string $position): void{
        $this->position = $position;
    }

    public function getDateCreation(): \DateTime{
        return $this->dateCreation;
    }

    public function getEnPlace(): int
    {
        return $this->enPlace;
    }

    public function setEnPlace(int $enPlace): void
    {
        $this->enPlace = $enPlace;
    }

    public function getDossier(): ?Dossier
    {
        return $this->dossier;
    }

    public function setDossier(?Dossier $dossier): void
    {
        $this->dossier = $dossier;
    }


}