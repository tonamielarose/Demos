<?php

use App\Demos\Modele\DataObject\Proposition;
use App\Demos\Modele\DataObject\Question;
use App\Demos\Modele\DataObject\Section;
use App\Demos\Modele\DataObject\StructureProposition;

/**
 * @var Proposition $proposition
 * @var Question $question
 * @var bool $estAuteur
 * @var bool $estAdmin
 * @var Section[] $sections
 * @var StructureProposition $structure
 * @var DateTime $now
 * @var bool $enPlace
 * @var bool $estCoAuteur
 */
?>

<div class="container-fluid p-0">
    <!-- Toolbar -->
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-3">

        <?php if ($enPlace): ?>
            <a class="btn btn-outline-secondary"
               href="?controleur=proposition&action=afficherListe&idQuestion=<?= $question->getId() ?>">
                <i class="bi bi-arrow-left"></i> Retour
            </a>

        <?php else: ?>
            <a class="btn btn-outline-secondary"
               href="?controleur=proposition&action=voirHistorique&idProposition=<?= $proposition->getId() ?>">
                <i class="bi bi-arrow-left"></i> Retour
            </a>
        <?php endif; ?>

        <div class="d-flex gap-2">
            <?php
            // MODIFIER : Auteur ou Co-auteur seulement
            if (($estAuteur || $estCoAuteur) && ($now >= $question->getDateDepartEcriture() && $now < $question->getDateDepartVote()) && $enPlace):
                ?>
                <a class="btn btn-primary"
                   href="?controleur=proposition&action=afficherFormulaireMiseAJour&idProposition=<?= $proposition->getId() ?>">
                    Modifier
                </a>
            <?php endif; ?>

            <?php
            // SUPPRIMER : Admin ou Auteur seulement (pas le co-auteur)
            if ($estAuteur || $estAdmin):
                ?>
                <a href="?controleur=proposition&action=supprimer&idProposition=<?= rawurlencode($proposition->getId()) ?>&idQuestion=<?= $question->getId() ?>"
                   class="btn btn-danger"
                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette proposition ?');">
                    Supprimer
                </a>
            <?php endif; ?>

            <?php
            // HISTORIQUE / RESTAURER : Admin, Auteur ou Co-auteur -- Admin pour revenir à une ancienne version et ne pas supprimer toute une proposition.
            if ($estAuteur || $estAdmin || $estCoAuteur):
                ?>
                <?php if ($enPlace): ?>
                <a href="?controleur=proposition&action=voirHistorique&idProposition=<?= rawurlencode($proposition->getId()) ?>&idQuestion=<?= $question->getId() ?>"
                   class="btn btn-secondary">
                    Historique
                </a>

            <?php else: ?>
                <a href="?controleur=proposition&action=restaurer&idProposition=<?= rawurlencode($proposition->getId()) ?>&idQuestion=<?= $question->getId() ?>"
                   class="btn btn-primary">
                    Restaurer
                </a>

                <a href="?controleur=proposition&action=afficherFusion&idProposition=<?= rawurlencode($proposition->getId()) ?>&idQuestion=<?= $question->getId() ?>"
                   class="btn btn-primary">
                    Fusionner
                </a>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="row g-4">
        <!-- Contenu principal (Gauche) -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-4">
                    <h1 class="card-title h2 mb-4 fw-bold"><?= htmlspecialchars($proposition->getTitre()) ?></h1>

                    <div class="vstack gap-4">
                        <?php for ($i = 0; $i < count($structure); $i++): ?>
                            <div>
                                <h3 class="h5 fw-bold text-secondary mb-2">
                                    <?= htmlspecialchars($structure[$i]->getTitreSection()) ?>
                                </h3>
                                <p class="card-text text-break">
                                    <?= nl2br(htmlspecialchars($sections[$i]->getTexteContenu())) ?>
                                </p>
                            </div>
                            <?php if ($i < count($structure) - 1): ?>
                                <hr class="text-muted opacity-25">
                            <?php endif; ?>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Barre latérale (Droite) -->
        <div class="col-lg-4 order-first order-lg-last">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-light fw-bold py-3">
                    Contexte
                </div>
                <div class="card-body">
                    <small class="text-muted d-block mb-1">Question associée</small>
                    <a href="?controleur=question&action=afficherDetail&idQuestion=<?= $question->getId() ?>"
                       class="text-decoration-none fw-bold d-block mb-3">
                        <?= htmlspecialchars($question->getTitre()) ?>
                    </a>
                </div>

                <?php if ($estAdmin): ?>
                    <ul class="list-group list-group-flush border-top">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span class="text-muted">ID Proposition</span>
                            <span class="font-monospace small"><?= htmlspecialchars($proposition->getId()) ?></span>
                        </li>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>