<?php

namespace App\Demos\Controleur;

use App\Demos\Lib\ConnexionUtilisateur;
use App\Demos\Lib\MessageFlash;
use App\Demos\Modele\DataObject\AssocierTheme;
use App\Demos\Modele\DataObject\Question;
use App\Demos\Modele\DataObject\RoleQuestion;
use App\Demos\Modele\DataObject\StructureProposition;
use App\Demos\Modele\DataObject\Themes;
use App\Demos\Modele\DataObject\Utilisateur;
use App\Demos\Modele\Repository\AssocierGroupeRepository;
use App\Demos\Modele\Repository\AssocierThemeRepository;
use App\Demos\Modele\Repository\BulletinRepository;
use App\Demos\Modele\Repository\GroupeRepository;
use App\Demos\Modele\Repository\InvitationGroupeRepository;
use App\Demos\Modele\Repository\PropositionRepository;
use App\Demos\Modele\Repository\QuestionRepository;
use App\Demos\Modele\Repository\RoleQuestionsRepository;
use App\Demos\Modele\Repository\StructurePropositionRepository;
use App\Demos\Modele\Repository\ThemesRepository;
use App\Demos\Modele\Repository\TypeVoteRepository;
use App\Demos\Modele\Repository\UtilisateurRepository;
use App\Demos\Modele\Repository\VoteRepository;
use DateTime;
use Exception;

class ControleurQuestion extends ControleurGenerique
{
    private QuestionRepository $questionRepo;
    private AssocierThemeRepository $associerThemeRepo;
    private ThemesRepository $themesRepo;
    private UtilisateurRepository $utilisateurRepo;
    private TypeVoteRepository $typeVoteRepo;
    private GroupeRepository $groupeRepo;
    private AssocierGroupeRepository $associerGroupeRepo;
    private roleQuestionsRepository $roleQuestionsRepo;
    private StructurePropositionRepository $structurePropositionRepo;
    private PropositionRepository $propositionRepo;
    private BulletinRepository $bulletinRepo;
    private VoteRepository $voteRepo;

    public function __construct(
        InvitationGroupeRepository $invitationGroupeRepo,
        QuestionRepository $questionRepo,
        AssocierThemeRepository $associerThemeRepo,
        ThemesRepository $themesRepo,
        UtilisateurRepository $utilisateurRepo,
        TypeVoteRepository $typeVoteRepo,
        GroupeRepository $groupeRepo,
        AssocierGroupeRepository $associerGroupeRepo,
        RoleQuestionsRepository $roleQuestionsRepo,
        StructurePropositionRepository $structurePropositionRepo,
        PropositionRepository $propositionRepo,
        BulletinRepository $bulletinRepo,
        VoteRepository $voteRepo,
    )
    {
        parent::__construct($invitationGroupeRepo);
        $this->questionRepo = $questionRepo;
        $this->associerThemeRepo = $associerThemeRepo;
        $this->themesRepo = $themesRepo;
        $this->utilisateurRepo = $utilisateurRepo;
        $this->typeVoteRepo = $typeVoteRepo;
        $this->groupeRepo = $groupeRepo;
        $this->associerGroupeRepo = $associerGroupeRepo;
        $this->roleQuestionsRepo = $roleQuestionsRepo;
        $this->structurePropositionRepo = $structurePropositionRepo;
        $this->propositionRepo = $propositionRepo;
        $this->bulletinRepo = $bulletinRepo;
        $this->voteRepo = $voteRepo;
    }
    
    public function afficherListe(): void
    {
        $questionsEcrite = $this->questionRepo->recupererParEcrite(ConnexionUtilisateur::getLoginUtilisateurConnecte());
        $questions = $this->questionRepo->recuperer();

        $themesParQuestion = $this->associerThemeRepo->recupererThemesPourQuestions($questions);

        $titre = "Liste des questions";
        $cheminCorpsVue = 'question/liste.php';
        $themes = $this->themesRepo->recuperer();

        $utilisateurs = $this->utilisateurRepo->recuperer();
        $utilisateursParLogin = [];
        foreach ($utilisateurs as $user) {
            $utilisateursParLogin[$user->getLogin()] = $user;
        }

        self::afficherVue('vueGenerale.php', [
            'titre' => $titre,
            'cheminCorpsVue' => $cheminCorpsVue,
            'questions' => $questions,
            'questionsEcrite' => $questionsEcrite,
            'themesParQuestion' => $themesParQuestion,
            'themes' => $themes,
            'utilisateursParLogin' => $utilisateursParLogin,
            'estAdmin' => ConnexionUtilisateur::estAdministrateur(),
            ]);
    }

