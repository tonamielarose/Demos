<?php

use App\Demos\Modele\DataObject\AssocierTheme;
use App\Demos\Modele\DataObject\Question;
use App\Demos\Modele\DataObject\Themes;
use App\Demos\Modele\DataObject\Utilisateur;

/**
 * @var Question[] $questions
 * @var array $questionsEcrite
 * @var bool $estAdmin
 * @var array<string, AssocierTheme[]> $themesParQuestion
 * @var Utilisateur[] $utilisateursParLogin
 * @var Themes[] $themes
 */
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3 w-100">
    <h2 class="mb-0">Questions</h2>
    <a class="btn btn-primary" href="?controleur=question&action=afficherFormulaireCreation">
        <i class="bi bi-plus-circle"></i> Nouvelle question
    </a>
</div>

<?php if (empty($questions)): ?>
    <div class="alert alert-info text-center" role="alert">
        <h5 class="alert-heading">Aucune question !</h5>
        <p class="mb-0">Il n'y a actuellement aucune question. Pourquoi ne pas en créer une ?</p>
    </div>
<?php else: ?>
    <!-- Filtres -->
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title"><i class="bi bi-funnel"></i> Filtres</h5>
            <div class="row g-3">
                <div class="col-12 col-md">
                    <input type="text" id="rechercheQuestion" class="form-control"
                        placeholder="Rechercher une question ou un organisateur...">
                </div>
                <div class="col-12 col-md-auto">
                    <div class="dropdown">
                        <button class="btn btn-secondary dropdown-toggle text-truncate w-100" type="button"
                            id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                            Filtrer par thème
                        </button>
                        <ul class="dropdown-menu p-3" aria-labelledby="dropdownMenuButton"
                            style="max-height: 300px; overflow-y: auto; width: 300px;">
                            <?php foreach ($themes as $theme): ?>
                                <li class="form-check">
                                    <input class="form-check-input theme-filter" type="checkbox"
                                        value="<?= htmlspecialchars($theme->getNomTheme()) ?>"
                                        id="theme_<?= htmlspecialchars($theme->getNomTheme()) ?>">
                                    <label class="form-check-label" for="theme_<?= htmlspecialchars($theme->getNomTheme()) ?>">
                                        <?= htmlspecialchars($theme->getNomTheme()) ?>
                                    </label>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
                <div class="col-12 col-md-auto">
                    <button id="reinitialiserFiltres" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-x-circle"></i> Réinitialiser
                    </button>
                </div>
            </div>

            <div class="mt-3">
                <button class="btn btn-sm btn-link text-decoration-none p-0" type="button" data-bs-toggle="collapse"
                    data-bs-target="#filtresAvances" aria-expanded="false" aria-controls="filtresAvances">
                    <i class="bi bi-chevron-down"></i> Filtres avancés (Phases)
                </button>
                <div class="collapse mt-2" id="filtresAvances">
                    <div class="bg-light p-2 rounded">
                        <div class="d-flex flex-column gap-2 text-start">
                            <div class="form-check mb-0">
                                <input class="form-check-input phase-filter shadow-none" type="checkbox" value="creation"
                                    id="phase_creation">
                                <label class="form-check-label" for="phase_creation">Phase de création</label>
                            </div>
                            <div class="form-check mb-0">
                                <input class="form-check-input phase-filter shadow-none" type="checkbox" value="ecriture"
                                    id="phase_ecriture">
                                <label class="form-check-label" for="phase_ecriture">Phase d'écriture</label>
                            </div>
                            <div class="form-check mb-0">
                                <input class="form-check-input phase-filter shadow-none" type="checkbox" value="vote"
                                    id="phase_vote">
                                <label class="form-check-label" for="phase_vote">Phase de vote</label>
                            </div>
                            <div class="form-check mb-0">
                                <input class="form-check-input phase-filter shadow-none" type="checkbox" value="resultat"
                                    id="phase_resultat">
                                <label class="form-check-label" for="phase_resultat">Phase de résultat</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4 w-100" id="listeQuestions">
        <?php
        $now = new DateTime();
        foreach ($questions as $question):
            $themesAssocies = $themesParQuestion[$question->getId()] ?? [];
            $themeNames = array_map(fn($t) => $t->getTheme()->getNomTheme(), $themesAssocies);

            $phase = 'creation';
            if ($now >= $question->getDateFinVote()) {
                $phase = 'resultat';
            } elseif ($now >= $question->getDateDepartVote()) {
                $phase = 'vote';
            } elseif ($now >= $question->getDateDepartEcriture()) {
                $phase = 'ecriture';
            }
            $organisateur = $utilisateursParLogin[$question->getOrganisateur()->getLogin()] ?? null;
            $nomOrganisateur = $organisateur ? ($organisateur->getNom() . ' ' . $organisateur->getPrenom()) : $question->getOrganisateur()->getLogin();
            ?>
            <div class="col question-card" data-titre="<?= htmlspecialchars($question->getTitre()) ?>"
                data-organisateur="<?= htmlspecialchars($nomOrganisateur) ?>"
                data-themes="<?= htmlspecialchars(implode(',', $themeNames), ENT_QUOTES, 'UTF-8') ?>"
                data-phase="<?= $phase ?>">
                <div class="card h-100 shadow-sm border-0 bg-light">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-truncate-2 mb-3">
                            <a href="?controleur=question&action=afficherDetail&idQuestion=<?= $question->getId() ?>"
                                class="text-decoration-none text-dark fw-bold stretched-link">
                                <?= htmlspecialchars($question->getTitre()) ?>
                            </a>
                        </h5>

                        <div class="mt-auto">
                            <?php if (!empty($themesAssocies)): ?>
                                <div class="d-flex flex-wrap gap-1 mb-3">
                                    <?php foreach ($themesAssocies as $assoc): ?>
                                        <span class="badge bg-white text-secondary border">
                                            <?= htmlspecialchars($assoc->getTheme()->getNomTheme()) ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <p class="text-muted small mb-3 fst-italic">Aucun thème</p>
                            <?php endif; ?>

                            <?php if (in_array($question->getId(), $questionsEcrite) || $estAdmin): ?>
                                <div class="border-top pt-3 text-end" style="position: relative; z-index: 2;">
                                    <a href="?controleur=question&action=supprimer&idQuestion=<?= rawurlencode($question->getId()) ?>"
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette proposition ?');">
                                        Supprimer
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <div id="aucunResultat" class="alert alert-warning text-center mt-3" style="display: none;">
        <i class="bi bi-exclamation-triangle"></i> Aucune question ne correspond aux filtres sélectionnés.
    </div>
    <script src="../ressources/js/filtreListeQuestions.js"></script>
<?php endif; ?>