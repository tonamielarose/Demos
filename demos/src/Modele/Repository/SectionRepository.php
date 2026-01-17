<?php

namespace App\Demos\Modele\Repository;

use App\Demos\Modele\DataObject\AbstractDataObject;
use App\Demos\Modele\DataObject\Proposition;
use App\Demos\Modele\DataObject\Section;
use App\Demos\Modele\DataObject\StructureProposition;
use PDO;
use App\Demos\Lib\Conteneur;

class SectionRepository extends AbstractRepository
{
    public function __construct(PDO $pdo) {
        parent::__construct($pdo);
    }
    protected function getNomTable(): string
    {
        return 'sections';
    }

    protected function getNomClePrimaire(): string
    {
        return 'id';
    }

    protected function getNomsColonnes(): array
    {
        return ['id', 'idStructure', 'texteContenu'];
    }

    protected function construireDepuisTableauSQL(array $objetFormatTableau): Section
    {
        $structurePropositionRepository = Conteneur::getInstance()->recupererService('StructurePropositionRepository');
        /** @var StructureProposition $structure */
        $structure = $structurePropositionRepository->recupererParClePrimaire($objetFormatTableau['idStructure']);

        return new Section(
            $objetFormatTableau['id'],
            $structure,
            $objetFormatTableau['texteContenu']
        );
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /**
         * @var Section $objet
         */
        return [
            'id' => $objet->getId(),
            'idStructure' => $objet->getStructure()->getId(),
            'texteContenu' => $objet->getTexteContenu()
        ];
    }

    public function recupererParProposition(Proposition $proposition) : array
    {
        $resultat = [];
        $sqlStatement = $this->pdo->prepare("SELECT s.id, idStructure, texteContenu 
                                             FROM sections s 
                                             JOIN associerSectionProposition a ON s.id = a.idSection 
                                             JOIN structurePropositions struct ON struct.id = s.idStructure
                                             WHERE idProposition = :idProposition
                                             ORDER BY struct.ordre");
        $sqlStatement->bindValue(':idProposition', $proposition->getId());
        $sqlStatement->execute();
        foreach ($sqlStatement->fetchAll(PDO::FETCH_ASSOC) as $section) {
            $resultat[] = $this->construireDepuisTableauSQL($section);
        }
        return $resultat;
    }

    public function recupererSectionOrphelines() : array
    {
        $resultat = [];
        $sqlStatement = $this->pdo->prepare("SELECT s.id, idStructure, texteContenu
                                             FROM sections s
                                             WHERE NOT EXISTS (SELECT idSection FROM associerSectionProposition WHERE idSection = s.id)
                                             ");
        $sqlStatement->execute();
        foreach ($sqlStatement->fetchAll(PDO::FETCH_ASSOC) as $section) {
            $resultat[] = $this->construireDepuisTableauSQL($section);
        }
        return $resultat;
    }
}
