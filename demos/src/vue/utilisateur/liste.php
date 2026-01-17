<?php

use App\Demos\Modele\DataObject\Utilisateur;

/** @var Utilisateur[] $utilisateurs */
?>

<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Utilisateurs</h2>
        <a class="btn btn-primary" href="?controleur=utilisateur&action=afficherFormulaireCreation">
            <i class="bi bi-person-plus"></i> Créer un utilisateur
        </a>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4 w-100">
        <?php foreach ($utilisateurs as $utilisateur) : ?>
            <div class="col">
                <div class="card h-100 shadow-sm border-0 bg-light">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-truncate mb-1">
                            <?= htmlspecialchars($utilisateur->getLogin()) ?>
                        </h5>
                        <p class="card-text text-muted small mb-3">
                            <?= htmlspecialchars($utilisateur->getPrenom() . ' ' . $utilisateur->getNom()) ?>
                        </p>

                        <div class="mt-auto d-flex justify-content-between align-items-center pt-3 border-top">
                            <a href="?controleur=utilisateur&action=afficherDetail&login=<?= rawurlencode($utilisateur->getLogin()) ?>"
                               class="btn btn-sm btn-outline-primary stretched-link position-relative" style="z-index: 1;">
                                Voir profil
                            </a>
                            
                            <a href="?controleur=utilisateur&action=supprimer&login=<?= rawurlencode($utilisateur->getLogin()) ?>"
                               class="btn btn-sm btn-outline-danger position-relative" style="z-index: 2;"
                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?');">
                                <i class="bi bi-trash"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
