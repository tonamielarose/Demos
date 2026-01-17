<?php

use App\Demos\Modele\DataObject\Utilisateur;

/**@var Utilisateur $utilisateur
 * @var bool $estAdmin
 * */
?>
<div class="container-fluid p-0">
    <!-- Toolbar -->
    <div class="d-flex w-100 justify-content-start align-items-center mb-3 gap-2 flex-wrap">
        <?php if ($estAdmin): ?>
            <a class="btn btn-outline-secondary" href="?controleur=utilisateur&action=afficherListe">
                <i class="bi bi-arrow-left"></i> Retour
            </a>
        <?php endif; ?>

        <a href="?controleur=utilisateur&action=afficherFormulaireMiseAJour&login=<?= rawurlencode($utilisateur->getLogin()) ?>"
            class="btn btn-primary">
            Modifier le compte
        </a>
        <?php if ($estAdmin): ?>
            <a href="?controleur=utilisateur&action=supprimer&login=<?= rawurlencode($utilisateur->getLogin()) ?>"
                class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?');">
                Supprimer
            </a>
        <?php endif; ?>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-4">
                    <h1 class="card-title h2 mb-4 fw-bold">
                        <?= htmlspecialchars($utilisateur->getPrenom() . ' ' . $utilisateur->getNom()) ?>
                    </h1>

                    <div class="vstack gap-3 text-muted">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-envelope fs-5"></i>
                            <span><?= htmlspecialchars($utilisateur->getEmail()) ?></span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-person-badge fs-5"></i>
                            <span class="font-monospace"><?= htmlspecialchars($utilisateur->getLogin()) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 order-first order-lg-last">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-light fw-bold py-3">
                    Informations
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="text-muted">Date de naissance</span>
                        <span><?= htmlspecialchars($utilisateur->getDateNaissance()->format('d/m/Y')) ?></span>
                    </li>
                    <?php if ($estAdmin): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span class="text-muted">Statut</span>
                            <?php if ($utilisateur->isAdmin()): ?>
                                <span class="badge bg-success">Administrateur</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Utilisateur</span>
                            <?php endif; ?>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>