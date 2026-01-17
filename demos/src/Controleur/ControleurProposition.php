<?php

namespace App\Demos\Controleur;

use App\Demos\Lib\ConnexionUtilisateur;
use App\Demos\Lib\MessageFlash;
use App\Demos\Modele\DataObject\AssocierCoAuteur;
use App\Demos\Modele\DataObject\AssocierSectionProposition;
use App\Demos\Modele\DataObject\Dossier;
use App\Demos\Modele\DataObject\Proposition;
use App\Demos\Modele\DataObject\Question;
use App\Demos\Modele\DataObject\Section;
use App\Demos\Modele\DataObject\StructureProposition;
use App\Demos\Modele\DataObject\Utilisateur;
use App\Demos\Modele\Repository\AssocierCoAuteurRepository;
use App\Demos\Modele\Repository\AssocierGroupeRepository;
use App\Demos\Modele\Repository\AssocierSectionPropositionRepository;
use App\Demos\Modele\Repository\BulletinRepository;
use App\Demos\Modele\Repository\DossierRepository;
use App\Demos\Modele\Repository\GroupeRepository;
use App\Demos\Modele\Repository\InvitationGroupeRepository;
use App\Demos\Modele\Repository\PropositionRepository;
use App\Demos\Modele\Repository\QuestionRepository;
use App\Demos\Modele\Repository\SectionRepository;
use App\Demos\Modele\Repository\StructurePropositionRepository;
use App\Demos\Modele\Repository\UtilisateurRepository;
use DateTime;

class ControleurProposition extends ControleurGenerique
{
    private QuestionRepository $questionRepo;
    private PropositionRepository $propositionRepo;
    private BulletinRepository $bulletinRepo;
    private DossierRepository $dossierRepo;
    private AssocierCoAuteurRepository $associerCoAuteurRepo;
    private StructurePropositionRepository $structurePropositionRepo;
    private UtilisateurRepository $utilisateurRepo;
    private GroupeRepository $groupeRepo;
    private AssocierGroupeRepository $associerGroupeRepo;
    private SectionRepository $sectionRepo;
    private AssocierSectionPropositionRepository $associerSectionPropositionRepo;

    public function __construct(
        InvitationGroupeRepository           $invitationGroupeRepo,
        QuestionRepository                   $questionRepo,
        PropositionRepository                $propositionRepo,
        BulletinRepository                   $bulletinRepo,
        DossierRepository                    $dossierRepo,
        AssocierCoAuteurRepository           $associerCoAuteurRepo,
        StructurePropositionRepository       $structurePropositionRepo,
        UtilisateurRepository                $utilisateurRepo,
        GroupeRepository                     $groupeRepo,
        AssocierGroupeRepository             $associerGroupeRepo,
        SectionRepository                    $sectionRepo,
        AssocierSectionPropositionRepository $associerSectionPropositionRepo,
    )
    {
        parent::__construct($invitationGroupeRepo);
        $this->questionRepo = $questionRepo;
        $this->propositionRepo = $propositionRepo;
        $this->bulletinRepo = $bulletinRepo;
        $this->dossierRepo = $dossierRepo;
        $this->associerCoAuteurRepo = $associerCoAuteurRepo;
        $this->structurePropositionRepo = $structurePropositionRepo;
        $this->utilisateurRepo = $utilisateurRepo;
        $this->groupeRepo = $groupeRepo;
        $this->associerGroupeRepo = $associerGroupeRepo;
        $this->sectionRepo = $sectionRepo;
        $this->associerSectionPropositionRepo = $associerSectionPropositionRepo;
    }