    public function afficherDetail(): void
    {
        $id = self::obtenirParametreGet('idQuestion');

        if ($id === null) {
            MessageFlash::ajouter("warning", "L'identifiant de la question est manquant.");
            self::rediriger('question', 'afficherListe');
        }

        $question = $this->questionRepo->recupererParClePrimaire($id);
        /** @var Question $question */

        if ($question === null) {
            MessageFlash::ajouter("warning", "La question demandée n'existe pas.");
            self::rediriger('question', 'afficherListe');
        }

        $estOrga = $this->questionRepo->estOrga(ConnexionUtilisateur::getLoginUtilisateurConnecte(), $id);
        $titre = "Détails de la question : " . htmlspecialchars($question->getTitre());
        $cheminCorpsVue = 'question/detail.php';
        $themesAssocies = $this->associerThemeRepo->recupererParColonnes(['idQuestion' => $id]);
        $organisateur = $this->utilisateurRepo->recupererParClePrimaire($question->getOrganisateur()->getLogin());

        self::afficherVue('vueGenerale.php', ['titre' => $titre, 'question' => $question, 'cheminCorpsVue' => $cheminCorpsVue, 'estAdmin' => ConnexionUtilisateur::estAdministrateur(), 'estConnecte' => ConnexionUtilisateur::estConnecte(), 'estOrga' => $estOrga, 'themesAssocies' => $themesAssocies, 'organisateur' => $organisateur]);
    }

    public function afficherFormulaireCreation(): void
    {

        if (!ConnexionUtilisateur::estConnecte()) {
            MessageFlash::ajouter("warning", "Vous devez être connecté pour créer une nouvelle question.");
            self::rediriger('question', 'afficherListe');
        }

        $titre = "Créer une nouvelle question";
        $cheminCorpsVue = 'question/formulaire.php';
        $typesVotes = $this->typeVoteRepo->recuperer();
        $utilisateurs = $this->utilisateurRepo->recuperer();
        $themes = $this->themesRepo->recuperer();

        $groupes = $this->groupeRepo->recuperer();
        $groupesParUtilisateur = $this->associerGroupeRepo->recupererGroupesParUtilisateur();

        self::afficherVue('vueGenerale.php', ['titre' => $titre, 'cheminCorpsVue' => $cheminCorpsVue, 'utilisateurs' => $utilisateurs, 'typesVotes' => $typesVotes, 'loginOrga' => ConnexionUtilisateur::getLoginUtilisateurConnecte(), 'themes' => $themes, 'question' => null, 'preRemplir' => false, 'action' => 'creer', 'themesAssocies' => [], 'structure' => [], 'groupes' => $groupes, 'groupesParUtilisateur' => $groupesParUtilisateur, 'loginsAuteurs' => [], 'loginsVotants' => []]);
    }

    /**
     * @throws Exception
     */

