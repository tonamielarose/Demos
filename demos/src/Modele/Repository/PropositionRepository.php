<?php

namespace App\Demos\Modele\Repository;

use App\Demos\Modele\DataObject\AbstractDataObject;
use App\Demos\Modele\DataObject\Dossier;
use App\Demos\Modele\DataObject\Proposition;
use App\Demos\Modele\DataObject\Question;
use App\Demos\Modele\DataObject\Utilisateur;
use DateTime;
use Exception;
use App\Demos\Lib\Conteneur;
use PDO;

class PropositionRepository extends AbstractRepository
{
    public function __construct(PDO $pdo) {
        parent::__construct($pdo);
    }
    public function recupererParEcrite(?string $login): array
    {
        $tableau = [];
        if ($login === null) return $tableau;

        $propositions = $this->recupererParColonnes(['loginAuteur' => $login]);

        foreach ($propositions as $proposition) {
            $tableau[] = $proposition->getId();
        }

        return $tableau;
    }

    public function aDejaSoumis(?string $login, string $idQuestion): bool
    {
        if ($login === null) return false;

        $propositions = $this->recupererParColonnes([
            'loginAuteur' => $login,
            'idQuestion' => $idQuestion
        ]);

        return !empty($propositions);
    }

    public function estAuteur(?string $login, string $idProposition): bool
    {
        if ($login === null) return false;
        $propositions = $this->recupererParColonnes([
            'loginAuteur' => $login,
            'id' => $idProposition,
        ]);
        foreach ($propositions as $proposition) {
            if ($proposition->getId() == $idProposition) {
                return true;
            }
        }
        return false;
    }

    /**
     * @param Proposition $proposition
     * @return Proposition|null
     *
     * Retourne la version en place d'une proposition
     */
    public function recupererPropositionEnPlace(Proposition $proposition) : ?Proposition{
        return $this->recupererParColonnes(['loginAuteur' => $proposition->getAuteur()->getLogin(), 'idQuestion' => $proposition->getQuestion()->getId(), 'enPlace' => 1])[0] ?? null;
    }

    /**
     * @param Question $question
     * @return Proposition[]
     *
     * Retourne les propositions en place d'une question.
     */
    public function recupererPropositionsEnPlace(Question $question) : array{
        return $this->recupererParColonnes(['idQuestion' => $question->getId(), 'enPlace' => 1]);
    }

    protected function getNomTable(): string
    {
        return 'propositions';
    }

    protected function getNomClePrimaire(): string
    {
        return 'id';
    }

    protected function getNomsColonnes(): array
    {
        return ['id', 'loginAuteur', 'idQuestion', 'titre', 'position', 'dateCreation', 'enPlace', 'idDossier'];
    }

    /**
     * @throws Exception
     */
    protected function construireDepuisTableauSQL(array $objetFormatTableau): Proposition
    {
        $utilisateurRepository = Conteneur::getInstance()->recupererService('UtilisateurRepository');
        $questionRepository = Conteneur::getInstance()->recupererService('QuestionRepository');
        $dossierRepository = Conteneur::getInstance()->recupererService('DossierRepository');

        /** @var Utilisateur $auteur */
        $auteur = $utilisateurRepository->recupererParClePrimaire($objetFormatTableau['loginAuteur']);
        /** @var Question $question */
        $question = $questionRepository->recupererParClePrimaire($objetFormatTableau['idQuestion']);
        $dossier = null;
        if ($objetFormatTableau['idDossier'] !== null) {
            /** @var Dossier $dossier */
            $dossier = $dossierRepository->recupererParClePrimaire($objetFormatTableau['idDossier']);
        }

        return new Proposition(
            $objetFormatTableau['id'],
            $auteur,
            $question,
            $objetFormatTableau['titre'],
            $objetFormatTableau['position'],
            new DateTime($objetFormatTableau['dateCreation']),
            $objetFormatTableau['enPlace'],
            $dossier
        );
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var Proposition $objet */
        return array(
            'id' => $objet->getId(),
            'loginAuteur' => $objet->getAuteur()->getLogin(),
            'idQuestion' => $objet->getQuestion()->getId(),
            'titre' => self::validerTexte($objet->getTitre(), 128),
            'position' => $objet->getPosition(),
            'dateCreation' => $objet->getDateCreation()->format('Y-m-d'),
            'enPlace' => $objet->getEnPlace(),
            'idDossier' => $objet->getDossier()?->getId()
        );
    }
}