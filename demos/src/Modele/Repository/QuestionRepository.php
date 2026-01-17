<?php

namespace App\Demos\Modele\Repository;

use App\Demos\Modele\DataObject\AbstractDataObject;
use App\Demos\Modele\DataObject\Question;
use App\Demos\Modele\DataObject\Utilisateur;
use DateMalformedStringException;
use DateTime;
use App\Demos\Lib\Conteneur;
use PDO;

class QuestionRepository extends AbstractRepository
{
    public function __construct(PDO $pdo) {
        parent::__construct($pdo);
    }
    public function recupererParEcrite(?string $login): array
    {
        $tableau = [];
        if ($login === null)
            return $tableau;
        $propositions = $this->recupererParColonnes(['loginOrganisateur' => $login]);

        foreach ($propositions as $proposition) {
            $tableau[] = $proposition->getId();
        }

        return $tableau;
    }

    public function estOrga(?string $login, string $idQuestion): bool
    {
        if ($login === null)
            return false;
        $propositions = $this->recupererParColonnes([
            'loginOrganisateur' => $login,
            'id' => $idQuestion,
        ]);
        foreach ($propositions as $proposition) {
            if ($proposition->getId() == $idQuestion) {
                return true;
            }
        }
        return false;
    }

    public function estAuteur(?string $login, string $idQuestion): bool
    {
        if ($login === null)
            return false;

        $sql = "SELECT * FROM roleQuestions 
            WHERE loginUtilisateur = :login 
              AND idQuestion = :idQuestion 
              AND role = 'auteur'";

        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':login' => $login, ':idQuestion' => $idQuestion]);
        $result = $pdoStatement->fetchAll();

        return !empty($result);
    }

    public function estVotant(?string $login, string $idQuestion): bool
    {
        if ($login === null)
            return false;

        $sql = "SELECT * FROM roleQuestions 
            WHERE loginUtilisateur = :login 
              AND idQuestion = :idQuestion 
              AND role = 'votant'";

        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':login' => $login, ':idQuestion' => $idQuestion]);
        $result = $pdoStatement->fetchAll();

        return !empty($result);
    }

    protected function getNomTable(): string
    {
        return 'questions';
    }

    protected function getNomClePrimaire(): string
    {
        return 'id';
    }

    protected function getNomsColonnes(): array
    {
        return ['id', 'loginOrganisateur', 'titre', 'texte', 'typeVote', 'resultatLibre', 'dateDepartEcriture', 'dateDepartVote', 'dateFinVote'];
    }

    /**
     * @throws DateMalformedStringException
     */
    protected function construireDepuisTableauSQL(array $objetFormatTableau): Question
    {
        $utilisateurRepository = Conteneur::getInstance()->recupererService('UtilisateurRepository');
        /** @var Utilisateur $organisateur */
        $organisateur = $utilisateurRepository->recupererParClePrimaire($objetFormatTableau['loginOrganisateur']);

        $dateDebutEcriture = isset($objetFormatTableau['dateDepartEcriture']) ? new DateTime($objetFormatTableau['dateDepartEcriture']) : null;

        $dateDebutVote = isset($objetFormatTableau['dateDepartVote']) ? new DateTime($objetFormatTableau['dateDepartVote']) : null;

        $dateFinVote = isset($objetFormatTableau['dateFinVote']) ? new DateTime($objetFormatTableau['dateFinVote']) : null;

        return new Question(
            $objetFormatTableau['id'],
            $organisateur,
            $objetFormatTableau['titre'],
            $objetFormatTableau['texte'],
            $objetFormatTableau['typeVote'],
            $objetFormatTableau['resultatLibre'],
            $dateDebutEcriture,
            $dateDebutVote,
            $dateFinVote,
        );
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var Question $objet */
        return [
            'id' => $objet->getId(),
            'loginOrganisateur' => $objet->getOrganisateur()->getLogin(),
            'titre' => self::validerTexte($objet->getTitre(), 128),
            'texte' => self::validerTexte($objet->getTexte(), 10000),
            'typeVote' => $objet->getTypeVote(),
            'resultatLibre' => $objet->getResultatLibre() ? 1 : 0,
            'dateDepartEcriture' => $objet->getDateDepartEcriture()->format('Y-m-d H:i:s'),
            'dateDepartVote' => $objet->getDateDepartVote()->format('Y-m-d H:i:s'),
            'dateFinVote' => $objet->getDateFinVote()->format('Y-m-d H:i:s'),
        ];
    }
}