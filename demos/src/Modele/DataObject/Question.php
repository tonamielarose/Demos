<?php

namespace App\Demos\Modele\DataObject;

use DateTime;

class Question extends AbstractDataObject
{

    private ?string $id;
    private Utilisateur $organisateur;
    private string $titre;
    private string $texte;
    private string $typeVote;
    private bool $resultatLibre;
    private ?DateTime $dateDepartEcriture;
    private ?DateTime $dateDepartVote;
    private ?DateTime $dateFinVote;

    public function __construct(?string $id, Utilisateur $organisateur, string $titre, string $texte, string $typeVote, bool $resultatLibre, ?DateTime $dateDepartEcriture, ?DateTime $dateDepartVote, ?DateTime $dateFinVote)
    {
        $this->id = $id;
        $this->organisateur = $organisateur;
        $this->titre = $titre;
        $this->texte = $texte;
        $this->typeVote = $typeVote;
        $this->resultatLibre = $resultatLibre;
        $this->dateDepartEcriture = $dateDepartEcriture;
        $this->dateDepartVote = $dateDepartVote;
        $this->dateFinVote = $dateFinVote;
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): void
    {
        $this->titre = $titre;
    }

    public function getTexte(): string
    {
        return $this->texte;
    }

    public function setTexte(string $texte): void
    {
        $this->texte = $texte;
    }



    public function getTypeVote(): string
    {
        return $this->typeVote;
    }

    public function setTypeVote(string $typeVote): void
    {
        $this->typeVote = $typeVote;
    }

    public function getResultatLibre(): bool
    {
        return $this->resultatLibre;
    }

    public function setResultatLibre(bool $resultatLibre): void
    {
        $this->resultatLibre = $resultatLibre;
    }

    public function getOrganisateur(): Utilisateur
    {
        return $this->organisateur;
    }

    public function setOrganisateur(Utilisateur $organisateur): void
    {
        $this->organisateur = $organisateur;
    }

    public function getDateDepartEcriture(): ?DateTime{
        return $this->dateDepartEcriture;
    }

    public function setDateDepartEcriture(?DateTime $dateDepartEcriture): void{
        $this->dateDepartEcriture = $dateDepartEcriture;
    }

    public function getDateDepartVote(): ?DateTime{
        return $this->dateDepartVote;
    }

    public function setDateDepartVote(?DateTime $dateDepartVote): void{
        $this->dateDepartVote = $dateDepartVote;
    }

    public function getDateFinVote(): ?DateTime{
        return $this->dateFinVote;
    }

    public function setDateFinVote(?DateTime $dateFinVote): void{
        $this->dateFinVote = $dateFinVote;
    }


}