    public function creer(): void
    {
        $titre = self::obtenirParametreGet('titre');
        $login = rawurldecode(self::obtenirParametreGet('loginOrganisateur'));
        $texte = self::obtenirParametreGet('texte');
        $typeVote = self::obtenirParametreGet('typeVote');
        $resultatLibre = (bool) self::obtenirParametreGet('resultatLibre');
        $dateDebutEcriture = self::obtenirParametreGet('dateDebutEcriture');
        $dateDebutVote = self::obtenirParametreGet('dateDebutVote');
        $dateFinVote = self::obtenirParametreGet('dateFinVote');
        $auteurs = $_GET['auteurs'] ?? [];
        $votants = $_GET['votants'] ?? [];
        $sections = $_GET['sections'] ?? [];
        $themes = $_GET['themes'] ?? [];


        if ($titre === null || $texte === null || $typeVote === null || $dateDebutEcriture === null || $dateDebutVote === null || $dateFinVote === null) {
            MessageFlash::ajouter("warning", "Tous les paramètres sont obligatoires.");
            self::rediriger('question', 'afficherFormulaireCreation');
        }

        $aDuplication = count($sections) > count(array_unique($sections));
        if ($aDuplication) {
            MessageFlash::ajouter("warning", "Il ne peut pas avoir deux sections avec le même titre.");
            self::rediriger('question', 'afficherFormulaireCreation');
        }

        // Vérification de l'ordre chronologique
        if ($dateDebutEcriture >= $dateDebutVote || $dateDebutVote >= $dateFinVote) {
            MessageFlash::ajouter("warning", "Les dates ne respectent pas l'ordre : début d'écriture < début du vote < fin du vote.");
            self::rediriger('question', 'afficherFormulaireCreation');
        }

        $idsAvant = $this->questionRepo->recupererParEcrite($login);

        $themes = $this->themesRepo->filtrerThemesExistants($themes);

        if (empty($themes)) {
            MessageFlash::ajouter("warning", "Il faut au moins un thème valide.");
            self::rediriger('question', 'afficherFormulaireCreation');
        }

        $utilisateur = $this->utilisateurRepo->recupererParClePrimaire($login);
        /** @var Utilisateur $utilisateur */
        $this->questionRepo->ajouter(new Question(null, $utilisateur, $titre, $texte, $typeVote, $resultatLibre, new DateTime($dateDebutEcriture), new DateTime($dateDebutVote), new DateTime($dateFinVote)));

        $idsApres = $this->questionRepo->recupererParEcrite($login);

        $idQuestion = null;
        foreach ($idsApres as $id) {
            if (!in_array($id, $idsAvant)) {
                $idQuestion = $id;
                break;
            }
        }

        $question = null;
        if ($idQuestion !== null) {
            /** @var Question $question */
            $question = $this->questionRepo->recupererParClePrimaire($idQuestion);
            if ($question === null) {
                MessageFlash::ajouter("warning", "Question introuvable.");
                self::rediriger('question', 'afficherListe');
            }
        }

        if ($question !== null && !empty($auteurs)) {
            $auteursObjets = $this->utilisateurRepo->recupererParClePrimaires($auteurs);
            /** @var Utilisateur[] $auteursObjets */
            $rolesAuteurs = [];
            foreach ($auteursObjets as $auteur) {
                $rolesAuteurs[] = new RoleQuestion($auteur, $question, 'auteur');
            }
            $this->roleQuestionsRepo->ajouterPlusieurs($rolesAuteurs);
        }

        if ($question !== null && !empty($votants)) {
            $votantsObjets = $this->utilisateurRepo->recupererParClePrimaires($votants);
            /** @var Utilisateur[] $votantsObjets */
            $rolesVotants = [];
            foreach ($votantsObjets as $votant) {
                $rolesVotants[] = new RoleQuestion($votant, $question, 'votant');
            }
            $this->roleQuestionsRepo->ajouterPlusieurs($rolesVotants);
        }


        if ($question !== null && !empty($sections)) {
            $structures = [];
            $i = 1;
            foreach ($sections as $section) {
                $structures[] = new StructureProposition(null, $question, $section, $i);
                $i++;
            }
            $this->structurePropositionRepo->ajouterPlusieurs($structures);
        }

        if ($question !== null) {
            $themesObjets = $this->themesRepo->recupererParClePrimaires($themes);
            /** @var Themes[] $themesObjets */
            $assosThemes = [];
            foreach ($themesObjets as $theme) {
                $assosThemes[] = new AssocierTheme($question, $theme);
            }
            $this->associerThemeRepo->ajouterPlusieurs($assosThemes);

            MessageFlash::ajouter("success", "Question créée avec succès");
            self::rediriger('question', 'afficherDetail', ['idQuestion' => $idQuestion]);
        }
    }


