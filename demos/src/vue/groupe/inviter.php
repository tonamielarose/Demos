<?php
/**
 * @var Groupe $groupe
 * @var Utilisateur[] $candidats
 * @var string[] $loginsInvites
 */

use App\Demos\Modele\DataObject\Groupe;
use App\Demos\Modele\DataObject\Utilisateur;

?>

<div class="container">
    <div class="d-flex w-100 justify-content-start align-items-center mb-3 gap-2 flex-wrap">
        <a href="?controleur=groupe&action=afficherDetail&idGroupe=<?= $groupe->getIdGroupe() ?>"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h2 class="card-title">Inviter des membres au groupe : <?= htmlspecialchars($groupe->getNomGroupe()) ?></h2>
            <p class="text-muted">Sélectionnez les utilisateurs que vous souhaitez inviter.</p>
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-2 align-items-center">
        <select class="form-select w-auto form-select-sm" id="typeFiltreInvitation">
            <option value="aucun" selected>Pas de filtre</option>
            <option value="sup">Âge &gt;</option>
            <option value="inf">Âge &lt;</option>
            <option value="egal">Âge =</option>
            <option value="intervalle">Compris entre</option>
        </select>
        <label id="labelAgeMinInvitation" class="form-label mb-0 small" for="ageMinInvitation"
            style="display:none;">Âge</label>
        <input type="number" min="0" max="150" class="form-control form-control-sm w-auto" id="ageMinInvitation"
            placeholder="Min" hidden>
        <span id="etSpanInvitation" class="mx-1 small" style="display:none;">et</span>
        <label id="labelAgeMaxInvitation" class="form-label mb-0 small" for="ageMaxInvitation"
            style="display:none;">Max</label>
        <input type="number" min="0" max="150" class="form-control form-control-sm w-auto" id="ageMaxInvitation"
            placeholder="Max" hidden>
    </div>

    <div id="contBoutonsFiltreInvitation" class="mb-2" style="display:none;">
        <button type="button" class="btn btn-outline-primary btn-sm" id="boutonAppliquerInvitation">Appliquer</button>
        <span id="messageIncoherenceInvitation" class="text-danger small ms-2" style="display:none;">Incohérence</span>
    </div>

    <div class="d-flex mb-3 gap-2">
        <input type="text" class="form-control" id="champRechercheInvitation"
            placeholder="Rechercher un utilisateur (Nom, Prénom)...">
        <button type="button" class="btn btn-outline-secondary btn-sm" id="boutonToutCocherInvitation"
            style="display: none;">Tout
            cocher / décocher
        </button>
    </div>

    <div class="list-group shadow-sm" id="listeUtilisateursInvitation">
        <div id="msgAucunResultatInvitation" class="text-center text-muted small p-2" style="display:none;">Aucun
            utilisateur ne correspond à vos filtres.
        </div>
        <?php foreach ($candidats as $utilisateur): ?>
            <?php
            $estInvite = in_array($utilisateur->getLogin(), $loginsInvites);
            $dateNaissance = $utilisateur->getDateNaissance()->format('Y-m-d');
            ?>
            <div class="list-group-item d-flex align-items-center justify-content-between form-check mb-0"
                data-date-naissance="<?= htmlspecialchars($dateNaissance) ?>">

                <input class="form-check-input d-none" type="checkbox" checked>

                <div class="flex-grow-1 ms-3">
                    <div class="form-check-label h6 mb-0">
                        <?= htmlspecialchars($utilisateur->getPrenom() . ' ' . $utilisateur->getNom()) ?>
                    </div>
                </div>

                <div>
                    <?php if ($estInvite): ?>
                        <button class="btn btn-outline-primary btn-sm disabled" disabled>
                            <i class="bi bi-envelope-check"></i> Invité
                        </button>
                    <?php else: ?>
                        <form method="post" action="?controleur=groupe&action=inviter">
                            <input type="hidden" name="idGroupe" value="<?= $groupe->getIdGroupe() ?>">
                            <input type="hidden" name="loginUtilisateur"
                                value="<?= htmlspecialchars($utilisateur->getLogin()) ?>">
                            <button type="submit" class="btn btn-primary btn-sm">
                                Inviter
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (empty($candidats)): ?>
            <div class="alert alert-info">Aucun utilisateur ne correspond à vos filtres.</div>
        <?php endif; ?>
    </div>
</div>

<script src="../ressources/js/filtresUtilisateursGeneral.js"></script>
<script src="../ressources/js/filtresUtilisateursInvitations.js"></script>