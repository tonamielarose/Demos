<?php

namespace App\Demos\Controleur;

use App\Demos\Lib\ConnexionUtilisateur;
use App\Demos\Modele\Repository\InvitationGroupeRepository;

class ControleurAccueil extends ControleurGenerique
{
    public function __construct(InvitationGroupeRepository $invitationGroupeRepo)
    {
        parent::__construct($invitationGroupeRepo);
    }

    public function afficherAccueil(): void
    {
        self::afficherVue('vueGenerale.php', [
            'titre' => "Demos",
            'cheminCorpsVue' => "accueil/accueil.php",
            'estAdmin' => ConnexionUtilisateur::estAdministrateur(),
            'estConnecte' => ConnexionUtilisateur::estConnecte(),
        ]);
    }
}