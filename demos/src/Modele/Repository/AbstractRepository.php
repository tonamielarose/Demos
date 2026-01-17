<?php

namespace App\Demos\Modele\Repository;

use App\Demos\Modele\DataObject\AbstractDataObject;
use PDO;
use PDOException;

abstract class AbstractRepository
{
    protected PDO $pdo;
    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    protected abstract function getNomTable(): string;

    protected abstract function getNomClePrimaire(): string;

    protected abstract function getNomsColonnes(): array;

    protected abstract function construireDepuisTableauSQL(array $objetFormatTableau): AbstractDataObject;

    protected abstract function formatTableauSQL(AbstractDataObject $objet): array;

    public function recuperer(): array
    {
        try {
            $query = "SELECT * FROM " . $this->getNomTable();
            $pdoStatement = $this->pdo->query($query);

            $tableau = [];
            foreach ($pdoStatement as $row) {
                $tableau[] = $this->construireDepuisTableauSQL($row);
            }

            return $tableau;
        } catch (PDOException) {
            return [];
        }
    }

    public function recupererParClePrimaire($cle): ?AbstractDataObject
    {
        if (empty($cle)) {
            return null;
        }

        try {
            $sql = "SELECT * FROM " . $this->getNomTable() . " WHERE " . $this->getNomClePrimaire() . " = :cle";
            $pdoStatement = $this->pdo->prepare($sql);
            $pdoStatement->execute(['cle' => $cle]);

            $resultat = $pdoStatement->fetch();

            if (!$resultat) {
                return null;
            }

            return $this->construireDepuisTableauSQL($resultat);
        } catch (PDOException) {
            return null;
        }
    }

    /**
     * Permet de récuperer plusieurs objets à partir de leur id
     * @param array $cles
     * @return AbstractDataObject[]
     */
    public function recupererParClePrimaires(array $cles): array
    {
        if (empty($cles)) {
            return [];
        }

        try {
            $clePrimaireName = $this->getNomClePrimaire();
            $placeholders = implode(',', array_fill(0, count($cles), '?'));

            $sql = "SELECT * FROM " . $this->getNomTable() . " WHERE " . $clePrimaireName . " IN ($placeholders)";
            $pdoStatement = $this->pdo->prepare($sql);
            $pdoStatement->execute(array_values($cles));

            $tableau = [];
            foreach ($pdoStatement as $row) {
                $obj = $this->construireDepuisTableauSQL($row);
                $tableau[] = $obj;
            }

            return $tableau;
        } catch (PDOException) {
            return [];
        }
    }

    /*
     * A utiliser de cette manière :
     * criteres : ['nomColonne1' => 'valeur1', 'nomColonne2' => 'valeur2']
     * pour avoir un where nomColonne1 = valeur1 AND nomColonne2 = valeur2
     * marche avec un seul Where
     */
    public function recupererParColonnes(array $criteres): array
    {
        try {
            $where = [];
            $params = [];
            foreach ($criteres as $colonne => $valeur) {
                $where[] = "$colonne = :$colonne";
                $params[$colonne] = $valeur;
            }
            $sql = "SELECT * FROM " . $this->getNomTable() . " WHERE " . implode(' AND ', $where);
            $pdoStatement = $this->pdo->prepare($sql);

            $pdoStatement->execute($params);

            $tableau = [];
            foreach ($pdoStatement as $row) {
                $tableau[] = $this->construireDepuisTableauSQL($row);
            }
            return $tableau;
        } catch (PDOException $e) {
            return [];
        }
    }


    public function ajouter(AbstractDataObject $objet): bool
    {
        try {
            $colonnes = $this->getNomsColonnes();
            $parametres = $this->formatTableauSQL($objet);
            $placeholders = array_map(fn($key) => ":" . $key, array_keys($parametres));

            $sql = "INSERT INTO " . $this->getNomTable() . " (" . implode(', ', $colonnes) . ") VALUES (" . implode(', ', $placeholders) . ")";

            $pdoStatement = $this->pdo->prepare($sql);

            return $pdoStatement->execute($parametres);
        } catch (PDOException) {
            return false;
        }
    }

    public function ajouterPlusieurs(array $objets): bool
    {
        if (empty($objets)) {
            return true;
        }

        $colonnes = $this->getNomsColonnes();
        $nomTable = $this->getNomTable();
        $colonnesString = implode(', ', $colonnes);

        // Préparation des placeholders (?, ?, ?)
        $placeholdersOneRow = '(' . implode(', ', array_fill(0, count($colonnes), '?')) . ')';
        $placeholdersAll = implode(', ', array_fill(0, count($objets), $placeholdersOneRow));

        $sql = "INSERT INTO $nomTable ($colonnesString) VALUES $placeholdersAll";

        $values = [];
        foreach ($objets as $objet) {
            $data = $this->formatTableauSQL($objet);
            foreach ($colonnes as $col) {
                $values[] = $data[$col];
            }
        }

        try {
            $pdoStatement = $this->pdo->prepare($sql);
            return $pdoStatement->execute($values);
        } catch (PDOException) {
            return false;
        }
    }

    public function mettreAJour(AbstractDataObject $objet): bool
    {
        try {
            $colonnes = $this->getNomsColonnes();
            $parametres = $this->formatTableauSQL($objet);

            $placeholders = array_map(fn($col) => "$col = :$col", $colonnes);
            $attributs = implode(', ', $placeholders);

            $sql = "UPDATE " . $this->getNomTable() . " SET " . $attributs . " WHERE " . $this->getNomClePrimaire() . " = :" . $this->getNomClePrimaire();

            $pdoStatement = $this->pdo->prepare($sql);

            return $pdoStatement->execute($parametres);
        } catch (PDOException) {
            return false;
        }
    }

    public function supprimer($cle): bool
    {
        try {
            $sql = "DELETE FROM " . $this->getNomTable() . " WHERE " . $this->getNomClePrimaire() . " = :cle";
            $pdoStatement = $this->pdo->prepare($sql);

            return $pdoStatement->execute(['cle' => $cle]);
        } catch (PDOException) {
            return false;
        }
    }

    /**
     * @return string|null Retourne la clé primaire sous forme de string de la dernière insertion dans la db dans la session.
     */
    public function recupererDernierIdInsert() : ?string
    {
        try {
            return $this->pdo->lastInsertId() ?? null;
        } catch (PDOException) {
            return null;
        }
    }

    protected static function validerTexte(string $texte, int $longueurMax): string
    {
        return substr(trim($texte), 0, $longueurMax);
    }


}