    public function afficherListe(): void
    {
        $idQuestion = self::obtenirParametreGet('idQuestion');

        if ($idQuestion === null) {
            MessageFlash::ajouter("warning", "L'identifiant de la question est manquant.");
            self::rediriger('question', 'afficherListe');
        }

        // Vérifier que la question existe
        $question = $this->questionRepo->recupererParClePrimaire($idQuestion);
        if ($question === null) {
            MessageFlash::ajouter("warning", "La question n'existe pas.");
            self::rediriger('question', 'afficherListe');
        }

        $propositionsEcrite = $this->propositionRepo->recupererParEcrite(ConnexionUtilisateur::getLoginUtilisateurConnecte());
        $propositions = $this->propositionRepo->recupererParColonnes(['idQuestion' => $idQuestion, 'enPlace' => 1]);
        $titre = "Liste des propositions";
        $cheminCorpsVue = 'proposition/liste.php';
        $estAuteurSurQuestion = ($this->questionRepo->estAuteur(ConnexionUtilisateur::getLoginUtilisateurConnecte(), $idQuestion));
        $estVotant = $this->questionRepo->estVotant(ConnexionUtilisateur::getLoginUtilisateurConnecte(), $idQuestion);
        $aDejaSoumis = false;

        if ($estAuteurSurQuestion) {
            $aDejaSoumis = $this->propositionRepo->aDejaSoumis(ConnexionUtilisateur::getLoginUtilisateurConnecte(), $idQuestion);
        }

        $aVote = false;
        if (sizeof($this->bulletinRepo->recupererParColonnes(['loginUtilisateur' => ConnexionUtilisateur::getLoginUtilisateurConnecte(), 'idQuestion' => $idQuestion])) !== 0) {
            $aVote = true;
        }

        self::afficherVue('vueGenerale.php', [
            'titre' => $titre,
            'cheminCorpsVue' => $cheminCorpsVue,
            'propositions' => $propositions,
            'propositionsEcrite' => $propositionsEcrite,
            'estAdmin' => ConnexionUtilisateur::estAdministrateur(),
            'estOrgaQuestion' => $this->questionRepo->estOrga(ConnexionUtilisateur::getLoginUtilisateurConnecte(), $idQuestion),
            'estAuteurSurQuestion' => $estAuteurSurQuestion,
            'aDejaSoumis' => $aDejaSoumis,
            'estVotant' => $estVotant,
            'question' => $question,
            'now' => new DateTime(),
            'idQuestion' => $idQuestion,
            'aVote' => $aVote,
        ]);
    }

    public function afficherDetail(): void
    {
        $idProposition = self::obtenirParametreGet('idProposition');

        if ($idProposition === null) {
            MessageFlash::ajouter("warning", "L'identifiant de la proposition est manquant.");
            self::rediriger('question', 'afficherListe');
        }

        /**
         * @var Proposition $proposition
         */
        $proposition = $this->propositionRepo->recupererParClePrimaire($idProposition);

        if ($proposition === null) {
            MessageFlash::ajouter("warning", "La proposition demandée n'existe pas.");
            self::rediriger('question', 'afficherListe');
        }

        $enPlace = $proposition->getEnPlace();
        $estAuteur = $this->propositionRepo->estAuteur(ConnexionUtilisateur::getLoginUtilisateurConnecte(), $idProposition);
        if (ConnexionUtilisateur::estConnecte()) {
            $dossier = $this->dossierRepo->recupererParClePrimaire($proposition->getDossier()->getId());
            if ($dossier === null) {
                 $estCoAuteur = false;
            } else {
                /** @var Dossier $dossier */
                $estCoAuteur = $this->associerCoAuteurRepo->estCoAuteur(ConnexionUtilisateur::getLoginUtilisateurConnecte(), $dossier->getId());
            }
        } else {
            $estCoAuteur = false;
        }

        if (!$enPlace && !$estAuteur && !$estCoAuteur && !ConnexionUtilisateur::estAdministrateur()) {
            $proposition = $this->propositionRepo->recupererPropositionEnPlace($proposition);
            if(!$proposition){
                MessageFlash::ajouter("warning", "Erreur lors de la recherche de la version en place.");
                self::rediriger('question', 'afficherListe');
            }
            $enPlace = 1;
        }

        $sections = $this->sectionRepo->recupererParProposition($proposition);

        $structure = $this->structurePropositionRepo->recupererParColonnes(['idQuestion' => $proposition->getQuestion()->getId()]);


        $question = $this->questionRepo->recupererParClePrimaire($proposition->getQuestion()->getId());
        if ($question === null) {
             MessageFlash::ajouter("warning", "Question introuvable.");
             self::rediriger('question', 'afficherListe');
        }

        $titre = "Détails de la proposition : " . htmlspecialchars($proposition->getTitre());
        $cheminCorpsVue = 'proposition/detail.php';

        $now = new DateTime();


        self::afficherVue('vueGenerale.php', [
            'titre' => $titre,
            'proposition' => $proposition,
            'question' => $question,
            'cheminCorpsVue' => $cheminCorpsVue,
            'estAdmin' => ConnexionUtilisateur::estAdministrateur(),
            'estAuteur' => $estAuteur,
            'sections' => $sections,
            'structure' => $structure,
            'now' => $now,
            'enPlace' => $enPlace,
            'estCoAuteur' => $estCoAuteur,
        ]);
    }

