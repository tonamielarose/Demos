<?php
namespace App\Demos\Modele\Repository;
use App\Demos\Modele\DataObject\AbstractDataObject;
use App\Demos\Modele\DataObject\TypeVote;
use PDO;

class TypeVoteRepository extends AbstractRepository{
    public function __construct(PDO $pdo) {
        parent::__construct($pdo);
    }
    protected function getNomTable(): string
    {
        return 'typeVote';
    }

    protected function getNomClePrimaire(): string
    {
        return 'codeType';
    }

    protected function getNomsColonnes(): array
    {
        return ['codeType', 'nomType'];
    }

    protected function construireDepuisTableauSQL(array $objetFormatTableau): TypeVote
    {
        return new TypeVote(
            $objetFormatTableau['codeType'],
            $objetFormatTableau['nomType']
        );
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /**
         * @var TypeVote $objet
         */
        return [
            'codeType' => $objet->getCodeType(),
            'nomType' => $objet->getNomType()
        ];
    }
}