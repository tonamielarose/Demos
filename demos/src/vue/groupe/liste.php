<?php

use App\Demos\Modele\DataObject\Groupe;

/**
 * @var Groupe[] $groupes
 * @var array $estMembre
 */
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3 w-100">
    <h2 class="mb-0">Groupes</h2>
    <div class="col-md-8 text-center text-md-end">
        <div class="d-flex justify-content-center justify-content-md-end gap-3">
            <a href="?controleur=groupe&action=afficherMesInvitations"
                class="btn btn-outline-primary position-relative">
                <i class="bi bi-envelope"></i> Mes Invitations
                <?php if (isset($nbInvitations) && $nbInvitations > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        <?= $nbInvitations ?>
                        <span class="visually-hidden">invitations en attente</span>
                    </span>
                <?php endif; ?>
            </a>
            <a href="?controleur=groupe&action=afficherFormulaireCreation" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Créer un groupe
            </a>
        </div>
    </div>
</div>

<?php if (empty($groupes)): ?>
    <div class="alert alert-info text-center" role="alert">
        <h5 class="alert-heading">Aucun groupe !</h5>
        <p class="mb-0">Il n'y a actuellement aucun groupe. Pourquoi ne pas en créer un ?</p>
    </div>
<?php else: ?>

    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title"><i class="bi bi-funnel"></i> Recherche</h5>
            <div class="row g-3">
                <div class="col-12 col-md">
                    <input type="text" id="rechercheGroupe" class="form-control"
                        placeholder="Rechercher un groupe ou un chef...">
                </div>
                <div class="col-12 col-md-auto">
                    <div class="dropdown">
                        <button class="btn btn-secondary dropdown-toggle w-100" type="button" id="dropdownStatut"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            Filtrer par statut
                        </button>
                        <ul class="dropdown-menu p-3 shadow" aria-labelledby="dropdownStatut" style="min-width: 260px;">
                            <li class="form-check">
                                <input class="form-check-input" type="radio" name="filtreStatut" id="statutTous"
                                    value="tous" checked>
                                <label class="form-check-label" for="statutTous">
                                    Tous
                                </label>
                            </li>
                            <li class="form-check">
                                <input class="form-check-input" type="radio" name="filtreStatut" id="statutOuvert"
                                    value="ouvert">
                                <label class="form-check-label" for="statutOuvert">
                                    Ouverts uniquement
                                </label>
                            </li>
                            <li class="form-check">
                                <input class="form-check-input" type="radio" name="filtreStatut" id="statutFerme"
                                    value="ferme">
                                <label class="form-check-label" for="statutFerme">
                                    Fermés uniquement
                                </label>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-12 col-md-auto">
                    <button id="reinitialiserFiltresGroupes" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-x-circle"></i> Réinitialiser
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4 w-100">
        <?php foreach ($groupes as $groupe): ?>
            <?php $nomChef = $nomsChefs[$groupe->getChef()->getLogin()] ?? $groupe->getChef()->getLogin(); ?>
            <div class="col groupe-card" data-nom-groupe="<?= htmlspecialchars($groupe->getNomGroupe()) ?>"
                data-chef="<?= htmlspecialchars($nomChef) ?>" data-est-ouvert="<?= $groupe->estOuvert() ? 'true' : 'false' ?>">
                <div class="card h-100 shadow-sm border-0 bg-light">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title text-truncate mb-0" title="<?= htmlspecialchars($groupe->getNomGroupe()) ?>">
                                <?= htmlspecialchars($groupe->getNomGroupe()) ?>
                            </h5>
                            <?php if ($groupe->estOuvert()): ?>
                                <span class="badge bg-success">Ouvert</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Fermé</span>
                            <?php endif; ?>
                        </div>

                        <p class="card-text text-muted mb-3">
                            <small>Chef : <?= htmlspecialchars($nomChef) ?></small>
                        </p>

                        <div class="d-flex gap-2 mt-auto">
                            <a href="?controleur=groupe&action=afficherDetail&idGroupe=<?= $groupe->getIdGroupe() ?>"
                                class="btn btn-sm btn-outline-primary flex-grow-1">
                                Voir détails
                            </a>

                            <?php if (!$estMembre[$groupe->getIdGroupe()] && $groupe->estOuvert()): ?>
                                <a href="?controleur=groupe&action=rejoindre&idGroupe=<?= $groupe->getIdGroupe() ?>"
                                    class="btn btn-sm btn-primary">
                                    Rejoindre
                                </a>
                            <?php elseif ($estMembre[$groupe->getIdGroupe()]): ?>
                                <button class="btn btn-sm btn-success" disabled>
                                    <i class="bi bi-check"></i> Membre
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div id="aucunResultatGroupe" class="alert alert-warning text-center mt-3" style="display: none;">
        <i class="bi bi-exclamation-triangle"></i> Aucun groupe ne correspond à votre recherche.
    </div>

    <script src="../ressources/js/filtreListeGroupes.js"></script>
<?php endif; ?>