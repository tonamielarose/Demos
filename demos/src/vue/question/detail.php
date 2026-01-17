<?php

use App\Demos\Modele\DataObject\AssocierTheme;
use App\Demos\Modele\DataObject\Question;

/**
 * @var Question $question
 * @var bool $estOrga
 * @var bool $estAdmin
 * @var AssocierTheme $themesAssocies
 */

?>

<div class="container-fluid p-0">
    <!-- Boutons -->
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-3">
        <a class="btn btn-outline-secondary" href="?controleur=question&action=afficherListe">
            <i class="bi bi-arrow-left"></i> Retour
        </a>

        <div class="d-flex gap-2">
            <?php if ($estOrga): ?>
                <a class="btn btn-primary"
                    href="?controleur=question&action=afficherFormulaireMiseAJour&idQuestion=<?= htmlspecialchars($question->getId()) ?>">
                    Modifier
                </a>
            <?php endif; ?>

            <?php if ($estOrga || $estAdmin): ?>
                <a href="?controleur=question&action=supprimer&idQuestion=<?= rawurlencode($question->getId()) ?>"
                    class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette question ?');">
                    Supprimer
                </a>
            <?php endif; ?>

            <a class="btn btn-secondary"
                href="?controleur=proposition&action=afficherListe&idQuestion=<?= htmlspecialchars($question->getId()) ?>">
                Propositions
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Contenu Principal -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-4">
                    <h1 class="card-title h2 mb-4 fw-bold"><?= htmlspecialchars($question->getTitre()) ?></h1>

                    <div class="mb-4">
                        <p class="card-text lead text-break"><?= nl2br(htmlspecialchars($question->getTexte())) ?></p>
                    </div>

                    <?php if (!empty($themesAssocies)): ?>
                        <div class="mt-4 pt-4 border-top">
                            <h5 class="h6 text-muted mb-3 text-uppercase">Thèmes associés</h5>
                            <div class="d-flex flex-wrap gap-2">
                                <?php foreach ($themesAssocies as $theme): ?>
                                    <span class="badge bg-light text-dark border p-2">
                                        <?= htmlspecialchars($theme->getTheme()->getNomTheme()) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-light fw-bold py-3">
                    Informations
                </div>
                <ul class="list-group list-group-flush">
                    <?php if ($estAdmin): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span class="text-muted">ID Question</span>
                            <span class="font-monospace"><?= htmlspecialchars($question->getId()) ?></span>
                        </li>
                    <?php endif; ?>

                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="text-muted">Organisateur</span>
                        <span class="fw-medium">
                            <?php
                            if (isset($organisateur) && $organisateur) {
                                echo htmlspecialchars($organisateur->getNom() . ' ' . $organisateur->getPrenom());
                            } else {
                                echo htmlspecialchars($question->getOrganisateur()->getLogin());
                            }
                            ?>
                        </span>
                    </li>

                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="text-muted">Système de vote</span>
                        <span><?= htmlspecialchars(ucwords(strtolower(str_replace('_', ' ', $question->getTypeVote())))) ?></span>
                    </li>
                </ul>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-light fw-bold py-3">
                    Calendrier
                </div>
                <div class="card-body">
                    <div class="d-flex flex-column gap-3">
                        <div>
                            <small class="text-muted d-block mb-1">Phase d'écriture</small>
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-pencil-square text-primary"></i>
                                <span><?= htmlspecialchars($question->getDateDepartEcriture()->format('d/m/Y H:i')) ?></span>
                            </div>
                        </div>

                        <div>
                            <small class="text-muted d-block mb-1">Début des votes</small>
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-play-circle text-success"></i>
                                <span><?= htmlspecialchars($question->getDateDepartVote()->format('d/m/Y H:i')) ?></span>
                            </div>
                        </div>

                        <div>
                            <small class="text-muted d-block mb-1">Fin des votes</small>
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-stop-circle text-danger"></i>
                                <span><?= htmlspecialchars($question->getDateFinVote()->format('d/m/Y H:i')) ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>