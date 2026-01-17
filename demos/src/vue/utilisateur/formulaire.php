<?php

use App\Demos\Modele\DataObject\Utilisateur;

/**
 * @var ?Utilisateur $utilisateur
 * @var bool $estAdmin
 * @var string $action "creer" ou "mettreAJour"
 * @var string $titreFormulaire
 */

$isUpdate = $action === 'mettreAJour';
$login = $utilisateur ? $utilisateur->getLogin() : '';
$email = $utilisateur ? $utilisateur->getEmail() : '';
$nom = $utilisateur ? $utilisateur->getNom() : '';
$prenom = $utilisateur ? $utilisateur->getPrenom() : '';
$dateNaissance = $utilisateur ? $utilisateur->getDateNaissance()->format('Y-m-d') : '';
$isAdmin = $utilisateur ? $utilisateur->isAdmin() : false;

?>

<div class="container-fluid p-0">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4 p-md-5">
                <h2 class="card-title fs-3 fw-bold mb-4 border-bottom pb-3"><?= htmlspecialchars($titreFormulaire) ?>
                </h2>

                <form method="get" action="">
                    <input type="hidden" name="controleur" value="utilisateur">
                    <input type="hidden" name="action" value="<?= htmlspecialchars($action) ?>">

                    <div class="row g-4">
                        <div class="col-lg-6">
                            <div class="mb-4">
                                <label class="form-label fw-bold" for="login_id">Login</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input class="form-control" type="text" placeholder="Identifiant (Login)"
                                        name="login" id="login_id" value="<?= htmlspecialchars($login) ?>" <?= $isUpdate ? 'readonly' : 'required' ?> maxlength="50" />
                                </div>
                                <?php if ($isUpdate): ?>
                                    <div class="form-text mt-1"><i class="bi bi-info-circle"></i> Le login ne peut pas être
                                        modifié.</div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold" for="email_id">Adresse Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input class="form-control" type="email" placeholder="john.doe@exemple.com"
                                        name="email" id="email_id" value="<?= htmlspecialchars($email) ?>" required
                                        maxlength="256" />
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold" for="date_id">Date de Naissance</label>
                                <input class="form-control" type="date" name="dateNaissance" id="date_id"
                                    value="<?= htmlspecialchars($dateNaissance) ?>" required />
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold" for="prenom_id">Prénom</label>
                                    <input class="form-control" type="text" placeholder="Votre prénom" name="prenom"
                                        id="prenom_id" value="<?= htmlspecialchars($prenom) ?>" required
                                        maxlength="256" />
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold" for="nom_id">Nom</label>
                                    <input class="form-control" type="text" placeholder="Votre nom" name="nom"
                                        id="nom_id" value="<?= htmlspecialchars($nom) ?>" required maxlength="256" />
                                </div>
                            </div>

                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold" for="mdp_id">Mot de passe</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                        <input class="form-control" type="password" name="mdp" id="mdp_id"
                                            value="<?= isset($mdp) ? htmlspecialchars($mdp) : '' ?>" required
                                            maxlength="256" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold" for="mdp2_id">Confirmation</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-check-lg"></i></span>
                                        <input class="form-control" type="password" name="mdp2" id="mdp2_id"
                                            value="<?= isset($mdp2) ? htmlspecialchars($mdp2) : '' ?>" required
                                            maxlength="256" />
                                    </div>
                                </div>
                            </div>

                            <?php if ($estAdmin): ?>
                                <div class="mb-4">
                                    <div
                                        class="form-check form-switch p-3 bg-light border rounded d-flex align-items-center gap-2">
                                        <input class="form-check-input ms-0" type="checkbox" name="estAdmin" id="estAdmin"
                                            <?= $isAdmin ? 'checked' : '' ?> style="width: 3em; height: 1.5em;">
                                        <label class="form-check-label fw-bold ms-2" for="estAdmin">
                                            Accorder les droits d'administrateur
                                        </label>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-3 mt-4 pt-3 border-top">
                        <a class="btn btn-outline-secondary px-4"
                            href="?controleur=utilisateur&action=afficherListe">Annuler</a>
                        <button class="btn btn-primary px-5 fw-bold" type="submit">
                            <i class="bi bi-save me-2"></i>
                            <?= $isUpdate ? 'Enregistrer les modifications' : 'Créer le compte' ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>