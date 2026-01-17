<?php

namespace App\Demos\Modele\DataObject;

class AssocierCoAuteur extends AbstractDataObject{
    private Utilisateur $auteur;
    private Dossier $dossier;

    public function __construct(Utilisateur $auteur, Dossier $dossier){
        $this->auteur = $auteur;
        $this->dossier = $dossier;
    }

    public function getAuteur(): Utilisateur{
        return $this->auteur;
    }

    public function getDossier(): Dossier{
        return $this->dossier;
    }
}