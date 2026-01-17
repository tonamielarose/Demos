<?php

namespace App\Demos\Modele\Repository;

use App\Demos\Modele\DataObject\AbstractDataObject;
use App\Demos\Modele\DataObject\Utilisateur;
use DateMalformedStringException;
use DateTime;
use PDO;

class UtilisateurRepository extends AbstractRepository
{
    public function __construct(PDO $pdo) {
        parent::__construct($pdo);
    }
    protected function getNomTable(): string
    {
        return 'utilisateurs';
    }

    protected function getNomClePrimaire(): string
    {
        return 'login';
    }

    protected function getNomsColonnes(): array
    {
        return ['login', 'email', 'mdpHache', 'nom', 'prenom', 'dateNaissance', 'estAdmin'];
    }

    /**
     * @throws DateMalformedStringException
     */
    protected function construireDepuisTableauSQL(array $objetFormatTableau): Utilisateur
    {
        return new Utilisateur(
            $objetFormatTableau['login'],
            $objetFormatTableau['email'],
            $objetFormatTableau['mdpHache'],
            $objetFormatTableau['nom'],
            $objetFormatTableau['prenom'],
            new DateTime($objetFormatTableau['dateNaissance']),
            $objetFormatTableau['estAdmin']
        );
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var Utilisateur $objet */
        return [
            'login' => $objet->getLogin(),
            'email' => $objet->getEmail(),
            'mdpHache' => $objet->getMdpHache(),
            'nom' => $objet->getNom(),
            'prenom' => $objet->getPrenom(),
            'dateNaissance' => $objet->getDateNaissance()->format('Y-m-d'),
            'estAdmin' => $objet->isAdmin() ? 1 : 0,
        ];
    }
}