<?php
/**
 * @var Proposition[] $propositions
 * @var Question $question
 * @var bool|null $estRestreint
 */

use App\Demos\Modele\DataObject\Proposition;
use App\Demos\Modele\DataObject\Question;

$titre = isset($estRestreint) && $estRestreint ? "Vainqueur du vote :" : "Classement : " . htmlspecialchars($question->getTitre());
$justifyClass = isset($estRestreint) && $estRestreint ? "justify-content-center" : "";
?>

<div class="d-flex w-100 justify-content-start align-items-center mb-3 gap-2 flex-wrap">
    <a class="btn btn-outline-secondary"
        href="?controleur=question&action=afficherDetail&idQuestion=<?= rawurlencode($question->getId()) ?>">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="d-flex flex-wrap align-items-center justify-content-center mb-4">
    <h2 class="text-center m-0"><?= $titre ?></h2>
</div>


<?php if (empty($propositions)): ?>
    <div class="alert alert-secondary text-center border-0 bg-light text-muted" role="alert">
        <h5 class="alert-heading fw-bold">Aucun résultat !</h5>
        <p class="mb-0">Il n'y a pas de propositions à classer.</p>
    </div>
<?php else: ?>
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4 w-100 <?= $justifyClass ?>">
        <?php foreach ($propositions as $proposition):
            $position = $proposition->getPosition();
            $badgeClass = 'bg-secondary';
            $rankText = $position . 'ème';

            if ($position == 1) {
                $badgeClass = 'bg-warning text-dark'; 
                $rankText = '1er 🏆';
            } elseif ($position == 2) {
                $badgeClass = 'bg-secondary bg-opacity-75'; 
                $rankText = '2ème 🥈';
            } elseif ($position == 3) {
                $badgeClass = 'bg-danger bg-opacity-75'; 
                $rankText = '3ème 🥉';
            }
            ?>
            <div class="col">
                <div class="card h-100 shadow-sm border-0 bg-light card-hover-effect">
                    <div class="card-body d-flex flex-column position-relative">

                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge <?= $badgeClass ?> fs-6 rounded-pill">
                                <?= $rankText ?>
                            </span>
                        </div>

                        <h5 class="card-title text-truncate-2 mb-3">
                            <a href="?controleur=proposition&action=afficherDetail&idProposition=<?= $proposition->getId() ?>"
                                target="_blank" class="text-decoration-none text-dark stretched-link">
                                <?= htmlspecialchars($proposition->getTitre()) ?>
                                <i class="bi bi-box-arrow-up-right ms-1" style="font-size: 0.8em;"></i>
                            </a>
                        </h5>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>