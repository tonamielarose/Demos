<?php
namespace App\Demos\Modele\Repository;
use App\Demos\Modele\DataObject\AbstractDataObject;
use App\Demos\Modele\DataObject\Bulletin;
use App\Demos\Modele\DataObject\Proposition;
use App\Demos\Modele\DataObject\Vote;
use App\Demos\Lib\Conteneur;
use PDO;

class VoteRepository extends AbstractRepository{
    public function __construct(PDO $pdo) {
        parent::__construct($pdo);
    }
    protected function getNomTable(): string
    {
        return 'votes';
    }

    protected function getNomClePrimaire(): string
    {
        return 'id';
    }

    protected function getNomsColonnes(): array
    {
        return ['id', 'idBulletin', 'idProposition', 'valeurVote'];
    }

    protected function construireDepuisTableauSQL(array $objetFormatTableau): Vote
    {
        $bulletinRepository = Conteneur::getInstance()->recupererService('BulletinRepository');
        $propositionRepository = Conteneur::getInstance()->recupererService('PropositionRepository');

        /** @var Bulletin $bulletin */
        $bulletin = $bulletinRepository->recupererParClePrimaire($objetFormatTableau['idBulletin']);
        /** @var Proposition $proposition */
        $proposition = $propositionRepository->recupererParClePrimaire($objetFormatTableau['idProposition']);

        return new Vote(
            $objetFormatTableau['id'],
            $bulletin,
            $proposition,
            $objetFormatTableau['valeurVote']
        );
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /**
         * @var Vote $objet
         */
        return [
            'id' => $objet->getId(),
            'idBulletin' => $objet->getBulletin()->getId(),
            'idProposition' => $objet->getProposition()->getId(),
            'valeurVote' => $objet->getValeurVote()
        ];
    }
}