    public function afficherFormulaireMiseAJour(): void
    {
        if (!ConnexionUtilisateur::estConnecte()) {
            MessageFlash::ajouter("warning", "Vous devez être connecté avec le compte du créateur pour modifier une question.");
            self::rediriger('question', 'afficherListe');
        }

        $id = self::obtenirParametreGet('idQuestion');

        if ($id === null) {
            self::afficherErreur("L'identifiant de la question est manquant.");
            return;
        }

        if (!$this->questionRepo->estOrga(ConnexionUtilisateur::getLoginUtilisateurConnecte(), $id)) {
            MessageFlash::ajouter("warning", "Vous devez être l'organisateur de la question pour la modifier.");
            self::rediriger('question', 'afficherDetail', ['idQuestion' => $id]);
        }

        /**
         * @var Question $question
         */
        $question = $this->questionRepo->recupererParClePrimaire($id);

        if ($question === null) {
            self::afficherErreur("La question n'existe pas.");
            return;
        }

        $now = new DateTime();
        if ($now < $question->getDateDepartEcriture()) {

            $structure = $this->structurePropositionRepo->recupererParColonnes(['idQuestion' => $id]);

            $titre = "Modifier la question";
            $cheminCorpsVue = 'question/formulaire.php';
            $utilisateurs = $this->utilisateurRepo->recuperer();
            $typesVotes = $this->typeVoteRepo->recuperer();
            $themes = $this->themesRepo->recuperer();
            $themesAssocies = $this->associerThemeRepo->recupererParColonnes(['idQuestion' => $id]);


            $groupes = $this->groupeRepo->recuperer();
            $groupesParUtilisateur = $this->associerGroupeRepo->recupererGroupesParUtilisateur();



            $rolesAuteurs = $this->roleQuestionsRepo->recupererParColonnes(['idQuestion' => $id, 'role' => 'auteur']);
            $loginsAuteurs = array_map(fn($r) => $r->getUtilisateur()->getLogin(), $rolesAuteurs);

            $rolesVotants = $this->roleQuestionsRepo->recupererParColonnes(['idQuestion' => $id, 'role' => 'votant']);
            $loginsVotants = array_map(fn($r) => $r->getUtilisateur()->getLogin(), $rolesVotants);

            self::afficherVue('vueGenerale.php', ['titre' => $titre, 'question' => $question, 'id' => $id, 'cheminCorpsVue' => $cheminCorpsVue, 'utilisateurs' => $utilisateurs, 'typesVotes' => $typesVotes, 'structure' => $structure, 'loginOrga' => ConnexionUtilisateur::getLoginUtilisateurConnecte(), 'themes' => $themes, 'themesAssocies' => $themesAssocies, 'preRemplir' => true, 'action' => 'mettreAJour', 'groupes' => $groupes, 'groupesParUtilisateur' => $groupesParUtilisateur, 'loginsAuteurs' => $loginsAuteurs, 'loginsVotants' => $loginsVotants]);
        } else {
            MessageFlash::ajouter("warning", "Vous ne pouvez plus modifier la question.");
            self::rediriger('question', 'afficherDetail', ['idQuestion' => $id]);
        }
    }

    /**
     * @throws Exception
     */

