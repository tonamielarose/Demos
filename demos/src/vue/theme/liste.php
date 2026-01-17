<?php

use App\Demos\Modele\DataObject\Themes;

/** @var Themes[] $themes */
?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Gestion des Thèmes</h2>
        <!-- Formulaire d'ajout rapide -->
        <form class="d-flex gap-2" action="" method="get">
            <input type="hidden" name="controleur" value="theme">
            <input type="hidden" name="action" value="ajouter">
            <input type="text" name="nomTheme" class="form-control" placeholder="Nouveau thème..." required>
            <button type="submit" class="btn btn-primary text-nowrap">
                <i class="bi bi-plus-circle"></i> Ajouter
            </button>
        </form>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4 w-100">
        <?php foreach ($themes as $theme): ?>
            <div class="col">
                <div class="card h-100 shadow-sm border-0 bg-light">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 text-truncate">
                            <?= htmlspecialchars($theme->getNomTheme()) ?>
                        </h5>

                        <a href="?controleur=theme&action=supprimer&nomTheme=<?= rawurlencode($theme->getNomTheme()) ?>"
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer le thème &quot;<?= htmlspecialchars($theme->getNomTheme()) ?>&quot; ?');">
                            <i class="bi bi-trash"></i>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (empty($themes)): ?>
            <div class="col-12">
                <div class="alert alert-info">Aucun thème n'a été créé pour le moment.</div>
            </div>
        <?php endif; ?>
    </div>
</div>