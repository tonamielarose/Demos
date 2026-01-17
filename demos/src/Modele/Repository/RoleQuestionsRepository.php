<?php

namespace App\Demos\Modele\Repository;

use App\Demos\Modele\DataObject\AbstractDataObject;
use App\Demos\Modele\DataObject\Question;
use App\Demos\Modele\DataObject\RoleQuestion;
use App\Demos\Modele\DataObject\Utilisateur;
use App\Demos\Lib\Conteneur;
use PDO;

class RoleQuestionsRepository extends AbstractRepository
{
    public function __construct(PDO $pdo) {
        parent::__construct($pdo);
    }
    protected function getNomTable(): string
    {
        return 'roleQuestions';
    }

    protected function getNomClePrimaire(): string
    {
        return '';
    }

    public function supprimerTousPourQuestion(string $idQuestion): void
    {
        $sql = "DELETE FROM roleQuestions WHERE idQuestion = :idQuestion";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute([':idQuestion' => $idQuestion]);
    }

    protected function getNomsColonnes(): array
    {
        return ['loginUtilisateur', 'idQuestion', 'role'];
    }

    protected function construireDepuisTableauSQL(array $objetFormatTableau): RoleQuestion
    {
        $utilisateurRepository = Conteneur::getInstance()->recupererService('UtilisateurRepository');
        $questionRepository = Conteneur::getInstance()->recupererService('QuestionRepository');

        /** @var Utilisateur $utilisateur */
        $utilisateur = $utilisateurRepository->recupererParClePrimaire($objetFormatTableau['loginUtilisateur']);
        /** @var Question $question */
        $question = $questionRepository->recupererParClePrimaire($objetFormatTableau['idQuestion']);

        return new RoleQuestion(
            $utilisateur,
            $question,
            $objetFormatTableau['role']
        );
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var RoleQuestion $objet */
        return [
            'loginUtilisateur' => $objet->getUtilisateur()->getLogin(),
            'idQuestion' => $objet->getQuestion()->getId(),
            'role' => $objet->getRole(),
        ];
    }
}