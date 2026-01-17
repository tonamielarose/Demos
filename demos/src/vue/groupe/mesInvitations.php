<?php
/**
 * @var Groupe[] $groupes
 */

use App\Demos\Modele\DataObject\Groupe;

?>

<div class="w-100">
    <div class="d-flex w-100 justify-content-start align-items-center mb-3 gap-2 flex-wrap">
        <a href="?controleur=groupe&action=afficherListe" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    <div class="d-flex flex-wrap align-items-center justify-content-center mb-4">
        <h2 class="text-center m-0">Mes invitations</h2>
    </div>

    <?php if (empty($groupes)): ?>
        <div class="alert alert-info text-center" role="alert">
            <h4 class="alert-heading"><i class="bi bi-envelope-open"></i> Aucune invitation</h4>
            <p class="mb-0">Vous n'avez aucune invitation en attente pour le moment.</p>
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
            <?php foreach ($groupes as $groupe): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm border-0 bg-light">
                        <div class="card-body d-flex flex-column">
                            <div class="mb-3">
                                <h5 class="card-title text-truncate" title="<?= htmlspecialchars($groupe->getNomGroupe()) ?>">
                                    <?= htmlspecialchars($groupe->getNomGroupe()) ?>
                                </h5>
                                <h6 class="card-subtitle mb-2 text-muted">
                                    Invité par <span
                                        class="fw-bold"><?= htmlspecialchars($nomsChefs[$groupe->getChef()->getLogin()] ?? $groupe->getChef()->getLogin()) ?></span>
                                </h6>
                                <?php if ($groupe->getDescription()): ?>
                                    <p class="card-text text-muted small text-truncate-3">
                                        <?= nl2br(htmlspecialchars($groupe->getDescription())) ?>
                                    </p>
                                <?php endif; ?>
                            </div>

                            <div class="mt-auto d-flex gap-2">
                                <a href="?controleur=groupe&action=accepterInvitation&idGroupe=<?= $groupe->getIdGroupe() ?>"
                                    class="btn btn-success flex-grow-1">
                                    <i class="bi bi-check-lg"></i> Accepter
                                </a>
                                <a href="?controleur=groupe&action=refuserInvitation&idGroupe=<?= $groupe->getIdGroupe() ?>"
                                    class="btn btn-outline-danger"
                                    onclick="return confirm('Voulez-vous vraiment refuser l\'invitation pour le groupe &quot;<?= htmlspecialchars($groupe->getNomGroupe()) ?>&quot; ?');">
                                    <i class="bi bi-x-lg"></i> Refuser
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>