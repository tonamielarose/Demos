<?php
namespace App\Demos\Modele\Repository;

use App\Demos\Modele\DataObject\AbstractDataObject;
use App\Demos\Modele\DataObject\Dossier;
use App\Demos\Modele\DataObject\Utilisateur;
use App\Demos\Lib\Conteneur;
use PDO;

class DossierRepository extends AbstractRepository{
    public function __construct(PDO $pdo) {
        parent::__construct($pdo);
    }
    protected function getNomTable(): string
    {
        return "dossier";
    }

    protected function getNomClePrimaire(): string
    {
        return 'id';
    }

    protected function getNomsColonnes(): array
    {
        return ['id', 'loginResponsable'];
    }

    /**
     * @param array $objetFormatTableau
     * @return Dossier
     */
    protected function construireDepuisTableauSQL(array $objetFormatTableau): AbstractDataObject
    {
        $utilisateurRepository = Conteneur::getInstance()->recupererService('UtilisateurRepository');
        /** @var Utilisateur $responsable */
        $responsable = $utilisateurRepository->recupererParClePrimaire($objetFormatTableau['loginResponsable']);

        return new Dossier(
            $objetFormatTableau['id'],
            $responsable
        );
    }

    /**
     * @param Dossier $objet
     * @return array
     */
    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        return [
            "id" => $objet->getId(),
            "loginResponsable" => $objet->getResponsable()->getLogin()
        ];
    }
}