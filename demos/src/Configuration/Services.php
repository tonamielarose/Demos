<?php

namespace App\Demos\Configuration;

use App\Demos\Controleur\ControleurAccueil;
use App\Demos\Controleur\ControleurBulletin;
use App\Demos\Controleur\ControleurGenerique;
use App\Demos\Controleur\ControleurGroupe;
use App\Demos\Controleur\ControleurProposition;
use App\Demos\Controleur\ControleurQuestion;
use App\Demos\Controleur\ControleurTheme;
use App\Demos\Controleur\ControleurUtilisateur;
use App\Demos\Lib\Conteneur;
use App\Demos\Modele\ConnexionBaseDeDonnees;
use App\Demos\Modele\Repository\AssocierCoAuteurRepository;
use App\Demos\Modele\Repository\AssocierGroupeRepository;
use App\Demos\Modele\Repository\AssocierSectionPropositionRepository;
use App\Demos\Modele\Repository\AssocierThemeRepository;
use App\Demos\Modele\Repository\BulletinRepository;
use App\Demos\Modele\Repository\DossierRepository;
use App\Demos\Modele\Repository\GroupeRepository;
use App\Demos\Modele\Repository\InvitationGroupeRepository;
use App\Demos\Modele\Repository\PropositionRepository;
use App\Demos\Modele\Repository\QuestionRepository;
use App\Demos\Modele\Repository\RoleQuestionsRepository;
use App\Demos\Modele\Repository\SectionRepository;
use App\Demos\Modele\Repository\StructurePropositionRepository;
use App\Demos\Modele\Repository\ThemesRepository;
use App\Demos\Modele\Repository\TypeVoteRepository;
use App\Demos\Modele\Repository\UtilisateurRepository;
use App\Demos\Modele\Repository\VoteRepository;

/**
 * Configuration des services de l'application
 *
 * Ce fichier contient la classe Services qui est responsable de l'initialisation
 * et de l'enregistrement de toutes les dépendances dans le conteneur.
 */
