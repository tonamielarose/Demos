<?php
/**
 * @var bool $estAdmin;
 * @var bool $estConnecte
 */
?>

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-3 fw-bold text-primary mb-3">Bienvenue sur Demos</h1>
        <p class="lead text-secondary">Sélectionnez une action pour continuer</p>
    </div>

    <div class="row justify-content-center g-4">

        <div class="col-12 col-sm-8 col-md-4 col-lg-3">
            <a href="?controleur=question&action=afficherListe"
                class="card text-decoration-none text-dark shadow-sm border-0 h-100 bg-light hover-scale">
                <div class="ratio ratio-1x1">
                    <div class="d-flex flex-column align-items-center justify-content-center p-3 text-center">
                        <img src="../ressources/img/discuter.png" alt="discuter" class="img-fluid mb-3 w-25">
                        <span class="h4 mb-0">Accéder aux questions</span>
                    </div>
                </div>
            </a>
        </div>

        <?php if (!$estConnecte): ?>
            <div class="col-12 col-sm-8 col-md-4 col-lg-3">
                <a href="?controleur=utilisateur&action=afficherFormulaireConnexion"
                    class="card text-decoration-none text-dark shadow-sm border-0 h-100 bg-light hover-scale">
                    <div class="ratio ratio-1x1">
                        <div class="d-flex flex-column align-items-center justify-content-center p-3 text-center">
                            <img src="../ressources/img/utilisateur.png" alt="utilisateur" class="img-fluid mb-3 w-25">
                            <span class="h4 mb-0">Créer un compte</span>
                            <span class="h4 mb-0">Se connecter</span>
                        </div>
                    </div>
                </a>
            </div>
        <?php else: ?>
            <div class="col-12 col-sm-8 col-md-4 col-lg-3">
                <a href="?controleur=groupe&action=afficherListe"
                    class="card text-decoration-none text-dark shadow-sm border-0 h-100 bg-light hover-scale position-relative">
                    <?php if (isset($nbInvitationsGlobale) && $nbInvitationsGlobale > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                            style="transform: translate(-50%, -50%) !important; margin-top: 10px; margin-right: 10px;">
                            <?= $nbInvitationsGlobale ?>
                            <span class="visually-hidden">invitations</span>
                        </span>
                    <?php endif; ?>
                    <div class="ratio ratio-1x1">
                        <div class="d-flex flex-column align-items-center justify-content-center p-3 text-center">
                            <img src="../ressources/img/editer.png" alt="groupes" class="img-fluid mb-3 w-25">
                            <span class="h4 mb-0">Voir les groupes</span>
                        </div>
                    </div>
                </a>
            </div>
        <?php endif; ?>

        <?php if ($estAdmin): ?>
            <div class="col-12 col-sm-8 col-md-4 col-lg-3">
                <a href="?controleur=utilisateur&action=afficherListe"
                    class="card text-decoration-none text-dark shadow-sm border-0 h-100 bg-light hover-scale">
                    <div class="ratio ratio-1x1">
                        <div class="d-flex flex-column align-items-center justify-content-center p-3 text-center">
                            <img src="../ressources/img/utilisateurs.png" alt="admin" class="img-fluid mb-3 w-25">
                            <span class="h4 mb-0">Gestion des comptes</span>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-12 col-sm-8 col-md-4 col-lg-3">
                <a href="?controleur=theme&action=afficherListe"
                    class="card text-decoration-none text-dark shadow-sm border-0 h-100 bg-light hover-scale">
                    <div class="ratio ratio-1x1">
                        <div class="d-flex flex-column align-items-center justify-content-center p-3 text-center">
                            <img src="../ressources/img/themes.png" alt="themes" class="img-fluid mb-3 w-25"
                                onerror="this.src='../ressources/img/editer.png'">
                            <span class="h4 mb-0">Gestion des Thèmes</span>
                        </div>
                    </div>
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>