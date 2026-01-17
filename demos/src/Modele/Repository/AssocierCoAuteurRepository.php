<?php

namespace App\Demos\Modele\Repository;

use App\Demos\Modele\DataObject\AbstractDataObject;
use App\Demos\Modele\DataObject\AssocierCoAuteur;
use App\Demos\Modele\DataObject\Dossier;
use App\Demos\Modele\DataObject\Utilisateur;
use App\Demos\Lib\Conteneur;
use PDO;

class AssocierCoAuteurRepository extends AbstractRepository
{
    public function __construct(PDO $pdo) {
        parent::__construct($pdo);
    }
    protected function getNomTable(): string
    {
        return 'associerCoAuteur';
    }

    protected function getNomClePrimaire(): string
    {
        return 'loginAuteur';
    }

    protected function getNomsColonnes(): array
    {
        return ['loginAuteur', 'idDossier'];
    }

    protected function construireDepuisTableauSQL(array $objetFormatTableau): AbstractDataObject
    {
        $utilisateurRepository = Conteneur::getInstance()->recupererService('UtilisateurRepository');
        $dossierRepository = Conteneur::getInstance()->recupererService('DossierRepository');
        /** @var Utilisateur $auteur */
        $auteur = $utilisateurRepository->recupererParClePrimaire($objetFormatTableau['loginAuteur']);
        /** @var Dossier $dossier */
        $dossier = $dossierRepository->recupererParClePrimaire($objetFormatTableau['idDossier']);

        return new AssocierCoAuteur(
            $auteur,
            $dossier,
        );
    }

    /**
     * @param AssocierCoAuteur $objet
     * @return array
     */
    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        return [
            'loginAuteur' => $objet->getAuteur()->getLogin(),
            'idDossier' => $objet->getDossier()->getId(),
        ];
    }

    public function supprimerTousPourDossier(Dossier $dossier): bool
    {
        $sql = "DELETE FROM associerCoAuteur WHERE idDossier = :idDossier";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':idDossier', $dossier->getId());
        return $stmt->execute();
    }

    /**
     * @param string $loginUtilisateur
     * @param string $idDossier
     * @return bool
     */
    public function estCoAuteur(string $loginUtilisateur, string $idDossier): bool
    {
        return !empty($this->recupererParColonnes(['loginAuteur' => $loginUtilisateur, 'idDossier' => $idDossier]));
    }

    /**
     * @param Dossier $dossier
     * @return array
     */
    public function recupererLoginsParProposition(Dossier $dossier): array
    {
        $resultat = $this->recupererParColonnes(['idDossier' => $dossier->getId()]);
        return array_map(fn($e)=> $e->getAuteur()->getLogin(), $resultat);
    }


}