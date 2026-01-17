<?php

namespace App\Demos\Modele\AlgorithmeVote;

use App\Demos\Modele\DataObject\Proposition;
use App\Demos\Modele\DataObject\Question;
use App\Demos\Modele\DataObject\Utilisateur;
use App\Demos\Modele\Repository\BulletinRepository;
use App\Demos\Modele\Repository\PropositionRepository;
use App\Demos\Modele\Repository\VoteRepository;
use App\Demos\Modele\Repository\UtilisateurRepository;

class AlgorithmeVoteJUGEMENT_MAJORITAIRE extends AbstractAlgorithmeVote
{
    private BulletinRepository $bulletinRepo;
    private VoteRepository $voteRepo;
    private PropositionRepository $propositionRepo;
    private UtilisateurRepository $utilisateurRepo;

    /**
     * @var array $memoire
     * Attribut permettant de garder en mémoire les détails de chaque proposition calculer avec preparerScore().
     */
    private array $memoire;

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

        $this->resultat = array_fill_keys($this->listeProposition, []);
        $this->memoire = [];

        $bulletinsPourQuestion = $this->bulletinRepo->recupererParColonnes(['idQuestion' => $question->getId()]);

        foreach ($bulletinsPourQuestion as $bulletin) {
            $votes = $this->voteRepo->recupererParColonnes(['idBulletin' => $bulletin->getId()]);

            foreach ($votes as $vote) {
                $idProp = $vote->getProposition()->getId();
                $mention = $vote->getValeurVote();

                if (isset($this->resultat[$idProp])) {
                    $this->resultat[$idProp][] = $mention;
                }
            }
        }
    }

    /**
     * @return array
     * Methode permettant de calculer les résultats du vote, retournant un classement des propositions dans l'ordre décroissant.
     * Prepare le score de chaque proposition (mediane, nombre de vote au dessus et en dessous et date de naissance de l'auteur)
     * trie la liste d'id @var string[] $idCandidats des propositions avec la méthode comparerProposition
     * crée le @var Proposition[] $classement à partir du tableau d'id et met à jour les propositions dans la db.
     */
    public function calculerResultat(): array
    {
        if (empty($this->listeProposition)) {
            return [];
        }

        $this->preparerScore();

        $idCandidats = array_keys($this->resultat);
        usort($idCandidats, [$this, 'comparerProposition']);

        $classement = [];
        $position = 0;
        foreach ($idCandidats as $idCandidat) {
            $position++;
            $proposition = $this->propositionRepo->recupererParClePrimaire($idCandidat);
            /** @var Proposition $proposition */
            $proposition->setPosition($position);
            $this->propositionRepo->mettreAJour($proposition);
            $classement[] = $proposition;
        }

        return $classement;
    }

    /**
     * @param string $idA
     * @param string $idB
     * @return int
     *
     * Algorithme pensé pour être utilisé par une methode de comparaison.
     *
     * Permet de comparer deux propositions. (A et B)
     *
     * Si A a une mediane différente de B, on retourne -1 si A a une mediane > à celle de B, sinon 1.
     *
     * S'ils ont la même mediane, on utilise la methode gererEgaliteMediane pour gérer cette égalité puis, si son résultat est différent de 0 (égalité parfaite) on la retourne
     *
     * Sinon, dans le cas où égalité parfaite, on compare à partir de l'age.
     */
    private function comparerProposition(string $idA, string $idB): int
    {
        $statsA = $this->memoire[$idA];
        $statsB = $this->memoire[$idB];

        if ($statsA['mediane'] !== $statsB['mediane']) {
            return ($statsA['mediane'] > $statsB['mediane'] ? -1 : 1);
        }

        return $this->gererEgaliteMediane($statsA, $statsB);
    }

    /**
     * @param array $statsA
     * @param array $statsB
     * @return int
     *
     * Méthode récursive de retrait du vote médian.
     * Pour départager des candidats ayant obtenu la même mention majoritaire, on enlève le vote de l'électeur ayant permis de déterminer cette mention majoritaire
     * (qui correspond à l'électeur « médian » lorsque le nombre d'électeurs est impair),
     * et on détermine la nouvelle mention majoritaire de ces candidats (le nombre d'électeurs a donc diminué de un)
     */
    private function gererEgaliteMediane(array $statsA, array $statsB): int
    {
        if ($statsA['mediane'] !== $statsB['mediane']) {
            return ($statsA['mediane'] > $statsB['mediane'] ? -1 : 1);
        }

        $stats = [$statsA, $statsB];

        foreach ($stats as &$stat) {
            $posMediane = floor(count($stat['mentions'])/2);
            array_splice($stat['mentions'], $posMediane, 1);
            if(sizeof($stat['mentions']) === 0) {
                return $this->gererEgaliteParAge($statsA, $statsB);
            }
            $stat['mediane'] = $stat['mentions'][floor(count($stat['mentions']) / 2)];
        }

        return $this->gererEgaliteMediane($stats[0], $stats[1]);
    }

    /**
     * @param array $statsA
     * @param array $statsB
     * @return int
     *
     * Methode de comparaison permettant de comparer deux propositions sur l'age de leur auteur.
     *
     * On compare ici la proposition A et la proposition B.
     *
     * Si A plus vieille, on retourne -1, sinon 1
     */
    private function gererEgaliteParAge(array $statsA, array $statsB): int
    {
        $dateA = $statsA['date_naissance'];
        $dateB = $statsB['date_naissance'];

        if ($dateA == $dateB) return 0;

        // Date plus petite = Plus vieux = Gagne (-1)
        return ($dateA < $dateB) ? -1 : 1;
    }

    /**
     * @return void
     * Methode permettant de preparer les scores en avance pour ne pas les calculer à chaque tour de boucle.
     *
     * Pour chaque proposition, elle va :
     *      - Trier les mentions pour chaque proposition
     *      - Calculer la mediane des votes
     *      - Recuperer la date de naissance de l'auteur.
     */
    private function preparerScore(): void
    {
        foreach ($this->resultat as $id => $mentions) {
            if (empty($mentions)) {
                $mediane = -1;
            } else {
                sort($mentions);
                $indexMilieu = floor(count($mentions) / 2);
                $mediane = $mentions[$indexMilieu];
            }



            $dateNaissance = null;
            $prop = $this->propositionRepo->recupererParClePrimaire($id);
            if ($prop) {
                /**
                 * @var Utilisateur $auteur
                 * @var Proposition $prop
                 */
                $auteur = $this->utilisateurRepo->recupererParClePrimaire($prop->getAuteur()->getLogin());
                $dateNaissance = $auteur?->getDateNaissance();
            }

            $this->memoire[$id] = [
                'mediane' => $mediane,
                'mentions' => $mentions,
                'date_naissance' => $dateNaissance
            ];
        }
    }
}