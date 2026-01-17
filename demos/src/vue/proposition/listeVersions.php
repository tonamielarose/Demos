<?php

use App\Demos\Modele\DataObject\Proposition;


/**
 * @var Proposition $proposition ;
 * @var Proposition[] $propositions
 */
?>
<div class="d-flex w-100 justify-content-start align-items-center mb-3 gap-2 flex-wrap">
    <a class="btn btn-outline-secondary"
       href="?controleur=proposition&action=afficherDetail&idProposition=<?= rawurlencode($proposition->getId()) ?>">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="d-flex flex-wrap align-items-center justify-content-center mb-4">
    <h2 class="text-center m-0">Historique des propositions</h2>
</div>

<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4 w-100">
    <?php foreach ($propositions as $p) : ?>
        <div class="col">
            <div class="card h-100 shadow-sm border-0 bg-light">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title text-truncate-2 mb-3">
                        <a href="?controleur=proposition&action=afficherDetail&idProposition=<?= $p->getId() ?>"
                           class="text-decoration-none text-dark fw-bold stretched-link">
                            <?php if ($proposition->getId() === $p->getId()) : ?>
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                 <span class="badge bg-warning text-dark fs-6 rounded-pill">
                                    Version en place.
                                </span>
                                </div>
                            <?php endif; ?>
                            <h4>
                                <?= htmlspecialchars($p->getTitre()) ?>
                            </h4>
                            <h5>
                                <?= htmlspecialchars($p->getDateCreation()->format('d/m/Y')) ?>
                            </h5>

                        </a>
                    </h5>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
