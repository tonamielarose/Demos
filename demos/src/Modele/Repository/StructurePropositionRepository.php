<?php
namespace App\Demos\Modele\Repository;

use App\Demos\Modele\DataObject\AbstractDataObject;
use App\Demos\Modele\DataObject\Question;
use App\Demos\Modele\DataObject\StructureProposition;
use App\Demos\Lib\Conteneur;
use PDO;

class StructurePropositionRepository extends AbstractRepository{
    public function __construct(PDO $pdo) {
        parent::__construct($pdo);
    }
    protected function getNomTable(): string
    {
        return "structurePropositions";
    }

    protected function getNomClePrimaire(): string
    {
        return "id";
    }

    protected function getNomsColonnes(): array
    {
        return ["id", "idQuestion", "titreSection", "ordre"];
    }

    protected function construireDepuisTableauSQL(array $objetFormatTableau): StructureProposition
    {
        $questionRepository = Conteneur::getInstance()->recupererService('QuestionRepository');
        /** @var Question $question */
        $question = $questionRepository->recupererParClePrimaire($objetFormatTableau["idQuestion"]);

        return new StructureProposition(
            $objetFormatTableau["id"],
            $question,
            $objetFormatTableau["titreSection"],
            $objetFormatTableau["ordre"],
        );
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /**
         * @var StructureProposition $objet
         */
        return [
            "id" => $objet->getId(),
            "idQuestion" => $objet->getQuestion()->getId(),
            "titreSection" => $objet->getTitreSection(),
            "ordre" => $objet->getOrdre(),
        ];
    }

    public function supprimerToutPourQuestion($idQuestion) : void
    {
        $sqlStatement = $this->pdo->prepare("DELETE FROM {$this->getNomTable()} WHERE idQuestion = :idQuestion");
        $sqlStatement->bindValue(":idQuestion", $idQuestion);
        $sqlStatement->execute();
    }
}