    public function mettreAJour(): void
    {
        $idQuestion = self::obtenirParametreGet('id');
        $login = rawurldecode(self::obtenirParametreGet('loginOrganisateur'));
        $titre = self::obtenirParametreGet('titre');
        $texte = self::obtenirParametreGet('texte');
        $typeVote = self::obtenirParametreGet('typeVote');
        $resultatLibre = (bool) self::obtenirParametreGet('resultatLibre');
        $structure = $_GET['sections'];
        $dateDebutEcriture = self::obtenirParametreGet('dateDebutEcriture');
        $dateDebutVote = self::obtenirParametreGet('dateDebutVote');
        $dateFinVote = self::obtenirParametreGet('dateFinVote');
        $themes = $_GET['themes'] ?? [];
        $auteurs = $_GET['auteurs'] ?? [];
        $votants = $_GET['votants'] ?? [];


        if ($idQuestion === null || $titre === null || $texte === null || $typeVote === null) {
            MessageFlash::ajouter("warning", "Tous les paramètres sont obligatoires.");
            self::rediriger('question', 'afficherFormulaireMiseAJour', ['idQuestion' => $idQuestion]);
        }

        /**
         * @var Question $question
         */
        $question = $this->questionRepo->recupererParClePrimaire($idQuestion);
        if ($question === null || !$this->questionRepo->estOrga($login, $idQuestion)) {
            MessageFlash::ajouter("warning", "La question n'existe pas.");
            self::rediriger('question', 'afficherListe');
        }

        $now = new DateTime();
        if ($now < $question->getDateDepartEcriture()) {
            $aDuplication = count($structure) > count(array_unique($structure));
            if ($aDuplication) {
                MessageFlash::ajouter("warning", "Il ne peut pas avoir deux sections avec le même titre.");
                self::rediriger('question', 'afficherFormulaireMiseAJour', ['idQuestion' => $idQuestion]);
            }

            $this->roleQuestionsRepo->supprimerTousPourQuestion($idQuestion);
            $this->structurePropositionRepo->supprimerToutPourQuestion($idQuestion);
            $this->associerThemeRepo->supprimerTousPourQuestion($idQuestion);

            if (!empty($auteurs)) {
                $utilisateurs = $this->utilisateurRepo->recupererParClePrimaires($auteurs);
                /** @var Utilisateur[] $utilisateurs */
                $rolesAuteurs = [];
                foreach ($utilisateurs as $user) {
                    if (!$this->questionRepo->estOrga($user->getLogin(), $idQuestion)) {
                        $rolesAuteurs[] = new RoleQuestion($user, $question, 'auteur');
                    }
                }
                $this->roleQuestionsRepo->ajouterPlusieurs($rolesAuteurs);
            }

            if (!empty($votants)) {
                $utilisateurs = $this->utilisateurRepo->recupererParClePrimaires($votants);
                $rolesVotants = [];
                foreach ($utilisateurs as $user) {
                    if (!$this->questionRepo->estOrga($user->getLogin(), $idQuestion)) {
                        $rolesVotants[] = new RoleQuestion($user, $question, 'votant');
                    }
                }
                $this->roleQuestionsRepo->ajouterPlusieurs($rolesVotants);
            }

            if ($dateDebutEcriture === null || $dateDebutVote === null || $dateFinVote === null) {
                MessageFlash::ajouter("warning", "Tous les paramètres sont obligatoires.");
                self::rediriger('question', 'afficherFormulaireMiseAJour', ['idQuestion' => $idQuestion]);
            }

            if (!empty($structure)) {
                $structures = [];
                $i = 1;
                foreach ($structure as $section) {
                    $structures[] = new StructureProposition(null, $question, $section, $i);
                    $i++;
                }
                $this->structurePropositionRepo->ajouterPlusieurs($structures);
            }


            // Vérification de l'ordre chronologique
            if ($dateDebutEcriture >= $dateDebutVote || $dateDebutVote >= $dateFinVote) {
                MessageFlash::ajouter("warning", "Les dates ne respectent pas l'ordre : début d'écriture < début du vote < fin du vote.");
                self::rediriger('question', 'afficherFormulaireMiseAJour', ['idQuestion' => $idQuestion]);
            }

            $question = $this->questionRepo->recupererParClePrimaire($idQuestion);
            /** @var Question $question */
            if ($question === null) {
                MessageFlash::ajouter("warning", "La question n'existe pas.");
                self::rediriger('question', 'afficherListe');
            }

            $themes = $this->themesRepo->filtrerThemesExistants($themes);
            if (empty($themes)) {
                MessageFlash::ajouter("warning", "Il faut au moins un thème valide.");
                self::rediriger('question', 'afficherFormulaireMiseAJour', ['idQuestion' => $idQuestion]);
            }

            $themesObjets = $this->themesRepo->recupererParClePrimaires($themes);
            /** @var Themes[] $themesObjets */
            $assosThemes = [];
            foreach ($themesObjets as $theme) {
                $assosThemes[] = new AssocierTheme($question, $theme);
            }
            $this->associerThemeRepo->ajouterPlusieurs($assosThemes);

            $utilisateur = $this->utilisateurRepo->recupererParClePrimaire($login);
            if ($utilisateur === null) {
                MessageFlash::ajouter("danger", "Utilisateur inconnu.");
                self::rediriger('question', 'afficherDetail', ['idQuestion' => $idQuestion]);
            }
            /** @var Utilisateur $utilisateur */
            $succes = $this->questionRepo->mettreAJour(new Question($idQuestion, $utilisateur, $titre, $texte, $typeVote, $resultatLibre, new DateTime($dateDebutEcriture), new DateTime($dateDebutVote), new DateTime($dateFinVote)));

            if (!$succes) {
                MessageFlash::ajouter("danger", "Une erreur est survenue lors de la modification.");
                self::rediriger('question', 'afficherDetail', ['idQuestion' => $idQuestion]);
            }
            MessageFlash::ajouter("success", "Question modifiée avec succès");
        } else {
            MessageFlash::ajouter("warning", "Période de modification expirée");
        }
        self::rediriger('question', 'afficherDetail', ['idQuestion' => $idQuestion]);
    }