    public function afficherFormulaireCreation(): void
    {
        $now = new DateTime();
        if (!ConnexionUtilisateur::estConnecte()) {
            MessageFlash::ajouter("warning", "Vous devez être connecté pour créer une nouvelle proposition.");
            self::rediriger('question', 'afficherListe');
        }

        $idQuestion = self::obtenirParametreGet('idQuestion');

        if ($idQuestion === null) {
            MessageFlash::ajouter("warning", "L'identifiant de la question est manquant.");
            self::rediriger('question', 'afficherListe');
        }

        /**
         * @var Question $question
         */
        $question = $this->questionRepo->recupererParClePrimaire($idQuestion);
        if ($question === null) {
            MessageFlash::ajouter("warning", "La question n'existe pas.");
            self::rediriger('question', 'afficherListe');
        }

        if (!$this->questionRepo->estAuteur(ConnexionUtilisateur::getLoginUtilisateurConnecte(), $idQuestion)) {
            MessageFlash::ajouter("warning", "Vous n'êtes pas autorisé à créer une proposition pour cette question (vous n'êtes pas auteur).");
            self::rediriger('proposition', 'afficherListe', ['idQuestion' => $idQuestion]);
        }

        if (($now >= $question->getDateDepartEcriture() && $now < $question->getDateDepartVote())) {

            $structure = $this->structurePropositionRepo->recupererParColonnes(['idQuestion' => $idQuestion]);

            usort($structure, fn($a, $b) => $a->getOrdre() <=> $b->getOrdre());

            $titre = "Créer une nouvelle proposition";
            $cheminCorpsVue = 'proposition/formulaire.php';
            $action = "?controleur=proposition&action=creer&idQuestion=" . rawurlencode($idQuestion);
            $utilisateurs = $this->utilisateurRepo->recuperer();
            $groupes = $this->groupeRepo->recuperer();
            $groupesParUtilisateur = $this->associerGroupeRepo->recupererGroupesParUtilisateur();

            self::afficherVue('vueGenerale.php', [
                'titre' => $titre,
                'titreFormulaire' => $titre,
                'cheminCorpsVue' => $cheminCorpsVue,
                'action' => $action,
                'idQuestion' => $idQuestion,
                'structure' => $structure,
                'sections' => null,
                'proposition' => null,
                'loginAuteur' => ConnexionUtilisateur::getLoginUtilisateurConnecte(),
                'utilisateurs' => $utilisateurs,
                'groupes' => $groupes,
                'preRemplir' => false,
                'groupesParUtilisateur' => $groupesParUtilisateur,
                'loginsCoAuteurs' => [],
            ]);
        } else {
            MessageFlash::ajouter("warning", "La période d'écriture a expiré.");
            self::rediriger('proposition', 'afficherListe', ['idQuestion' => $idQuestion]);
        }
    }


    public function creer(): void
    {
        $idQuestion = self::obtenirParametreGet('idQuestion');
        $loginAuteur = rawurldecode(self::obtenirParametrePost('loginAuteur'));
        $titre = self::obtenirParametrePost('titre');
        $auteurs = $_POST['auteurs'] ?? []; // la methode obtenirParametrePost ne permet pas de récuperer un tableau...
        $contenu = $_POST['contenu'] ?? [];


        if ($this->questionRepo->estOrga(ConnexionUtilisateur::getLoginUtilisateurConnecte(), $idQuestion)) {
            MessageFlash::ajouter("warning", "En tant qu'organisateur de la question, vous ne pouvez pas écrire de proposition.");
            self::rediriger('proposition', 'afficherListe', ['idQuestion' => $idQuestion]);
        }


        // Vérification que tous les paramètres sont présents
        if ($idQuestion === null || $titre === null || $contenu === []) {
            MessageFlash::ajouter("warning", "Tous les paramètres sont obligatoires.");
            self::rediriger('proposition', 'afficherFormulaireCreation', ['idQuestion' => $idQuestion]);
        }

        /**
         * @var Question $question
         */
        $question = $this->questionRepo->recupererParClePrimaire($idQuestion);
        if ($question === null) {
            MessageFlash::ajouter("warning", "La question n'existe pas.");
            self::rediriger('proposition', 'afficherListe', ['idQuestion' => $idQuestion]);
        }

        $now = new DateTime();
        if (($now >= $question->getDateDepartEcriture() && $now < $question->getDateDepartVote())) {


            $auteur = $this->utilisateurRepo->recupererParClePrimaire($loginAuteur);
            if ($auteur === null) {
                MessageFlash::ajouter("danger", "Auteur introuvable.");
                self::rediriger('proposition', 'afficherListe', ['idQuestion' => $idQuestion]);
            }
            /** @var Utilisateur $auteur */
            if (!$this->propositionRepo->ajouter(new Proposition(null, $auteur, $question, $titre, null, $now, 1))) {
                MessageFlash::ajouter('warning', "Erreur lors de la création de la proposition.");
            }


            /**
             * @var Proposition $propositionsEcrite
             */
            $propositionsEcrite = $this->propositionRepo->recupererParColonnes([
                'idQuestion' => $idQuestion,
                'loginAuteur' => $loginAuteur,
            ])[0];

            $dossier = new Dossier(null, $auteur);
            if ($this->dossierRepo->ajouter($dossier)) {
                $idDossier = $this->dossierRepo->recupererDernierIdInsert();
                $dossier->setId($idDossier);
                $propositionsEcrite->setDossier($dossier);
                $this->propositionRepo->mettreAJour($propositionsEcrite);
            } else {
                MessageFlash::ajouter("warning", "Erreur lors de la création du dossier.");
                self::rediriger('proposition', 'afficherListe', ['idQuestion' => $idQuestion]);
            }

            $structures = $this->structurePropositionRepo->recupererParClePrimaires(array_keys($contenu));
            $structureMap = [];
            foreach ($structures as $s) {
                $structureMap[$s->getId()] = $s;
            }

            foreach ($contenu as $idStructure => $contenuSection) {
                if (!isset($structureMap[$idStructure])) continue;
                $structure = $structureMap[$idStructure];

                /** @var StructureProposition $structure */
                $section = new Section(null, $structure, $contenuSection);
                $this->sectionRepo->ajouter($section);
                $section->setId($this->sectionRepo->recupererDernierIdInsert());

                $associationSection = new AssocierSectionProposition($section, $propositionsEcrite);
                $this->associerSectionPropositionRepo->ajouter($associationSection);
            }

            if (!empty($auteurs)) {
                $coAuteurs = $this->utilisateurRepo->recupererParClePrimaires($auteurs);
                $associations = [];
                foreach ($coAuteurs as $coAuteur) {
                    $associations[] = new AssocierCoAuteur($coAuteur, $dossier);
                }
                $this->associerCoAuteurRepo->ajouterPlusieurs($associations);
            }

            MessageFlash::ajouter("success", "Proposition créée avec succès");
        } else {
            MessageFlash::ajouter("warning", "La période d'écriture a expiré");
        }
        self::rediriger('proposition', 'afficherListe', ['idQuestion' => $idQuestion]);


    }

