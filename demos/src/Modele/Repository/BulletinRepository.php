<?php
namespace App\Demos\Modele\Repository;

use App\Demos\Lib\Conteneur;
use App\Demos\Modele\DataObject\AbstractDataObject;
use App\Demos\Modele\DataObject\Bulletin;
use App\Demos\Modele\DataObject\Question;
use App\Demos\Modele\DataObject\Utilisateur;
use PDO;

class BulletinRepository extends AbstractRepository{
    public function __construct(PDO $pdo) {
        parent::__construct($pdo);
    }
    protected function getNomTable(): string
    {
        return 'bulletins';
    }

    protected function getNomClePrimaire(): string
    {
        return 'id';
    }

    protected function getNomsColonnes(): array
    {
        return ['id', 'loginUtilisateur', 'idQuestion'];
    }

    protected function construireDepuisTableauSQL(array $objetFormatTableau): Bulletin
    {
        $utilisateurRepository = Conteneur::getInstance()->recupererService('UtilisateurRepository');
        $questionRepository = Conteneur::getInstance()->recupererService('QuestionRepository');

        /** @var Utilisateur $utilisateur */
        $utilisateur = $utilisateurRepository->recupererParClePrimaire($objetFormatTableau['loginUtilisateur']);
        /** @var Question $question */
        $question = $questionRepository->recupererParClePrimaire($objetFormatTableau['idQuestion']);

        return new Bulletin(
            $objetFormatTableau['id'],
            $utilisateur,
            $question
        );
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /**
         * @var Bulletin $objet
         */
        return [
            'id' => $objet->getId(),
            'loginUtilisateur' => $objet->getUtilisateur()->getLogin(),
            'idQuestion' => $objet->getQuestion()->getId(),
        ];
    }
}