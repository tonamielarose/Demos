<?php

/**
 * @var Proposition[] $propositions
 * @var array $propositionsEcrite
 * @var bool $estAdmin
 * @var bool $estOrgaQuestion
 * @var bool $estAuteurSurQuestion
 * @var bool $aDejaSoumis
 * @var Question $question
 * @var bool $estVotant
 * @var DateTime $now
 * @var string $idQuestion
 * @var bool $aVote
 */

use App\Demos\Modele\DataObject\Proposition;
use App\Demos\Modele\DataObject\Question;

?>

<!-- Bouton retour et Actions -->
<div class="d-flex w-100 justify-content-start align-items-center mb-3 gap-2 flex-wrap">
    <a class="btn btn-outline-secondary"
        href="?controleur=question&action=afficherDetail&idQuestion=<?= rawurlencode($idQuestion) ?>">
        <i class="bi bi-arrow-left"></i> Retour
    </a>

    <?php if (!$estOrgaQuestion && $estAuteurSurQuestion && !$aDejaSoumis && ($now >= $question->getDateDepartEcriture() && $now < $question->getDateDepartVote())): ?>
        <a class="btn btn-primary"
            href="?controleur=proposition&action=afficherFormulaireCreation&idQuestion=<?= rawurlencode($idQuestion) ?>">
            <i class="bi bi-plus-circle"></i> Nouvelle proposition
        </a>
    <?php endif; ?>

    <?php if (!$estOrgaQuestion && $estVotant && ($now >= $question->getDateDepartVote() && $now < $question->getDateFinVote())): ?>
        <?php if (!$aVote): ?>
            <a href="?controleur=bulletin&action=afficherFormulaireCreation&idQuestion=<?= rawurlencode($idQuestion) ?>"
                class="btn btn-success">Voter</a>
        <?php else: ?>
            <a href="?controleur=bulletin&action=afficherFormulaireMiseAJour&idQuestion=<?= rawurlencode($idQuestion) ?>"
                class="btn btn-warning">Modifier Vote</a>

            <a href="?controleur=bulletin&action=supprimer&idQuestion=<?= rawurlencode($idQuestion) ?>"
                class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer votre vote ?');">Supprimer
                Vote</a>
        <?php endif; ?>
    <?php endif; ?>

    <?php if ($now >= $question->getDateFinVote()): ?>
        <a href="?controleur=question&action=afficherResultat&idQuestion=<?= rawurlencode($idQuestion) ?>"
            class="btn btn-success">
            Résultats
        </a>

        <?php if ($estOrgaQuestion): ?>
            <a href="?controleur=question&action=basculerResultatLibre&idQuestion=<?= rawurlencode($idQuestion) ?>"
                class="btn <?= $question->getResultatLibre() ? 'btn-outline-warning' : 'btn-outline-info' ?>">
                <i class="bi <?= $question->getResultatLibre() ? 'bi-eye-slash' : 'bi-eye' ?>"></i>
                <?= $question->getResultatLibre() ? 'Rendre Privé' : 'Rendre Public' ?>
            </a>
        <?php endif; ?>
    <?php endif; ?>
</div>

<div class="d-flex flex-wrap align-items-center justify-content-center mb-4">
    <h2 class="text-center m-0">Propositions</h2>
</div>


<?php if (empty($propositions)): ?>
    <div class="alert alert-secondary text-center border-0 bg-light text-muted" role="alert">
        <h5 class="alert-heading fw-bold">Aucune proposition !</h5>
        <?php if (!$estOrgaQuestion && $estAuteurSurQuestion): ?>
            <p class="mb-0">Il n'y a actuellement aucune proposition. Pourquoi ne pas en créer une ?</p>
        <?php else: ?>
            <p class="mb-0">Il n'y a actuellement aucune proposition pour cette question.</p>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4 w-100">
        <?php foreach ($propositions as $proposition): ?>
            <div class="col">
                <div class="card h-100 shadow-sm border-0 bg-light">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-truncate-2 mb-3">
                            <a href="?controleur=proposition&action=afficherDetail&idProposition=<?= $proposition->getId() ?>"
                                class="text-decoration-none text-dark fw-bold stretched-link">
                                <?= htmlspecialchars($proposition->getTitre()) ?>
                            </a>
                        </h5>

                        <div class="mt-auto">
                            <?php if ((in_array($proposition->getId(), $propositionsEcrite) && ($now >= $question->getDateDepartEcriture() && $now < $question->getDateDepartVote())) || $estAdmin): ?>
                                <div class="border-top pt-3 text-end" style="position: relative; z-index: 2;">
                                    <a href="?controleur=proposition&action=supprimer&idProposition=<?= rawurlencode($proposition->getId()) ?>&idQuestion=<?= $proposition->getQuestion()->getId() ?>"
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
<?php endif; ?>