    public function afficherFormulaireMiseAJour(): void
    {

        $idProposition = self::obtenirParametreGet('idProposition');
        $estAuteur = $this->propositionRepo->estAuteur(ConnexionUtilisateur::getLoginUtilisateurConnecte(), $idProposition);
        /** @var Proposition $proposition */
        $proposition = $this->propositionRepo->recupererParClePrimaire($idProposition);
        /** @var Dossier $dossier */
        $dossier = $this->dossierRepo->recupererParClePrimaire($proposition->getDossier()->getId());
         if ($dossier === null) {
             MessageFlash::ajouter("warning", "Une erreur est survenue.");
             self::rediriger('question', 'afficherListe');
         }

        if ($idProposition === null) {
            MessageFlash::ajouter("warning", "L'identifiant de la proposition est manquant.");
            self::rediriger('question', 'afficherListe');
        }

        if (!ConnexionUtilisateur::estConnecte() || !$estAuteur && !$this->associerCoAuteurRepo->estCoAuteur(ConnexionUtilisateur::getLoginUtilisateurConnecte(), $dossier->getId())) {
            MessageFlash::ajouter("warning", "Vous devez être connecté avec le compte de l'auteur ou d'un co-auteur. pour modifier une proposition.");
            self::rediriger('proposition', 'afficherListe', ['idQuestion' => $proposition->getQuestion()->getId()]);
        }

        /**
         * @var Question $question
         */
        $question = $this->questionRepo->recupererParClePrimaire($proposition->getQuestion()->getId());
        $now = new DateTime();

        if (($now >= $question->getDateDepartEcriture() && $now < $question->getDateDepartVote())) {

            $structure = $this->structurePropositionRepo->recupererParColonnes(['idQuestion' => $proposition->getQuestion()->getId()]);
            usort($structure, fn($a, $b) => $a->getOrdre() <=> $b->getOrdre());

            $sections = $this->sectionRepo->recupererParProposition($proposition);

            $titre = "Modifier la proposition";
            $cheminCorpsVue = 'proposition/formulaire.php';
            $action = "?controleur=proposition&action=mettreAJour&idProposition=" . rawurlencode($proposition->getId()) . "&idQuestion=" . rawurlencode($proposition->getQuestion()->getId());
            $utilisateurs = $this->utilisateurRepo->recuperer();
            $groupes = $this->groupeRepo->recuperer();
            $groupesParUtilisateur = $this->associerGroupeRepo->recupererGroupesParUtilisateur();


            $loginsCoAuteurs = $this->associerCoAuteurRepo->recupererLoginsParProposition($dossier);

            self::afficherVue('vueGenerale.php', [
                'titre' => $titre,
                'titreFormulaire' => $titre,
                'proposition' => $proposition,
                'cheminCorpsVue' => $cheminCorpsVue,
                'action' => $action,
                'loginAuteur' => ConnexionUtilisateur::getLoginUtilisateurConnecte(),
                'structure' => $structure,
                'sections' => $sections,
                'utilisateurs' => $utilisateurs,
                'groupes' => $groupes,
                'preRemplir' => true,
                'groupesParUtilisateur' => $groupesParUtilisateur,
                'estAuteur' => $estAuteur,
                'loginsCoAuteurs' => $loginsCoAuteurs,
            ]);
        } else {
            MessageFlash::ajouter("warning", "La periode d'écriture a expirée");
            self::rediriger('proposition', 'afficherDetail', ['idProposition' => $idProposition]);
        }
    }


