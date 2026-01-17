<?php
namespace App\Demos\Controleur;
use App\Demos\Lib\ConnexionUtilisateur;
use App\Demos\Lib\MessageFlash;
use App\Demos\Modele\DataObject\Bulletin;
use App\Demos\Modele\DataObject\Proposition;
use App\Demos\Modele\DataObject\Question;
use App\Demos\Modele\DataObject\Utilisateur;
use App\Demos\Modele\DataObject\Vote;
use App\Demos\Modele\Repository\BulletinRepository;
use App\Demos\Modele\Repository\InvitationGroupeRepository;
use App\Demos\Modele\Repository\PropositionRepository;
use App\Demos\Modele\Repository\QuestionRepository;
use App\Demos\Modele\Repository\UtilisateurRepository;
use App\Demos\Modele\Repository\VoteRepository;
use DateTime;

class ControleurBulletin extends ControleurGenerique
{
    private QuestionRepository $questionRepo;
    private PropositionRepository $propositionRepo;
    private BulletinRepository $bulletinRepo;
    private VoteRepository $voteRepo;
    private UtilisateurRepository $utilisateurRepo;

    public function __construct(InvitationGroupeRepository $invitationGroupeRepo,
                                QuestionRepository         $questionRepo,
                                PropositionRepository      $propositionRepo,
                                BulletinRepository         $bulletinRepo,
                                VoteRepository             $voteRepo,
                                UtilisateurRepository      $utilisateurRepo)
    {
        parent::__construct($invitationGroupeRepo);
        $this->questionRepo = $questionRepo;
        $this->propositionRepo = $propositionRepo;
        $this->bulletinRepo = $bulletinRepo;
        $this->voteRepo = $voteRepo;
        $this->utilisateurRepo = $utilisateurRepo;
    }

    public function afficherFormulaireCreation(): void
    {
        $idQuestion = self::obtenirParametreGet("idQuestion");
        /**
         * @var Question $question
         */
        $question = $this->questionRepo->recupererParClePrimaire($idQuestion);
        if ($question === null) {
            MessageFlash::ajouter("warning", "La question n'existe pas.");
            self::rediriger("question", "afficherListe");
        }
        $typeVote = $question->getTypeVote();
        $propositions = $this->propositionRepo->recupererPropositionsEnPlace($question);
        $now = new DateTime();

        if ($now >= $question->getDateDepartVote() && $now < $question->getDateFinVote()) {

            $titre = "Soumettre un bulletin";
            $cheminCorpsVue = 'bulletin/' . $typeVote . '/formulaire.php';
            self::afficherVue('vueGenerale.php', [
                "titre" => $titre,
                "cheminCorpsVue" => $cheminCorpsVue,
                "propositions" => $propositions,
                "idQuestion" => $idQuestion,
                "votes" => null, // Pas de votes existants
                "estMiseAJour" => false // Mode création explicite
            ]);
        } else {
            MessageFlash::ajouter("warning", "Vous n'êtes pas en période de vote !");
            self::rediriger("question", "afficherListe");
        }
    }

    public function afficherFormulaireMiseAJour(): void
    {
        $idQuestion = self::obtenirParametreGet("idQuestion");
        $question = $this->questionRepo->recupererParClePrimaire($idQuestion);
        if ($question === null) {
            MessageFlash::ajouter("warning", "La question n'existe pas.");
            self::rediriger("question", "afficherListe");
        }
        /** @var Question $question */
        $typeVote = $question->getTypeVote();
        $propositions = $this->propositionRepo->recupererPropositionsEnPlace($question);
        /**
         * @var Bulletin $bulletin
         */
        $bulletin = $this->bulletinRepo->recupererParColonnes(['loginUtilisateur' => ConnexionUtilisateur::getLoginUtilisateurConnecte(), 'idQuestion' => $idQuestion]);
        $votes = $this->voteRepo->recupererParColonnes(['idBulletin' => $bulletin[0]->getId()]);
        $now = new DateTime();
        if ($now >= $question->getDateDepartVote() && $now < $question->getDateFinVote()) {
            $titre = "Mettre à jour le bulletin";
            $cheminCorpsVue = 'bulletin/' . $typeVote . '/formulaire.php';
            self::afficherVue('vueGenerale.php', [
                "titre" => $titre,
                "cheminCorpsVue" => $cheminCorpsVue,
                "propositions" => $propositions,
                "idQuestion" => $idQuestion,
                "idBulletin" => $bulletin[0]->getId(),
                "votes" => $votes,
                "estMiseAJour" => true
            ]);
        } else {
            MessageFlash::ajouter("warning", "La période de vote n'est pas en cours !");
            self::rediriger("question", "afficherListe");
        }
    }

