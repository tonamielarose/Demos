<?php

use App\Demos\Lib\ConnexionUtilisateur;
use App\Demos\Modele\DataObject\Groupe;
use App\Demos\Modele\DataObject\Utilisateur;

/**
 * @var Groupe $groupe
 * @var Utilisateur[] $membres
 * @var bool $estMembre
 * @var bool $estAdmin
 */
?>

<div class="d-flex w-100 justify-content-start align-items-center mb-3 gap-2 flex-wrap">
    <a href="?controleur=groupe&action=afficherListe" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card shadow-sm border-0 mb-4 w-100">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="mb-0">
                <?= htmlspecialchars($groupe->getNomGroupe()) ?>
            </h2>
            <?php if ($groupe->estOuvert()): ?>
                <span class="badge bg-success fs-6">Ouvert</span>
            <?php else: ?>
                <span class="badge bg-secondary fs-6">Fermé</span>
            <?php endif; ?>
        </div>
        <p class="text-muted mt-2">Chef du groupe : <strong>
                <?php
                if (isset($chef) && $chef instanceof Utilisateur) {
                    echo htmlspecialchars($chef->getPrenom() . ' ' . $chef->getNom());
                } else {
                    echo htmlspecialchars($groupe->getChef()->getLogin());
                }
                ?>
            </strong></p>

        <?php if ($groupe->getDescription()): ?>
            <p class="mt-3"><?= nl2br(htmlspecialchars($groupe->getDescription())) ?></p>
        <?php endif; ?>

        <?php if ($estMembre || $estAdmin): ?>
            <div class="mt-3 d-flex gap-2">
                <?php if ($groupe->getChef()->getLogin() === ConnexionUtilisateur::getLoginUtilisateurConnecte()): ?>
                    <a href="?controleur=groupe&action=afficherFormulaireInvitation&idGroupe=<?= $groupe->getIdGroupe() ?>"
                        class="btn btn-info text-white">
                        <i class="bi bi-person-plus"></i> Inviter
                    </a>
                    <a href="?controleur=groupe&action=afficherFormulaireModification&idGroupe=<?= $groupe->getIdGroupe() ?>"
                        class="btn btn-warning">
                        <i class="bi bi-pencil-square"></i> Modifier
                    </a>
                <?php endif; ?>

                <?php if ($estAdmin || $groupe->getChef()->getLogin() === ConnexionUtilisateur::getLoginUtilisateurConnecte()): ?>
                    <a href="?controleur=groupe&action=supprimer&idGroupe=<?= $groupe->getIdGroupe() ?>"
                        class="btn btn-danger"
                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer définitivement ce groupe ? Cela supprimera tous les membres et les données associées.');">
                        <i class="bi bi-trash"></i> Supprimer le groupe
                    </a>
                <?php endif; ?>

                <?php if ($estMembre && $groupe->getChef()->getLogin() !== ConnexionUtilisateur::getLoginUtilisateurConnecte()): ?>
                    <span class="text-success border border-success px-3 py-2 rounded me-2">
                        <i class="bi bi-check-circle-fill"></i> Membre
                    </span>
                    <a href="?controleur=groupe&action=quitter&idGroupe=<?= $groupe->getIdGroupe() ?>"
                        class="btn btn-outline-danger" onclick="return confirm('Voulez-vous vraiment quitter ce groupe ?');">
                        <i class="bi bi-box-arrow-right"></i> Quitter le groupe
                    </a>
                <?php endif; ?>
            </div>
        <?php elseif ($groupe->estOuvert()): ?>
            <div class="mt-3">
                <a href="?controleur=groupe&action=rejoindre&idGroupe=<?= $groupe->getIdGroupe() ?>"
                    class="btn btn-primary">
                    Rejoindre ce groupe
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<h3 class="mb-3">Membres (<?= count($membres) ?>)</h3>

<?php if (empty($membres)): ?>
    <p>Ce groupe n'a pas encore de membres.</p>
<?php else: ?>
    <div class="list-group shadow-sm w-100">
        <?php foreach ($membres as $membre): ?>
            <div class="list-group-item d-flex align-items-center">
                <div class="flex-grow-1">
                    <h6 class="mb-0">
                        <?= htmlspecialchars($membre->getPrenom() . ' ' . $membre->getNom()) ?>
                    </h6>
                </div>
                <?php if ($membre->getLogin() === $groupe->getChef()->getLogin()): ?>
                    <span class="badge bg-warning text-dark">Chef</span>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>