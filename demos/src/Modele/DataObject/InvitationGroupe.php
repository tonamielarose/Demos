<?php

namespace App\Demos\Modele\DataObject;

class InvitationGroupe extends AbstractDataObject
{
    private Groupe $groupe;
    private Utilisateur $utilisateur;

    public function __construct(Groupe $groupe, Utilisateur $utilisateur)
    {
        $this->groupe = $groupe;
        $this->utilisateur = $utilisateur;
    }

    public function getGroupe(): Groupe
    {
        return $this->groupe;
    }

    public function getUtilisateur(): Utilisateur
    {
        return $this->utilisateur;
    }
}
