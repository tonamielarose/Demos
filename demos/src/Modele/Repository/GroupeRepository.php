<?php

namespace App\Demos\Modele\Repository;

use App\Demos\Modele\DataObject\AbstractDataObject;
use App\Demos\Modele\DataObject\Groupe;
use App\Demos\Modele\DataObject\Utilisateur;
use App\Demos\Lib\Conteneur;
use PDO;

class GroupeRepository extends AbstractRepository
{
    public function __construct(PDO $pdo) {
        parent::__construct($pdo);
    }
    protected function getNomTable(): string
    {
        return 'groupes';
    }

    protected function getNomClePrimaire(): string
    {
        return 'idGroupe';
    }

    protected function getNomsColonnes(): array
    {
        return ['idGroupe', 'nomGroupe', 'description', 'loginChef', 'estOuvert'];
    }

    protected function construireDepuisTableauSQL(array $objetFormatTableau): Groupe
    {
        $utilisateurRepository = Conteneur::getInstance()->recupererService('UtilisateurRepository');
        /** @var Utilisateur $chef */
        $chef = $utilisateurRepository->recupererParClePrimaire($objetFormatTableau['loginChef']);
        return new Groupe(
            $objetFormatTableau['idGroupe'] ?? null,
            $objetFormatTableau['nomGroupe'],
            $objetFormatTableau['description'] ?? null,
            $chef,
            $objetFormatTableau['estOuvert']
        );
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var Groupe $objet */
        return [
            'idGroupe' => $objet->getIdGroupe(),
            'nomGroupe' => $objet->getNomGroupe(),
            'description' => $objet->getDescription(),
            'loginChef' => $objet->getChef()->getLogin(),
            'estOuvert' => $objet->estOuvert() ? 1 : 0,
        ];
    }
}
