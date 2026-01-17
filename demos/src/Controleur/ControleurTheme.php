<?php

namespace App\Demos\Controleur;

use App\Demos\Lib\ConnexionUtilisateur;
use App\Demos\Lib\MessageFlash;
use App\Demos\Modele\DataObject\Themes;
use App\Demos\Modele\Repository\InvitationGroupeRepository;
use App\Demos\Modele\Repository\ThemesRepository;

class ControleurTheme extends ControleurGenerique
{
    private ThemesRepository $themesRepo;
    
    public function __construct(
        InvitationGroupeRepository $invitationGroupeRepo,
        ThemesRepository $themesRepo,
    )
    {
        parent::__construct($invitationGroupeRepo);
        $this->themesRepo = $themesRepo;
    }

    public function afficherListe(): void
    {
        if (!ConnexionUtilisateur::estAdministrateur()) {
            MessageFlash::ajouter("danger", "Vous devez être administrateur pour accéder à cette page.");
            self::rediriger("accueil", "afficherAccueil");
        }

        $themes = $this->themesRepo->recuperer();
        $titre = "Gestion des Thèmes";
        $cheminCorpsVue = 'theme/liste.php';

        self::afficherVue('vueGenerale.php', [
            'titre' => $titre,
            'cheminCorpsVue' => $cheminCorpsVue,
            'themes' => $themes,
            'estAdmin' => true
        ]);
    }


    public function ajouter(): void
    {
        if (!ConnexionUtilisateur::estAdministrateur()) {
            MessageFlash::ajouter("danger", "Action non autorisée.");
            self::rediriger("accueil", "afficherAccueil");
        }

        $nomTheme = self::obtenirParametreGet('nomTheme');

        if (empty($nomTheme)) {
            MessageFlash::ajouter("warning", "Le nom du thème ne peut pas être vide.");
            self::rediriger("theme", "afficherListe");
        }

        $themeExistant = $this->themesRepo->recupererParClePrimaire($nomTheme);

        if ($themeExistant) {
            MessageFlash::ajouter("warning", "Ce thème existe déjà.");
            self::rediriger("theme", "afficherListe");
        }

        $theme = new Themes($nomTheme);
        $this->themesRepo->ajouter($theme);

        MessageFlash::ajouter("success", "Le thème " . $nomTheme . " a bien été ajouté.");
        self::rediriger("theme", "afficherListe");
    }


    public function supprimer(): void
    {
        if (!ConnexionUtilisateur::estAdministrateur()) {
            MessageFlash::ajouter("danger", "Action non autorisée.");
            self::rediriger("accueil", "afficherAccueil");
        }

        $nomTheme = self::obtenirParametreGet('nomTheme');
        $nomTheme = rawurldecode($nomTheme);

        if (empty($nomTheme)) {
            MessageFlash::ajouter("warning", "Thème invalide.");
            self::rediriger("theme", "afficherListe");
        }

        $this->themesRepo->supprimer($nomTheme);

        MessageFlash::ajouter("success", "Le thème " . $nomTheme . " a bien été supprimé.");
        self::rediriger("theme", "afficherListe");
    }
}