    public function creer(): void
    {
        $idQuestion = self::obtenirParametrePost("idQuestion");
        /**
         * @var Question $question
         */
        $question = $this->questionRepo->recupererParClePrimaire($idQuestion);
        if ($question === null) {
            MessageFlash::ajouter("warning", "La question n'existe pas.");
            self::rediriger("question", "afficherListe");
        }
        $now = new DateTime();
        if ($now >= $question->getDateDepartVote() && $now < $question->getDateFinVote()) {

            $propositions = $this->propositionRepo->recupererParColonnes(["idQuestion" => $idQuestion]);
            $nbPropositions = count($propositions);

            if ($question->getTypeVote() === 'AUSTRALIEN') {
                $valeurs = self::normaliserVote($_POST['valeur']);
            } else {
                $valeurs = $_POST['valeur'];
            }

            if (!self::validerVote($valeurs, $nbPropositions, $question->getTypeVote())) {
                MessageFlash::ajouter("danger", "Vote invalide : Valeurs incorrectes ou règles non respectées.");
                self::rediriger("bulletin", "afficherFormulaireCreation", ["idQuestion" => $idQuestion]);
            }

            // Index propositions by ID for quick lookup
            $propositionsById = [];
            foreach ($propositions as $p) {
                $propositionsById[$p->getId()] = $p;
            }

            $loginUtilisateur = ConnexionUtilisateur::getLoginUtilisateurConnecte();
            $utilisateurObj = $this->utilisateurRepo->recupererParClePrimaire($loginUtilisateur);
            /** @var Utilisateur $utilisateurObj */
            $bulletin = new Bulletin(null, $utilisateurObj, $question);
            if ($this->bulletinRepo->ajouter($bulletin)) {
                /**
                 * @var Bulletin $bulletin
                 */
                $bulletin = $this->bulletinRepo->recupererParColonnes(["idQuestion" => $idQuestion, "loginUtilisateur" => $loginUtilisateur])[0];
                
                $votesAInserer = [];
                foreach ($valeurs as $idProposition => $valeur) {
                    if ($valeur !== "" && $valeur !== null) {
                        $propObj = $propositionsById[$idProposition] ?? null;
                        if ($propObj !== null) {
                            /** @var Proposition $propObj */
                            $votesAInserer[] = new Vote(null, $bulletin, $propObj, $valeur);
                        }
                    }
                }
                $this->voteRepo->ajouterPlusieurs($votesAInserer);

                MessageFlash::ajouter("success", "Vote soumis !");
                self::rediriger("question", "afficherDetail", ["idQuestion" => $idQuestion]);
            }
        } else {
            MessageFlash::ajouter("warning", "La période de vote n'est pas en cours !");
            self::rediriger("proposition", "afficherListe", ["idQuestion" => $idQuestion]);
        }
    }

