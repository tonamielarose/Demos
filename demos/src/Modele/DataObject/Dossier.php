<?php
namespace App\Demos\Modele\DataObject;
class Dossier extends AbstractDataObject{
    private ?string $id;
    private Utilisateur $responsable;

    public function __construct(?string $id, Utilisateur $responsable)
    {
        $this->id = $id;
        $this->responsable = $responsable;
    }

    public function getResponsable(): Utilisateur
    {
        return $this->responsable;
    }

    public function setResponsable(Utilisateur $responsable): void
    {
        $this->responsable = $responsable;
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(string $id): void{
        $this->id = $id;
    }


}