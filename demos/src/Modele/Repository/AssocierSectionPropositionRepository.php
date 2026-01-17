<?php
namespace App\Demos\Modele\Repository;
use App\Demos\Modele\DataObject\AbstractDataObject;
use App\Demos\Modele\DataObject\AssocierSectionProposition;
use App\Demos\Modele\DataObject\Proposition;
use App\Demos\Modele\DataObject\Section;
use App\Demos\Lib\Conteneur;
use PDO;

class AssocierSectionPropositionRepository extends AbstractRepository{
    public function __construct(PDO $pdo) {
        parent::__construct($pdo);
    }
    protected function getNomTable(): string
    {
        return "associerSectionProposition";
    }

    protected function getNomClePrimaire(): string
    {
        return "idSection";
    }

    protected function getNomsColonnes(): array
    {
        return ["idSection", "idProposition"];
    }

    /**
     * @param array $objetFormatTableau
     * @return AssocierSectionProposition
     */
    protected function construireDepuisTableauSQL(array $objetFormatTableau): AbstractDataObject
    {
        $sectionRepository = Conteneur::getInstance()->recupererService('SectionRepository');
        $propositionRepository = Conteneur::getInstance()->recupererService('PropositionRepository');

        /** @var Section $section */
        $section = $sectionRepository->recupererParClePrimaire($objetFormatTableau["idSection"]);
        /** @var Proposition $proposition */
        $proposition = $propositionRepository->recupererParClePrimaire($objetFormatTableau["idProposition"]);

        return new AssocierSectionProposition(
            $section,
            $proposition
        );
    }


    /**
     * @param AssocierSectionProposition $objet
     * @return array
     */
    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        return [
            "idSection" => $objet->getSection()->getId(),
            "idProposition" => $objet->getProposition()->getId()
        ];
    }


}