    public function mettreAJour(): void
    {
        $idQuestion = self::obtenirParametrePost("idQuestion");
        $question = $this->questionRepo->recupererParClePrimaire($idQuestion);
        if ($question === null) {
             MessageFlash::ajouter("warning", "La question n'existe pas.");
             self::rediriger("question", "afficherListe");
        }
        /** @var Question $question */
        $now = new DateTime();
        $bulletin = $this->bulletinRepo->recupererParColonnes(["idQuestion" => $idQuestion, "loginUtilisateur" => ConnexionUtilisateur::getLoginUtilisateurConnecte()])[0];

        if ($now >= $question->getDateDepartVote() && $now < $question->getDateFinVote() && $bulletin->getUtilisateur()->getLogin() == ConnexionUtilisateur::getLoginUtilisateurConnecte()) {

            $propositions = $this->propositionRepo->recupererParColonnes(["idQuestion" => $idQuestion]);
            $nbPropositions = count($propositions);

            if ($question->getTypeVote() === 'AUSTRALIEN') {
                $valeurs = self::normaliserVote($_POST['valeur']);
            } else {
                $valeurs = $_POST['valeur'];
            }

            if (!self::validerVote($valeurs, $nbPropositions, $question->getTypeVote())) {
                MessageFlash::ajouter("danger", "Vote invalide : Valeurs incorrectes ou règles non respectées.");
                self::rediriger("bulletin", "afficherFormulaireMiseAJour", ["idQuestion" => $idQuestion]);
            }

            $propositionsById = [];
            foreach ($propositions as $p) {
                $propositionsById[$p->getId()] = $p;
            }

            $votesExistants = $this->voteRepo->recupererParColonnes(['idBulletin' => $bulletin->getId()]);
            $votesParProposition = [];
            foreach ($votesExistants as $vote) {
                $votesParProposition[$vote->getProposition()->getId()] = $vote;
            }

            $votesAInserer = [];

            foreach ($valeurs as $idProposition => $valeur) {
                $voteExiste = isset($votesParProposition[$idProposition]);
                $aUneValeur = ($valeur !== "" && $valeur !== null);

                if ($aUneValeur) {
                    if ($voteExiste) {
                        // Mise à jour
                        $vote = $votesParProposition[$idProposition];
                        if ($vote->getValeurVote() != $valeur) {
                            $vote->setValeurVote($valeur);
                            $this->voteRepo->mettreAJour($vote);
                        }
                    } else {
                        $propObj = $propositionsById[$idProposition] ?? null;
                        if ($propObj !== null) {
                            /** @var Proposition $propObj */
                            $votesAInserer[] = new Vote(null, $bulletin, $propObj, $valeur);
                        }
                    }
                } else {
                    if ($voteExiste) {
                        $this->voteRepo->supprimer($votesParProposition[$idProposition]->getId());
                    }
                }
            }
            $this->voteRepo->ajouterPlusieurs($votesAInserer);

            MessageFlash::ajouter("success", "Vote mis à jour !");
        } else {
            MessageFlash::ajouter("danger", "Modification impossible !");
        }
        self::rediriger("question", "afficherDetail", ["idQuestion" => $idQuestion]);
    }

    /**
     * Normalise les votes pour combler les trous (ex: rangs envoyés 2, 4, 5 -> deviennent 1, 2, 3).
     * Préserve les clés (idProposition).
     */
    private function normaliserVote(array $valeurs): array
    {
        $votesValides = [];

        foreach ($valeurs as $idProp => $rang) {
            if ($rang !== "" && $rang !== null && ctype_digit((string) $rang)) {
                $votesValides[$idProp] = (int) $rang;
            }
        }

        asort($votesValides);

        $valeursNormalisees = $valeurs;
        $compteur = 1;

        foreach ($votesValides as $idProp => $ancienRang) {
            $valeursNormalisees[$idProp] = (string) $compteur; // On écrase avec le rang normalisé
            $compteur++;
        }

        return $valeursNormalisees;
    }

    /**
     * Vérifie les règles de vote en fonction du type de scrutin.
     */
    private function validerVote(array $valeurs, int $nbPropositions, string $typeVote): bool
    {

        $rangsUtilises = [];

        foreach ($valeurs as $rang) {
            // On ignore les valeurs vides (vote blanc/non classé)
            if ($rang === "" || $rang === null) {
                continue;
            }

            // Vérifier que c'est un entier
            if (!ctype_digit((string) $rang)) {
                return false;
            }

            $rangInt = (int) $rang;

            if ($typeVote === 'AUSTRALIEN') {
                // Règles Vote Australien : 
                // 1. Valeur entre 1 et N
                if ($rangInt < 1 || $rangInt > $nbPropositions) {
                    return false;
                }
                // 2. Unicité des rangs
                if (in_array($rangInt, $rangsUtilises, true)) {
                    return false;
                }
            } else if ($typeVote === 'JUGEMENT_MAJORITAIRE') {
                // Règles Jugement Majoritaire :
                // 1. Valeur correspondant à une mention (0 à 6)
                if ($rangInt < 0 || $rangInt > 6) {
                    return false;
                }
                // PAS de règle d'unicité (doublons autorisés)
            }

            $rangsUtilises[] = $rangInt;
        }

        return true;
    }

    public function supprimer(): void
    {
        $idQuestion = self::obtenirParametreGet("idQuestion");
        $bulletin = $this->bulletinRepo->recupererParColonnes(["idQuestion" => $idQuestion, "loginUtilisateur" => ConnexionUtilisateur::getLoginUtilisateurConnecte()])[0];
        $this->bulletinRepo->supprimer($bulletin->getId());

        MessageFlash::ajouter("success", "Vote supprimé");
        self::rediriger("proposition", "afficherListe", ["idQuestion" => $idQuestion]);
    }
}