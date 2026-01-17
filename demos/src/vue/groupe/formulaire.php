<?php
/**
 * @var string $action
 * @var Groupe $groupe
 */

use App\Demos\Modele\DataObject\Groupe;

?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h2 class="card-title text-center mb-4">
                    <?= $action === 'metAJour' ? 'Modifier le groupe' : 'Créer un groupe' ?></h2>

                <form action="?" method="get">
                    <input type="hidden" name="controleur" value="groupe">
                    <input type="hidden" name="action" value="<?= $action ?>">

                    <?php if ($action === 'metAJour' && isset($groupe)): ?>
                        <input type="hidden" name="idGroupe" value="<?= $groupe->getIdGroupe() ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label for="nomGroupe" class="form-label">Nom du groupe</label>
                        <input type="text" class="form-control" id="nomGroupe" name="nomGroupe"
                               value="<?= isset($groupe) ? htmlspecialchars($groupe->getNomGroupe()) : '' ?>" required
                               autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description"
                                  rows="3"><?= isset($groupe) ? htmlspecialchars($groupe->getDescription() ?? '') : '' ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Visibilité du groupe</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="estOuvert" id="groupeOuvert"
                                       value="1" <?= (!isset($groupe) || $groupe->estOuvert()) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="groupeOuvert">
                                    <i class="bi bi-unlock"></i> Ouvert
                                    <div class="form-text text-muted small">Tout le monde peut rejoindre.</div>
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="estOuvert" id="groupeFerme" value="0"
                                        <?= (isset($groupe) && !$groupe->estOuvert()) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="groupeFerme">
                                    <i class="bi bi-lock"></i> Fermé
                                    <div class="form-text text-muted small">Sur invitation seulement (invitation non
                                        implémentée).
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit"
                                class="btn btn-primary"><?= $action === 'metAJour' ? 'Mettre à jour' : 'Créer le groupe' ?></button>
                        <a href="?controleur=groupe&action=<?= $action === 'metAJour' ? 'afficherDetail&idGroupe=' . $groupe->getIdGroupe() : 'afficherListe' ?>"
                           class="btn btn-outline-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>