    public function mettreAJour(): void
    {
        $idProposition = self::obtenirParametreGet('idProposition');
        $idQuestion = self::obtenirParametreGet('idQuestion');
        $titre = self::obtenirParametrePost('titre');
        $auteursSoumis = $_POST['auteurs'] ?? [];
        $contenuSoumis = $_POST['contenu'] ?? [];

        // Vérification que tous les paramètres sont présents
        if ($idProposition === null || $idQuestion === null || $titre === null || $contenuSoumis === null) {
            MessageFlash::ajouter("warning", "Tous les paramètres sont obligatoires.");
            self::rediriger('proposition', 'afficherFormulaireMiseAJour', ['idProposition' => $idProposition]);
        }

        $loginUser = ConnexionUtilisateur::getLoginUtilisateurConnecte();

        /** @var Proposition $proposition */
        $proposition = $this->propositionRepo->recupererParClePrimaire($idProposition);

        if ($proposition === null || (!$this->propositionRepo->estAuteur($loginUser, $idProposition) && !$this->associerCoAuteurRepo->estCoAuteur($loginUser, $proposition->getDossier()->getId()))) {
            MessageFlash::ajouter("warning", "Vous n'êtes pas l'auteur de cette proposition.");
            self::rediriger('proposition', 'afficherListe', ['idQuestion' => $idQuestion]);
        }

        $question = $this->questionRepo->recupererParClePrimaire($proposition->getQuestion()->getId());
        if ($question === null) {
            MessageFlash::ajouter("warning", "Question introuvable.");
            self::rediriger('proposition', 'afficherDetail', ['idProposition' => $idProposition]);
        }
        /** @var Question $question */
        $now = new DateTime();
        if (!($now >= $question->getDateDepartEcriture() && $now < $question->getDateDepartVote())) {
            MessageFlash::ajouter("warning", "La période d'écriture a expirée.");
            self::rediriger('proposition', 'afficherDetail', ['idProposition' => $idProposition]);
        }

        $contenuAChange = false;

        if ($proposition->getTitre() !== $titre) {
            $contenuAChange = true;
        } else {
            foreach ($contenuSoumis as $idSection => $texteSoumis) {
                $sectionActuelle = $this->sectionRepo->recupererParClePrimaire($idSection);
                if ($sectionActuelle === null) continue;
                /** @var Section $sectionActuelle */
                if ($sectionActuelle && trim($sectionActuelle->getTexteContenu()) !== trim($texteSoumis)) {
                    $contenuAChange = true;
                    break;
                }
            }
        }

        $auteursOntChange = false;
        /**
         * @var Dossier $dossier
         */
        $dossier = $this->dossierRepo->recupererParClePrimaire($proposition->getDossier()->getId());
        if ($dossier === null) {
             MessageFlash::ajouter("warning", "Une erreur est survenue.");
             self::rediriger('proposition', 'afficherDetail', ['idProposition' => $idProposition]);
        }
        $auteursActuels = $this->associerCoAuteurRepo->recupererLoginsParProposition($dossier);

        sort($auteursSoumis);
        sort($auteursActuels);

        if ($auteursSoumis !== $auteursActuels && $this->propositionRepo->estAuteur($loginUser, $idProposition)) {
            $auteursOntChange = true;
        }


        if ($contenuAChange) {
            $nouvelleProposition = new Proposition(null, $proposition->getAuteur(), $question, $titre, null, $now, 0, $proposition->getDossier());

            if ($this->propositionRepo->ajouter($nouvelleProposition)) {
                $nvPropositionId = $this->propositionRepo->recupererDernierIdInsert();
                $nvProposition = $this->propositionRepo->recupererParClePrimaire($nvPropositionId);
                if ($nvProposition === null) {
                    MessageFlash::ajouter("danger", "Erreur lors de la création.");
                    self::rediriger('proposition', 'afficherDetail', ['idProposition' => $idProposition]);
                }
                /** @var Proposition $nvProposition */

                $proposition->setEnPlace(0);
                $this->propositionRepo->mettreAJour($proposition);
                $nvProposition->setEnPlace(1);
                $this->propositionRepo->mettreAJour($nvProposition);

                foreach ($contenuSoumis as $idSection => $texteContenu) {
                    $sectionBase = $this->sectionRepo->recupererParClePrimaire($idSection);
                    if ($sectionBase === null) continue;
                    /**
                     * @var Section $sectionEgales
                     * @var Section $sectionBase
                     */
                    $sectionEgales = $this->sectionRepo->recupererParColonnes([
                        "texteContenu" => $texteContenu,
                        "idStructure" => $sectionBase->getStructure()->getId()
                    ])[0] ?? null;

                    $associationSectionProp = null;

                    if (!empty($sectionEgales)) {
                        $associationSectionProp = new AssocierSectionProposition($sectionEgales, $nvProposition);
                    } else {
                        $nvSection = new Section(null, $sectionBase->getStructure(), $texteContenu);
                        $this->sectionRepo->ajouter($nvSection);
                        $nvSection->setId($this->sectionRepo->recupererDernierIdInsert());

                        $associationSectionProp = new AssocierSectionProposition($nvSection, $nvProposition);
                    }
                    if ($associationSectionProp !== null) {
                        $this->associerSectionPropositionRepo->ajouter($associationSectionProp);
                    }
                }

                if (!$auteursOntChange) {
                    $auteursSoumis = $auteursActuels;
                } else {
                    $this->associerCoAuteurRepo->supprimerTousPourDossier($dossier);
                    $coAuteurs = $this->utilisateurRepo->recupererParClePrimaires($auteursSoumis);
                    $associations = [];
                    foreach ($coAuteurs as $coAuteur) {
                        $associations[] = new AssocierCoAuteur($coAuteur, $nvProposition->getDossier());
                    }
                    $this->associerCoAuteurRepo->ajouterPlusieurs($associations);
                }

                MessageFlash::ajouter("success", "Proposition réécrite (nouvelle version créée).");
                self::rediriger('proposition', 'afficherDetail', ['idProposition' => $nvProposition->getId()]);
            } else {
                MessageFlash::ajouter("danger", "Une erreur est survenue lors de la modification.");
                self::rediriger('proposition', 'afficherDetail', ['idProposition' => $idProposition]);
            }

        } elseif ($auteursOntChange) {
            $dossier = $this->dossierRepo->recupererParClePrimaire($proposition->getDossier()->getId());
            /** @var Dossier $dossier */
            $succesSuppression = $this->associerCoAuteurRepo->supprimerTousPourDossier($dossier);

            if ($succesSuppression) {
                if (!empty($auteursSoumis)) {
                    $coAuteurs = $this->utilisateurRepo->recupererParClePrimaires($auteursSoumis);
                    $associations = [];
                    foreach ($coAuteurs as $coAuteur) {
                        $associations[] = new AssocierCoAuteur($coAuteur, $proposition->getDossier());
                    }
                    $this->associerCoAuteurRepo->ajouterPlusieurs($associations);
                }
                MessageFlash::ajouter("success", "Liste des co-auteurs mise à jour.");
            } else {
                MessageFlash::ajouter("danger", "Erreur lors de la mise à jour des co-auteurs.");
            }

            self::rediriger('proposition', 'afficherDetail', ['idProposition' => $idProposition]);

        } else {
            MessageFlash::ajouter("info", "Aucune modification détectée.");
            self::rediriger('proposition', 'afficherDetail', ['idProposition' => $idProposition]);
        }
    }


