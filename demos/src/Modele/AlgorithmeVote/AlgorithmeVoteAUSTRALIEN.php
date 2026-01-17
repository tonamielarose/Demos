<?php
namespace App\Demos\Modele\AlgorithmeVote;

use App\Demos\Modele\DataObject\Proposition;
use App\Demos\Modele\DataObject\Question;
use App\Demos\Modele\Repository\PropositionRepository;
use App\Demos\Modele\Repository\UtilisateurRepository;
// Ajout des repositories nécessaires pour charger les bulletins
use App\Demos\Modele\Repository\BulletinRepository;
use App\Demos\Modele\Repository\VoteRepository;
// Importation de la classe parente
use App\Demos\Modele\DataObject\Utilisateur;

class AlgorithmeVoteAUSTRALIEN extends AbstractAlgorithmeVote
{
    private BulletinRepository $bulletinRepo;
    private VoteRepository $voteRepo;
    private PropositionRepository $propositionRepo;
    private UtilisateurRepository $utilisateurRepo;
    /**
     * @var string[] $propositionTour
     * @var string[] $bulletinsTour
     */
    private array $propositionsTour;
    private array $bulletinsTour;

    /**
     * @param Question $question
     * prend comme paramètre la question pour laquelle il faut calculer le résultat des votes.
     * crée l'objet de type AlgorithmeVoteAustralien,
     * actionne l'instantiation de l'attribut hérité listeProposition contenant les propositions liées à la question par l'appel de la methode mère
     * instancie l'attribut listeBulletin, une matrice, où chaque ligne représente un bulletin de vote et les valeurs des lignes sont l'id des propositions du bulletin dans leur ordre de vote.
     */
    public function __construct(
        Question $question,
        BulletinRepository $bulletinRepo,
        VoteRepository $voteRepo,
        PropositionRepository $propositionRepo,
        UtilisateurRepository $utilisateurRepo,
    )
    {
        parent::__construct($question, $propositionRepo);
        $this->bulletinRepo = $bulletinRepo;
        $this->voteRepo = $voteRepo;
        $this->propositionRepo = $propositionRepo;
        $this->utilisateurRepo = $utilisateurRepo;

        $bulletinsPourQuestion = $this->bulletinRepo->recupererParColonnes(['idQuestion' => $question->getId()]);

        // $this->listeBulletin est hérité (protected) et initialisé en tant que []
        foreach ($bulletinsPourQuestion as $bulletin) {
            $votes = $this->voteRepo->recupererParColonnes(['idBulletin' => $bulletin->getId()]);

            usort($votes, fn($a, $b) => $a->getValeurVote() <=> $b->getValeurVote());

            $this->listeBulletin[] = array_map(fn($v) => (string) $v->getIdProposition(), $votes);


        }
        // supprime les bulletins vides pour ne pas fausser certains calculs.
        $this->listeBulletin = array_filter($this->listeBulletin);
    }

    /**
     * @return Proposition[]
     * /!\ Algorithme fait pour ne tourner qu'une seule fois pour un vote. /!\
     *
     * La methode gérant le calcul du résultat des votes.
     * Retourne une liste de proposition, dans leur ordre de classement.
     *
     * Execute une boucle tant que listeProposition n'est pas vide où on calcule le gagnant parmi les propositions de la liste.
     * Le gagnant d'un tour est ensuite ajouté au tableau résultat et supprimé de listeProposition et des bulletins pour ne plus être pris en compte lors des prochains tours.
     */
    public function calculerResultat(): array
    {
        $resultat = [];
        $position = 0;
        while (!empty($this->listeProposition)) {
            $position++;


            $gagnantTour = $this->calculerTour();
            $gagnantTour->setPosition($position);
            $this->propositionRepo->mettreAJour($gagnantTour);
            $resultat[] = $gagnantTour;

            $this->supprimerProposition($this->listeProposition, $this->listeBulletin, $gagnantTour->getId());
        }
        return $resultat;
    }

    /**
     * @return Proposition|null
     *
     * Instancie propositionsTour et bulletinsTour avec les valeurs des attributs mères pour ne pas les modifier lors des calculs.
     *
     * Tant qu'il y a plus d'une proposition dans la liste des propositions du tour,
     * on instancie l'attribut mère resultat comme un dictionnaire où chaque clé est l'id d'une proposition et la valeur correspondant le nombre de voix associés.
     * On compte le nombre de voix qu'ont chacune des propositions en regardant seulement le premier de chaque bulletin
     * Une fois fait, on trie dans l'ordre décroissant resultat.
     * S'il y a une majorité absolue, la proposition y correspondant est renvoyée
     * Sinon, on lance la méthode reservée à la gestion des eliminations et on reboucle.
     */
    private function calculerTour(): ?Proposition
    {
        $this->propositionsTour = $this->listeProposition;
        $this->bulletinsTour = $this->listeBulletin;

        if (empty($this->propositionsTour)) {
            return null;
        }

        while (count($this->propositionsTour) > 1) {
            $this->resultat = array_fill_keys($this->propositionsTour, 0);

            foreach ($this->bulletinsTour as $bulletin) {
                // Gérer les bulletins "épuisés"
                if (empty($bulletin)) {
                    continue;
                }

                $premier = $bulletin[0];

                if (isset($this->resultat[$premier])) {
                    $this->resultat[$premier]++;
                }
            }

            arsort($this->resultat);

            $premierListe = array_key_first($this->resultat);
            if ($this->resultat[$premierListe] > count($this->bulletinsTour) / 2) {
                $proposition = $this->propositionRepo->recupererParClePrimaire($premierListe);
                /** @var Proposition $proposition */
                return $proposition;
            } else {
                $this->elimination();
            }
        }

        if (empty($this->propositionsTour)) {
            return null;
        }

        $proposition = $this->propositionRepo->recupererParClePrimaire($this->propositionsTour[0]);
        /** @var Proposition $proposition */
        return $proposition;
    }

