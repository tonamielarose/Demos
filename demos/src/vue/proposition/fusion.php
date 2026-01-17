<?php

use App\Demos\Modele\DataObject\Proposition;
use App\Demos\Modele\DataObject\Section;
use App\Demos\Modele\DataObject\StructureProposition;

/**
 * @var Proposition $propositionFille
 * @var Proposition $propositionMere
 * @var StructureProposition[] $structure
 * @var string $idQuestion
 * @var Section[] $sectionsMere
 * @var Section[] $sectionsFille
 */

$titreFille = $propositionFille->getTitre();
$titreMere = $propositionMere->getTitre();

$action = "?controleur=proposition&action=mettreAJour&idProposition=" . rawurlencode($propositionMere->getId()) . "&idQuestion=" . rawurlencode($idQuestion);

?>

<div class="container-fluid p-0">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Fusionner la proposition</h1>
        <a href="?controleur=proposition&action=afficherDetail&idProposition=<?= rawurlencode($propositionFille->getId()) ?>"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Annuler
        </a>
    </div>

    <div class="alert alert-info" role="alert">
        <i class="bi bi-info-circle-fill me-2"></i>
        Vous fusionnez votre version (gauche) avec la version actuellement en place (droite). Modifiez la colonne de
        gauche pour intégrer les changements souhaités, puis validez.
    </div>

    <form method="POST" action="<?= $action ?>">
        <input type="hidden" name="loginAuteur" value="<?= htmlspecialchars($propositionFille->getAuteur()->getLogin()) ?>">

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Titre de la proposition</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <label for="titre" class="form-label fw-bold">Votre titre (modifiable)</label>
                        <input type="text" class="form-control" id="titre" name="titre"
                            value="<?= htmlspecialchars($titreFille) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-muted">Titre actuel (référence)</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($titreMere) ?>" readonly
                            disabled>
                    </div>
                </div>
            </div>
        </div>

        <?php
        foreach ($sectionsFille as $i => $secFille):
            $secMere = $sectionsMere[$i] ?? null;
            $contenuFille = $secFille->getTexteContenu();
            $contenuMere = $secMere ? $secMere->getTexteContenu() : "";

            $differs = $secMere && !$secFille->equals($secMere);

            $titreSection = "Section";
            foreach ($structure as $s) {
                if ($s->getId() == $secFille->getStructure()->getId()) {
                    $titreSection = $s->getTitreSection();
                    break;
                }
            }
            ?>

            <div class="card shadow mb-4 <?= $differs ? 'border-warning' : '' ?>"
                style="<?= $differs ? 'border-width: 2px;' : '' ?>">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary"><?= htmlspecialchars($titreSection) ?></h6>
                    <?php if ($differs): ?>
                        <span class="badge bg-warning text-dark">Différence détectée</span>
                    <?php else: ?>
                        <span class="badge bg-secondary">Identique</span>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Votre version</label>
                            <textarea class="form-control" name="contenu[<?= $secFille->getId() ?>]" rows="8"
                                required><?= htmlspecialchars($contenuFille) ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted">Version en place</label>
                            <textarea class="form-control bg-light" rows="8" readonly
                                disabled><?= htmlspecialchars($contenuMere) ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="fixed-bottom bg-white border-top p-3" style="z-index: 1050; position: sticky; bottom: 0;">
            <div class="row justify-content-center">
                <div class="col-lg-8 d-flex gap-2 justify-content-end">
                    <a href="?controleur=proposition&action=afficherDetail&idProposition=<?= rawurlencode($propositionFille->getId()) ?>"
                        class="btn btn-outline-secondary px-4">Annuler</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-check-circle me-2"></i>Valider la fusion
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