class Services
{
    /**
     * Enregistre tous les services de l'application dans le conteneur
     *
     * Cette méthode instancie les repositories et autres services nécessaires
     * et les enregistre dans l'instance unique du Conteneur.
     *
     * @return void
     */
    public static function enregistrerServices(): void
    {
        $conteneur = Conteneur::getInstance();

        $conteneur->enregistrerService('PDO', ConnexionBaseDeDonnees::getPdo());

        $conteneur->enregistrerService('AssocierCoAuteurRepository', new AssocierCoAuteurRepository($conteneur->recupererService('PDO')));
        $conteneur->enregistrerService('AssocierGroupeRepository', new AssocierGroupeRepository($conteneur->recupererService('PDO')));
        $conteneur->enregistrerService('AssocierSectionPropositionRepository', new AssocierSectionPropositionRepository($conteneur->recupererService('PDO')));
        $conteneur->enregistrerService('AssocierThemeRepository', new AssocierThemeRepository($conteneur->recupererService('PDO')));
        $conteneur->enregistrerService('BulletinRepository', new BulletinRepository($conteneur->recupererService('PDO')));
        $conteneur->enregistrerService('DossierRepository', new DossierRepository($conteneur->recupererService('PDO')));
        $conteneur->enregistrerService('GroupeRepository', new GroupeRepository($conteneur->recupererService('PDO')));
        $conteneur->enregistrerService('InvitationGroupeRepository', new InvitationGroupeRepository($conteneur->recupererService('PDO')));
        $conteneur->enregistrerService('PropositionRepository', new PropositionRepository($conteneur->recupererService('PDO')));
        $conteneur->enregistrerService('QuestionRepository', new QuestionRepository($conteneur->recupererService('PDO')));
        $conteneur->enregistrerService('RoleQuestionsRepository', new RoleQuestionsRepository($conteneur->recupererService('PDO')));
        $conteneur->enregistrerService('SectionRepository', new SectionRepository($conteneur->recupererService('PDO')));
        $conteneur->enregistrerService('StructurePropositionRepository', new StructurePropositionRepository($conteneur->recupererService('PDO')));
        $conteneur->enregistrerService('ThemesRepository', new ThemesRepository($conteneur->recupererService('PDO')));
        $conteneur->enregistrerService('TypeVoteRepository', new TypeVoteRepository($conteneur->recupererService('PDO')));
        $conteneur->enregistrerService('UtilisateurRepository', new UtilisateurRepository($conteneur->recupererService('PDO')));
        $conteneur->enregistrerService('VoteRepository', new VoteRepository($conteneur->recupererService('PDO')));

        $conteneur->enregistrerService('controleur_generique', new ControleurGenerique(
            $conteneur->recupererService('InvitationGroupeRepository')
        ));

        $conteneur->enregistrerService('controleur_accueil', new ControleurAccueil(
            $conteneur->recupererService('InvitationGroupeRepository'),
        ));

        $conteneur->enregistrerService('controleur_bulletin', new ControleurBulletin(
            $conteneur->recupererService('InvitationGroupeRepository'),
            $conteneur->recupererService('QuestionRepository'),
            $conteneur->recupererService('PropositionRepository'),
            $conteneur->recupererService('BulletinRepository'),
            $conteneur->recupererService('VoteRepository'),
            $conteneur->recupererService('UtilisateurRepository'),
        ));

        $conteneur->enregistrerService('controleur_groupe', new ControleurGroupe(
            $conteneur->recupererService('InvitationGroupeRepository'),
            $conteneur->recupererService('GroupeRepository'),
            $conteneur->recupererService('AssocierGroupeRepository'),
            $conteneur->recupererService('UtilisateurRepository'),

        ));

        $conteneur->enregistrerService('controleur_proposition', new ControleurProposition(
            $conteneur->recupererService('InvitationGroupeRepository'),
            $conteneur->recupererService('QuestionRepository'),
            $conteneur->recupererService('PropositionRepository'),
            $conteneur->recupererService('BulletinRepository'),
            $conteneur->recupererService('DossierRepository'),
            $conteneur->recupererService('AssocierCoAuteurRepository'),
            $conteneur->recupererService('StructurePropositionRepository'),
            $conteneur->recupererService('UtilisateurRepository'),
            $conteneur->recupererService('GroupeRepository'),
            $conteneur->recupererService('AssocierGroupeRepository'),
            $conteneur->recupererService('SectionRepository'),
            $conteneur->recupererService('AssocierSectionPropositionRepository'),

        ));

        $conteneur->enregistrerService('controleur_question', new ControleurQuestion(
            $conteneur->recupererService('InvitationGroupeRepository'),
            $conteneur->recupererService('QuestionRepository'),
            $conteneur->recupererService('AssocierThemeRepository'),
            $conteneur->recupererService('ThemesRepository'),
            $conteneur->recupererService('UtilisateurRepository'),
            $conteneur->recupererService('TypeVoteRepository'),
            $conteneur->recupererService('GroupeRepository'),
            $conteneur->recupererService('AssocierGroupeRepository'),
            $conteneur->recupererService('RoleQuestionsRepository'),
            $conteneur->recupererService('StructurePropositionRepository'),
            $conteneur->recupererService('PropositionRepository'),
            $conteneur->recupererService('BulletinRepository'),
            $conteneur->recupererService('VoteRepository'),

        ));

        $conteneur->enregistrerService('controleur_theme', new ControleurTheme(
            $conteneur->recupererService('InvitationGroupeRepository'),
            $conteneur->recupererService('ThemesRepository'),

        ));

        $conteneur->enregistrerService('controleur_utilisateur', new ControleurUtilisateur(
            $conteneur->recupererService('InvitationGroupeRepository'),
            $conteneur->recupererService('UtilisateurRepository'),
        ));
    }
}