    public function supprimer(): void
    {
        $id = self::obtenirParametreGet('idQuestion');

        if ($id === null) {
            MessageFlash::ajouter("warning", "L'identifiant de la question est manquant.");
            self::rediriger('question', 'afficherListe');
        }

        $question = $this->questionRepo->recupererParClePrimaire($id);

        if ($question === null) {
            MessageFlash::ajouter("warning", "La question à supprimer n'existe pas.");
            self::rediriger('question', 'afficherListe');
        }

        $this->questionRepo->supprimer($id);
        MessageFlash::ajouter("success", "Question supprimée avec succès");
        self::rediriger('question', 'afficherListe');
    }

    public function afficherResultat(): void
    {
        $idQuestion = self::obtenirParametreGet('idQuestion');
        $question = $this->questionRepo->recupererParClePrimaire($idQuestion);
        /** @var Question $question */

        if ($question === null) {
            MessageFlash::ajouter("warning", "La question n'existe pas.");
            self::rediriger('question', 'afficherListe');
        }

        $propositions = $this->propositionRepo->recupererParColonnes(['idQuestion' => $idQuestion, 'enPlace' => 1]);

        $estOrga = $this->questionRepo->estOrga(ConnexionUtilisateur::getLoginUtilisateurConnecte(), $idQuestion);
        $estAdmin = ConnexionUtilisateur::estAdministrateur();

        // Logique de confidentialité
        $accesComplet = $estOrga || $estAdmin || $question->getResultatLibre();

        if ($propositions[0]->getPosition() == null) {
            $namespace = 'App\\Demos\\Modele\\AlgorithmeVote\\';
            $nomClasse = $namespace . 'AlgorithmeVote' . $question->getTypeVote();

            if (class_exists($nomClasse)) {
                $algo = new $nomClasse($question, $this->bulletinRepo, $this->voteRepo, $this->propositionRepo, $this->utilisateurRepo);
                $propositions = $algo->calculerResultat();
            } else {
                usort($propositions, function ($a, $b) {
                    return $a->getPosition() <=> $b->getPosition();
                });
            }
        }

        // Si pas d'accès complet, on ne garde que le gagnant (le premier après tri)
        if (!$accesComplet && !empty($propositions)) {
            $propositions = [$propositions[0]];
        }

        $titrePage = $accesComplet ? "Classement des propositions" : "Résultat du vote";

        // Affichage du classement
        self::afficherVue('vueGenerale.php', ['titre' => $titrePage, 'cheminCorpsVue' => 'proposition/classementProposition.php', 'propositions' => $propositions, 'question' => $question, 'estAuteur' => false, 'estAdmin' => $estAdmin, 'now' => new DateTime(), 'estRestreint' => !$accesComplet]);
    }


    public function basculerResultatLibre(): void
    {
        $idQuestion = self::obtenirParametreGet('idQuestion');
        $login = ConnexionUtilisateur::getLoginUtilisateurConnecte();

        if ($idQuestion === null) {
            MessageFlash::ajouter("warning", "Identifiant manquant.");
            self::rediriger('question', 'afficherListe');
        }

        /** @var Question $question */
        $question = $this->questionRepo->recupererParClePrimaire($idQuestion);

        if ($question === null) {
            MessageFlash::ajouter("warning", "Question inexistante.");
            self::rediriger('question', 'afficherListe');
        }

        if (!$this->questionRepo->estOrga($login, $idQuestion) && !ConnexionUtilisateur::estAdministrateur()) {
            MessageFlash::ajouter("warning", "Droit insuffisant.");
            self::rediriger('proposition', 'afficherListe', ['idQuestion' => $idQuestion]);
        }

        $question->setResultatLibre(!$question->getResultatLibre());
        $this->questionRepo->mettreAJour($question);

        MessageFlash::ajouter("success", "Confidentialité mise à jour.");
        // Redirection vers la liste des propositions pour mettre à jour le bouton
        self::rediriger('proposition', 'afficherListe', ['idQuestion' => $idQuestion]);
    }
}
