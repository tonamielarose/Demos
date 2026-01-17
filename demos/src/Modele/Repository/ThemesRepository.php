<?php

namespace App\Demos\Modele\Repository;

use App\Demos\Modele\DataObject\AbstractDataObject;
use App\Demos\Modele\DataObject\Themes;
use PDO;

class ThemesRepository extends AbstractRepository
{
    public function __construct(PDO $pdo) {
        parent::__construct($pdo);
    }
    protected function getNomTable(): string
    {
        return 'themes';
    }

    protected function getNomClePrimaire(): string
    {
        return 'nomTheme';
    }

    protected function getNomsColonnes(): array
    {
        return ['nomTheme'];
    }

    protected function construireDepuisTableauSQL(array $objetFormatTableau): Themes
    {
        return new Themes(
            $objetFormatTableau['nomTheme']
        );
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var Themes $objet */
        return [
            'nomTheme' => self::validerTexte($objet->getNomTheme(), 128)
        ];
    }

    public function filtrerThemesExistants(array $nomsThemes): array
    {
        if (count($nomsThemes) === 0) {
            return [];
        }

        $nomsSansDoublons = [];
        foreach ($nomsThemes as $nom) {
            if (!in_array($nom, $nomsSansDoublons, true)) {
                $nomsSansDoublons[] = $nom;
            }
        }

        $themesExistants = $this->recuperer(); // renvoie un tableau de Themes
        $nomsExistants = [];
        foreach ($themesExistants as $theme) {
            $nomsExistants[] = $theme->getNomTheme();
        }

        $nomsValides = [];
        foreach ($nomsSansDoublons as $nom) {
            if (in_array($nom, $nomsExistants, true)) {
                $nomsValides[] = $nom;
            }
        }

        return $nomsValides;
    }

}
