<?php

namespace App\Demos\Modele\DataObject;

class AssocierGroupe extends AbstractDataObject
{
    private Groupe $groupe;
    private Utilisateur $membre;

    public function __construct(Groupe $groupe, Utilisateur $membre)
    {
        $this->groupe = $groupe;
        $this->membre = $membre;
    }

    public function getGroupe(): Groupe
    {
        return $this->groupe;
    }

    public function setGroupe(Groupe $groupe): void
    {
        $this->groupe = $groupe;
    }

    public function getMembre(): Utilisateur
    {
        return $this->membre;
    }

    public function setMembre(Utilisateur $membre): void
    {
        $this->membre = $membre;
    }
}