    /**
     * @return void
     * Methode reservé à la gestion de l'élimination.
     * Elle vérifie par aEgalite s'il y a une legality à gérer. Si oui, la methode aEgalite s'en occupera et elimination s'arrête.
     * Sinon, on supprime directement la dernière proposition de resultat (la proposition avec le moins de voix).
     */
    private function elimination(): void
    {
        if ($this->aEgalite()) {
            return;
        } else {
            $this->supprimerProposition($this->propositionsTour, $this->bulletinsTour, array_key_last($this->resultat));
        }
    }

    /**
     * @return bool
     * @var string[] $listeEgalite
     * @var string $cleDernier
     * @var int $dernierValeur
     *
     * Retourne s'il y a une egalite ou pas dans les resultats
     *
     * Verifie chaque proposition de resultat pour verifier s'il y a une égalité dans la dernière position.
     * S'il y a égalité, ont rempli une liste ligeEgalite qui contient l'id des propositions à égalité, actionne la methode gererEgalite avec cette liste comme argument et retourne vrai.
     * Sinon, la methode retourne faux.
     */
    private function aEgalite(): bool
    {
        $cleDernier = array_key_last($this->resultat);
        $dernierValeur = $this->resultat[$cleDernier];

        $listeEgalite = array_keys($this->resultat, $dernierValeur);

        if (count($listeEgalite) > 1) {
            $this->gererEgalite($listeEgalite);
            return true;
        }
        return false;
    }

    /**
     * @return void
     *
     * La methode gerant l'egalite.
     *
     * Pour chaque proposition à égalité, on récupère la date de naissance de son auteur, la proposition avec l'auteur le plus jeune est éliminé des listes de tour par un appel de supprimerProposition.
     */
    private function gererEgalite(array $listeEgalite): void
    {
        $propositionAEliminer = null;
        $dateNaissancePlusRecente = null;

        foreach ($listeEgalite as $idProposition) {
            $proposition = $this->propositionRepo->recupererParClePrimaire($idProposition);
            if (!$proposition)
                continue;

            /** @var Proposition $proposition */
            $loginAuteur = $proposition->getAuteur()->getLogin();
            $auteur = $this->utilisateurRepo->recupererParClePrimaire($loginAuteur);
            if (!$auteur)
                continue;

            /** @var Utilisateur $auteur */
            $dateNaissanceAuteur = $auteur->getDateNaissance();

            if ($dateNaissancePlusRecente === null || $dateNaissanceAuteur > $dateNaissancePlusRecente) {
                $dateNaissancePlusRecente = $dateNaissanceAuteur;
                $propositionAEliminer = $idProposition;
            }
        }

        if ($propositionAEliminer === null && !empty($listeEgalite)) {
            $propositionAEliminer = $listeEgalite[0];
        }

        if ($propositionAEliminer !== null) {
            $this->supprimerProposition($this->propositionsTour, $this->bulletinsTour, $propositionAEliminer);
        }
    }

    /**
     * @param array $listeProposition
     * @param array $listeBulletin
     * @param string $idProposition
     * @return void
     *
     * La methode supprime directement des listes renseignés comme argument toute mention de la proposition renseignée.
     * Supprime tout bulletins vide pour ne pas fausser certains calculs.
     *
     * /!\ ATTENTION : La méthode supprime DIRECTEMENT, elle ne crée pas une copie locale des listes mais manipule DIRECTEMENT les listes. /!\
     */
    private function supprimerProposition(array &$listeProposition, array &$listeBulletin, string $idProposition): void
    {
        $posProposition = array_search($idProposition, $listeProposition, true);
        if ($posProposition !== false) {
            unset($listeProposition[$posProposition]);
            $listeProposition = array_values($listeProposition);
        }

        foreach ($listeBulletin as $key => $bulletin) {
            $pos = array_search($idProposition, $bulletin, true);
            if ($pos !== false) {
                unset($listeBulletin[$key][$pos]);
                $listeBulletin[$key] = array_values($listeBulletin[$key]);
            }
        }
        $listeBulletin = array_filter($listeBulletin);

    }

}