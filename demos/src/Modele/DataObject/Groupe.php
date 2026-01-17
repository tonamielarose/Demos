<?php

namespace App\Demos\Modele\DataObject;

class Groupe extends AbstractDataObject
{
    private ?int $idGroupe;
    private string $nomGroupe;
    private ?string $description;
    private Utilisateur $chef;
    private bool $estOuvert;

    public function __construct(?int $idGroupe, string $nomGroupe, ?string $description, Utilisateur $chef, bool $estOuvert)
    {
        $this->idGroupe = $idGroupe;
        $this->nomGroupe = $nomGroupe;
        $this->description = $description;
        $this->chef = $chef;
        $this->estOuvert = $estOuvert;
    }

    public function getIdGroupe(): ?int
    {
        return $this->idGroupe;
    }

    public function setIdGroupe(?int $idGroupe): void
    {
        $this->idGroupe = $idGroupe;
    }

    public function getNomGroupe(): string
    {
        return $this->nomGroupe;
    }

    public function setNomGroupe(string $nomGroupe): void
    {
        $this->nomGroupe = $nomGroupe;
    }

    public function getChef(): Utilisateur
    {
        return $this->chef;
    }

    public function setChef(Utilisateur $chef): void
    {
        $this->chef = $chef;
    }

    public function estOuvert(): bool
    {
        return $this->estOuvert;
    }

    public function setEstOuvert(bool $estOuvert): void
    {
        $this->estOuvert = $estOuvert;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }
}