    public function supprimer(): void
    {
        $idProposition = self::obtenirParametreGet('idProposition');
        $idQuestion = self::obtenirParametreGet('idQuestion');

        if ($idProposition === null) {
            MessageFlash::ajouter("warning", "L'identifiant de la proposition est manquant.");
            self::rediriger('question', 'afficherListe');
        }

        /**
         * @var Proposition $proposition
         */
        $proposition = $this->propositionRepo->recupererParClePrimaire($idProposition);

        if ($proposition === null) {
            MessageFlash::ajouter("warning", "La proposition n'existe pas.");
            self::rediriger('question', 'afficherListe');
        }

        /**
         * @var Question $question
         */
        $question = $this->questionRepo->recupererParClePrimaire($proposition->getQuestion()->getId());
        if ($question === null) {
             MessageFlash::ajouter("warning", "Question introuvable.");
             self::rediriger('question', 'afficherListe');
        }

        $now = new DateTime();
        if (($now >= $question->getDateDepartEcriture() && $now < $question->getDateDepartVote()) || $question->getOrganisateur()->getLogin() == ConnexionUtilisateur::getLoginUtilisateurConnecte()) {

            $succes = $this->propositionRepo->supprimer($idProposition);
            if ($succes) {
                if ($proposition->getEnPlace()) {
                    $anciennesVersions = $this->propositionRepo->recupererParColonnes(['loginAuteur' => ConnexionUtilisateur::getLoginUtilisateurConnecte(), 'idQuestion' => $proposition->getQuestion()->getId()]);
                    foreach ($anciennesVersions as $p) {
                        $this->propositionRepo->supprimer($p->getId());
                    }
                }
            }

            // On vérifie si suite à la suppression il y a des sections orphelines, si oui, on les supprime.
            $sectionsOrpheline = $this->sectionRepo->recupererSectionOrphelines();
            foreach ($sectionsOrpheline as $section) {
                $this->sectionRepo->supprimer($section->getId());
            }


            if (!$succes) {
                MessageFlash::ajouter("danger", "Une erreur est survenue lors de la suppression.");
                self::rediriger('proposition', 'afficherDetail', ['idProposition' => $idProposition]);
            }
            MessageFlash::ajouter("success", "Proposition supprimée avec succès");
            self::rediriger('proposition', 'afficherListe', ['idQuestion' => $idQuestion]);
        } else {
            MessageFlash::ajouter("warning", "La période d'écriture a expirée");
            self::rediriger('proposition', 'afficherDetail', ['idProposition' => $idProposition]);
        }
    }

