<?php

namespace App\Demos\Modele\Repository;

use App\Demos\Modele\DataObject\AbstractDataObject;
use App\Demos\Modele\DataObject\AssocierGroupe;
use App\Demos\Modele\DataObject\Groupe;
use App\Demos\Modele\DataObject\Utilisateur;
use DateMalformedStringException;
use DateTime;
use App\Demos\Lib\Conteneur;
use PDO;

class AssocierGroupeRepository extends AbstractRepository
{
    public function __construct(PDO $pdo) {
        parent::__construct($pdo);
    }
    protected function getNomTable(): string
    {
        return 'associerGroupe';
    }

    protected function getNomClePrimaire(): string
    {
        return 'idGroupe';
    }

    protected function getNomsColonnes(): array
    {
        return ['idGroupe', 'loginMembre'];
    }

    protected function construireDepuisTableauSQL(array $objetFormatTableau): AssocierGroupe
    {
        $groupeRepository = Conteneur::getInstance()->recupererService('GroupeRepository');
        $utilisateurRepository = Conteneur::getInstance()->recupererService('UtilisateurRepository');

        /** @var Groupe $groupe */
        $groupe = $groupeRepository->recupererParClePrimaire($objetFormatTableau['idGroupe']);
        /** @var Utilisateur $membre */
        $membre = $utilisateurRepository->recupererParClePrimaire($objetFormatTableau['loginMembre']);

        return new AssocierGroupe($groupe, $membre);
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var AssocierGroupe $objet */
        return ['idGroupe' => $objet->getGroupe()->getIdGroupe(), 'loginMembre' => $objet->getMembre()->getLogin()];
    }

    /**
     * @throws DateMalformedStringException
     */
    public function recupererMembres(int $idGroupe): array
    {
        $sql = "
            SELECT u.*
            FROM utilisateurs u
            JOIN associerGroupe ag ON u.login = ag.loginMembre
            WHERE ag.idGroupe = :idGroupe
        ";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(['idGroupe' => $idGroupe]);

        $membres = [];

        foreach ($pdoStatement as $row) {
            $membres[] = new Utilisateur($row['login'], $row['email'], $row['mdpHache'], $row['nom'], $row['prenom'], new DateTime($row['dateNaissance']), $row['estAdmin']);
        }
        return $membres;
    }

    public function estMembre(int $idGroupe, string $login): bool
    {
        $sql = "SELECT COUNT(*) FROM associerGroupe WHERE idGroupe = :idGroupe AND loginMembre = :login";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(['idGroupe' => $idGroupe, 'login' => $login]);
        return $pdoStatement->fetchColumn() > 0;
    }

    public function supprimerMembre(int $idGroupe, string $login): bool
    {
        $sql = "DELETE FROM associerGroupe WHERE idGroupe = :idGroupe AND loginMembre = :login";
        $pdoStatement = $this->pdo->prepare($sql);
        return $pdoStatement->execute(['idGroupe' => $idGroupe, 'login' => $login]);
    }

    /**
     * @return array<string, int[]> Tableau associatif ['login' => [idGroupe1, idGroupe2, ...]]
     */
    public function recupererGroupesParUtilisateur(): array
    {
        $sql = "SELECT loginMembre, idGroupe FROM associerGroupe";
        $pdoStatement = $this->pdo->query($sql);

        $resultat = [];
        foreach ($pdoStatement as $row) {
            $login = $row['loginMembre'];
            $idGroupe = (int)$row['idGroupe'];
            if (!isset($resultat[$login])) {
                $resultat[$login] = [];
            }
            $resultat[$login][] = $idGroupe;
        }
        return $resultat;
    }

    /**
     * @param string $login
     * @return int[] Liste des ID de groupes dont l'utilisateur est membre
     */
    public function recupererIdGroupesMembre(string $login): array
    {
        $sql = "SELECT idGroupe FROM associerGroupe WHERE loginMembre = :login";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(['login' => $login]);

        return $pdoStatement->fetchAll(PDO::FETCH_COLUMN);
    }
}
