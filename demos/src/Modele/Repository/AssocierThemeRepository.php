<?php

namespace App\Demos\Modele\Repository;

use App\Demos\Modele\DataObject\AbstractDataObject;
use App\Demos\Modele\DataObject\AssocierTheme;
use App\Demos\Modele\DataObject\Question;
use App\Demos\Modele\DataObject\Themes;
use App\Demos\Lib\Conteneur;
use PDO;

class AssocierThemeRepository extends AbstractRepository
{
    public function __construct(PDO $pdo) {
        parent::__construct($pdo);
    }
    protected function getNomTable(): string
    {
        return 'associerTheme';
    }

    protected function getNomClePrimaire(): string
    {
        return 'idQuestion';
    }

    protected function getNomsColonnes(): array
    {
        return ['idQuestion', 'nomTheme'];
    }

    protected function construireDepuisTableauSQL(array $objetFormatTableau): AssocierTheme
    {
        $questionRepository = Conteneur::getInstance()->recupererService('QuestionRepository');
        $themesRepository = Conteneur::getInstance()->recupererService('ThemesRepository');
        /** @var Question $question */
        $question = $questionRepository->recupererParClePrimaire($objetFormatTableau['idQuestion']);
        /** @var Themes $theme */
        $theme = $themesRepository->recupererParClePrimaire($objetFormatTableau['nomTheme']);

        return new AssocierTheme($question, $theme);
    }

    protected function formatTableauSQL(AbstractDataObject $objet): array
    {
        /** @var AssocierTheme $objet */
        return ['idQuestion' => $objet->getQuestion()->getId(), 'nomTheme' => self::validerTexte($objet->getTheme()->getNomTheme(), 128)];
    }

    public function supprimerTousPourQuestion(string $idQuestion): void
    {
        $sql = "DELETE FROM associerTheme WHERE idQuestion = :idQuestion";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute(['idQuestion' => $idQuestion]);
    }

    /**
     * @param Question[] $questions
     * @return array<int, AssocierTheme[]> Tableau indexé par idQuestion
     */
    public function recupererThemesPourQuestions(array $questions): array
    {
        if (empty($questions)) {
            return [];
        }

        $idsQuestions = [];
        $questionsById = [];
        foreach ($questions as $q) {
            $idsQuestions[] = $q->getId();
            $questionsById[$q->getId()] = $q;
        }

        $placeholders = implode(',', array_fill(0, count($idsQuestions), '?'));
        $sql = "SELECT * FROM associerTheme WHERE idQuestion IN ($placeholders)";
        $pdoStatement = $this->pdo->prepare($sql);
        $pdoStatement->execute(array_values($idsQuestions));

        $resultat = [];
        foreach ($pdoStatement as $row) {
            $idQ = $row['idQuestion'];
            $nomT = $row['nomTheme'];

            if (!isset($resultat[$idQ])) {
                $resultat[$idQ] = [];
            }

            // On réutilise l'objet Question existant pour éviter une requête
            $question = $questionsById[$idQ] ?? null;
            if ($question) {
                // On crée un objets Themes léger (on suppose que le nom suffit ou que Themes est simple)
                // ThemesRepository utilise juste le nom dans le constructeur.
                $theme = new Themes($nomT);
                $resultat[$idQ][] = new AssocierTheme($question, $theme);
            }
        }

        return $resultat;
    }
}