    public function voirHistorique(): void
    {

        $idProposition = self::obtenirParametreGet('idProposition');
        $idQuestion = self::obtenirParametreGet('idQuestion');
        $loginUtilisateur = ConnexionUtilisateur::getLoginUtilisateurConnecte();

        /** @var Proposition $proposition */
        $proposition = $this->propositionRepo->recupererParClePrimaire($idProposition);
        if ($proposition === null) {
            MessageFlash::ajouter("warning", "Proposition introuvable.");
            self::rediriger('question', 'afficherListe', ['idQuestion' => $idQuestion]);
        }
        /** @var Dossier $dossier */
        $dossier = $this->dossierRepo->recupererParClePrimaire($proposition->getDossier()->getId());
        if ($dossier === null) {
            MessageFlash::ajouter("warning", "Une erreur est survenue.");
            self::rediriger('question', 'afficherListe', ['idQuestion' => $idQuestion]);
        }

        if (!$this->propositionRepo->estAuteur($loginUtilisateur, $idProposition) && !$this->associerCoAuteurRepo->estCoAuteur($loginUtilisateur, $dossier->getId()) && !ConnexionUtilisateur::estAdministrateur()) {
            MessageFlash::ajouter("warning", "Vous n'êtes pas auteur ou co-auteur de cette proposition.");
            self::rediriger('proposition', 'afficherDetail', ['idProposition' => $idProposition]);
        }

        if (!$proposition->getEnPlace()) {
            $proposition = $this->propositionRepo->recupererPropositionEnPlace($proposition);
            if (!$proposition) {
                MessageFlash::ajouter("warning", "Erreur lors de la recherche de la proposition en place.");
                self::rediriger('proposition', 'afficherListe', ['idQuestion' => $idQuestion]);
            }
        }

        $propositions = $this->propositionRepo->recupererParColonnes(['loginAuteur' => $proposition->getAuteur()->getLogin(), 'idQuestion' => $proposition->getQuestion()->getId()]);
        $titre = "{$proposition->getTitre()} - Historique des versions";
        $cheminCorpsVue = "proposition/listeVersions.php";

        self::afficherVue('vueGenerale.php', [
            'titre' => $titre,
            'proposition' => $proposition,
            'propositions' => $propositions,
            'cheminCorpsVue' => $cheminCorpsVue,
        ]);
    }

    /**
     * @return void
     * Permet de restaurer une ancienne version d'une proposition comme version en place.
     */

    public function restaurer(): void
    {

        $idProposition = self::obtenirParametreGet('idProposition');
        $idQuestion = self::obtenirParametreGet('idQuestion');
        $loginUtilisateur = ConnexionUtilisateur::getLoginUtilisateurConnecte();

        /** @var Proposition $proposition */
        $proposition = $this->propositionRepo->recupererParClePrimaire($idProposition);
        if ($proposition === null) {
            MessageFlash::ajouter("warning", "Proposition introuvable.");
            self::rediriger('question', 'afficherListe', ['idQuestion' => $idQuestion]);
        }
        /** @var Dossier $dossier */
        $dossier = $this->dossierRepo->recupererParClePrimaire($proposition->getDossier()->getId());
        if ($dossier === null) {
            MessageFlash::ajouter("warning", "Une erreur est survenue.");
             self::rediriger('question', 'afficherListe', ['idQuestion' => $idQuestion]);
        }

        if ($this->propositionRepo->estAuteur($loginUtilisateur, $idProposition) || ConnexionUtilisateur::estAdministrateur() || $this->associerCoAuteurRepo->estCoAuteur($loginUtilisateur, $dossier->getId())) {
            if ($proposition->getEnPlace()) {
                MessageFlash::ajouter("warning", "Cette version est déjà celle en place.");
            } else {
                $propositionEnPlace = $this->propositionRepo->recupererPropositionEnPlace($proposition);
                $propositionEnPlace->setEnPlace(0);
                $this->propositionRepo->mettreAJour($propositionEnPlace);

                $proposition->setEnPlace(1);
                $this->propositionRepo->mettreAJour($proposition);

                MessageFlash::ajouter("success", "Proposition restaurée avec succès.");
            }
            self::rediriger('proposition', 'afficherDetail', ['idProposition' => $idProposition]);
        }
        MessageFlash::ajouter("warning", "Vous n'êtes pas l'auteur de cette proposition.");
        self::rediriger('proposition', 'afficherListe', ['idQuestion' => $idQuestion]);
    }

