<?php

namespace App\Demos\Modele\Repository;

use App\Demos\Modele\DataObject\AbstractDataObject;
use App\Demos\Modele\DataObject\Groupe;
use App\Demos\Modele\DataObject\InvitationGroupe;
use App\Demos\Modele\DataObject\Utilisateur;
use App\Demos\Lib\Conteneur;
use PDO;

class InvitationGroupeRepository extends AbstractRepository
{
    public function __construct(PDO $pdo) {
        parent::__construct($pdo);
    }
    protected function getNomTable(): string
    {
        return 'invitations';
    }

    protected function getNomClePrimaire(): string
    {
        return 'idGroupe';
    }

    protected function getNomsColonnes(): array
    {
        return ['idGroupe', 'loginUtilisateur'];
    }

    protected function construireDepuisTableauSQL(array $objetFormatTableau): InvitationGroupe
    {
        $groupeRepository = Conteneur::getInstance()->recupererService('GroupeRepository');
        $utilisateurRepository = Conteneur::getInstance()->recupererService('UtilisateurRepository');

        /** @var Groupe $groupe */
        $groupe = $groupeRepository->recupererParClePrimaire((int)$objetFormatTableau['idGroupe']);
        /** @var Utilisateur $utilisateur */
        $utilisateur = $utilisateurRepository->recupererParClePrimaire($objetFormatTableau['loginUtilisateur']);

        return new InvitationGroupe($groupe, $utilisateur);
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var InvitationGroupe $objet */
        return ['idGroupe' => $objet->getGroupe()->getIdGroupe(), 'loginUtilisateur' => $objet->getUtilisateur()->getLogin()];
    }

    public function recupererInvitation(int $idGroupe, string $login): ?InvitationGroupe
    {
        $sql = "SELECT * FROM invitations WHERE idGroupe = :idGroupe AND loginUtilisateur = :login";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(['idGroupe' => $idGroupe, 'login' => $login]);
        $result = $pdoStatement->fetch();

        if (!$result) return null;
        return $this->construireDepuisTableauSQL($result);
    }

    public function recupererInvitationsPourGroupe(int $idGroupe): array
    {
        return $this->recupererParColonnes(['idGroupe' => $idGroupe]);
    }

    public function recupererGroupesInvitant(string $login): array
    {
        $invitations = $this->recupererParColonnes(['loginUtilisateur' => $login]);
        $groupes = [];

        foreach ($invitations as $invitation) {
            $groupes[] = $invitation->getGroupe();
        }
        return $groupes;
    }

    public function supprimerInvitation(int $idGroupe, string $login): bool
    {
        $sql = "DELETE FROM invitations WHERE idGroupe = :idGroupe AND loginUtilisateur = :login";
        $pdoStatement = $this->pdo->prepare($sql);
        return $pdoStatement->execute(['idGroupe' => $idGroupe, 'login' => $login]);
    }
}