    public function afficherFusion(): void
    {
        $idProposition = self::obtenirParametreGet('idProposition');
        $idQuestion = self::obtenirParametreGet('idQuestion');
        $loginUtilisateur = ConnexionUtilisateur::getLoginUtilisateurConnecte();


        /** @var Proposition $propositionFille */
        $propositionFille = $this->propositionRepo->recupererParClePrimaire($idProposition);
        if ($propositionFille === null) {
            MessageFlash::ajouter("warning", "La proposition n'existe pas.");
            self::rediriger('proposition', 'afficherListe', ['idQuestion' => $idQuestion]);
        } elseif ($propositionFille->getEnPlace()) {
            MessageFlash::ajouter("warning", "La proposition est déjà en place.");
            self::rediriger('proposition', 'afficherListe', ['idQuestion' => $idQuestion]);
        }

        /** @var Dossier $dossier */
        $dossier = $this->dossierRepo->recupererParClePrimaire($propositionFille->getDossier()->getId());
        if ($dossier === null) {
            MessageFlash::ajouter("warning", "Une erreur est survenue.");
            self::rediriger('proposition', 'afficherListe', ['idQuestion' => $idQuestion]);
        }

        if (!$this->propositionRepo->estAuteur($loginUtilisateur, $propositionFille->getId()) && !$this->associerCoAuteurRepo->estCoAuteur($loginUtilisateur, $dossier->getId())) {
            MessageFlash::ajouter("warning", "Vous n'êtes pas auteur ou co-auteur de cette proposition.");
            self::rediriger('proposition', 'afficherListe', ['idQuestion' => $idQuestion]);
        }

        /** @var Proposition $propositionMere */
        $propositionMere = $this->propositionRepo->recupererPropositionEnPlace($propositionFille);
        if ($propositionMere === null) {
            MessageFlash::ajouter("warning", "Erreur lors de la recherche de la proposition mère.");
            self::rediriger('proposition', 'afficherListe', ['idQuestion' => $idQuestion]);
        }

        /** @var Section[] $sectionsFille */
        $sectionsFille = $this->sectionRepo->recupererParProposition($propositionFille);
        usort($sectionsFille, fn($a, $b) => $a->getStructure()->getId() <=> $b->getStructure()->getId());
        /** @var Section[] $sectionsMere */
        $sectionsMere = $this->sectionRepo->recupererParProposition($propositionMere);
        usort($sectionsMere, fn($a, $b) => $a->getStructure()->getId() <=> $b->getStructure()->getId());

        /** @var Section[][] $sectionsDifferente */
        $sectionsDifferente = [];

        if (sizeof($sectionsMere) != sizeof($sectionsFille)) {
            MessageFlash::ajouter("warning", "Incohérence entre sections mères et filles.");
            self::rediriger('proposition', 'afficherListe', ['idQuestion' => $idQuestion]);
        }

        for ($i = 0; $i < sizeof($sectionsMere); $i++) {
            if (!$sectionsFille[$i]->equals($sectionsMere[$i])) {
                $sectionsDifferente[$sectionsMere[$i]->getStructure()->getId()] = [$sectionsFille[$i], $sectionsMere[$i]];
            }
        }

        if (empty($sectionsDifferente)) {
            MessageFlash::ajouter("info", "Les deux propositions sont déjà les mêmes.");
            self::rediriger('proposition', 'afficherListe', ['idQuestion' => $idQuestion]);
        }

        $titre = "Fusion de proposition";
        $cheminCorpsVue = "proposition/fusion.php";
        $structure = $this->structurePropositionRepo->recupererParColonnes(['idQuestion' => $idQuestion]);
        $sectionsMere = $this->sectionRepo->recupererParProposition($propositionMere);
        $sectionsFille = $this->sectionRepo->recupererParProposition($propositionFille);


        self::afficherVue('vueGenerale.php', [
            'titre' => $titre,
            'cheminCorpsVue' => $cheminCorpsVue,
            'propositionMere' => $propositionMere,
            'propositionFille' => $propositionFille, # La proposition qu'on modifie
            'idQuestion' => $idQuestion,
            'structure' => $structure,
            'sectionsMere' => $sectionsMere,
            'sectionsFille' => $sectionsFille,
        ]);
    }
}
