<?php

use App\Demos\Modele\DataObject\Groupe;
use App\Demos\Modele\DataObject\Question;
use App\Demos\Modele\DataObject\StructureProposition;
use App\Demos\Modele\DataObject\Themes;
use App\Demos\Modele\DataObject\TypeVote;
use App\Demos\Modele\DataObject\Utilisateur;

/**
 * @var Question|null $question
 * @var TypeVote[] $typesVotes
 * @var Utilisateur[] $utilisateurs
 * @var StructureProposition[] $structure
 * @var string $loginOrga
 * @var Themes[] $themes
 * @var Themes[] $themesAssocies
 * @var bool $preRemplir
 * @var string $action
 * @var Groupe[] $groupes
 * @var string[] $loginsAuteurs
 * @var string[] $loginsVotants
 */

$titreFormulaire = $preRemplir ? "Modifier la question" : "Création de question";
$titreQuestion = ($preRemplir && $question) ? $question->getTitre() : "";
$texteQuestion = ($preRemplir && $question) ? $question->getTexte() : "";
$dateDebutEcriture = ($preRemplir && $question) ? $question->getDateDepartEcriture()->format('Y-m-d\TH:i') : "";
$dateDebutVote = ($preRemplir && $question) ? $question->getDateDepartVote()->format('Y-m-d\TH:i') : "";
$dateFinVote = ($preRemplir && $question) ? $question->getDateFinVote()->format('Y-m-d\TH:i') : "";
$typeVoteSelectionne = ($preRemplir && $question) ? $question->getTypeVote() : "";

?>

<form method="GET" action="" class="container-fluid p-0">
    <input type="hidden" name="controleur" value="question">
    <input type="hidden" name="action" value="<?= htmlspecialchars($action) ?>">
    <input type="hidden" name="loginOrganisateur" value="<?= rawurlencode($loginOrga) ?>">
    <?php if ($preRemplir && $question): ?>
        <input type="hidden" name="id" value="<?= rawurlencode($question->getId()) ?>">
    <?php endif; ?>

    <h2 class="fs-4 mb-4"><?= htmlspecialchars($titreFormulaire) ?></h2>

    <div class="row g-4 pb-5">
        <!-- Colonne de gauche : Détails de la question -->
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-light text-dark border-bottom">
                    <h5 class="mb-0">Détails de la question</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold" for="Titre">Titre</label>
                        <input class="form-control" type="text" placeholder="Titre de votre question." name="titre"
                            id="Titre" maxlength="128" value="<?= htmlspecialchars($titreQuestion) ?>" required />
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold" for="Texte">Description</label>
                        <textarea class="form-control" name="texte" id="Texte" maxlength="10000" rows="5"
                            placeholder="Description de votre question."
                            required><?= htmlspecialchars($texteQuestion) ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label small text-muted" for="dateDebutEcriture">Début Écriture</label>
                            <input type="datetime-local" class="form-control" name="dateDebutEcriture"
                                id="dateDebutEcriture" value="<?= htmlspecialchars($dateDebutEcriture) ?>" required />
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label small text-muted" for="dateDebutVote">Début Vote</label>
                            <input type="datetime-local" class="form-control" name="dateDebutVote" id="dateDebutVote"
                                value="<?= htmlspecialchars($dateDebutVote) ?>" required />
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label small text-muted" for="dateFinVote">Fin Vote</label>
                            <input type="datetime-local" class="form-control" name="dateFinVote" id="dateFinVote"
                                value="<?= htmlspecialchars($dateFinVote) ?>" required />
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold" for="TypeVote">Type de vote</label>
                        <select class="form-select" name="typeVote" id="TypeVote" required>
                            <?php foreach ($typesVotes as $typeVote): ?>
                                <option value="<?= $typeVote->getCodeType() ?>"
                                    <?= ($typeVoteSelectionne === $typeVote->getCodeType()) ? 'selected' : '' ?>>
                                    <?= $typeVote->getNomType() ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Confidentialité du classement</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="resultatLibre" id="resultatPublic"
                                    value="1" <?= (!$preRemplir || ($question && $question->getResultatLibre())) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="resultatPublic">
                                    <i class="bi bi-eye"></i> Public (Tout le monde voit le classement)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="resultatLibre" id="resultatPrive"
                                    value="0" <?= ($preRemplir && $question && !$question->getResultatLibre()) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="resultatPrive">
                                    <i class="bi bi-eye-slash"></i> Privé (Seul l'organisateur voit tout, les autres
                                    voient le gagnant)
                                </label>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="mb-3">
                        <label class="form-label fw-bold mb-2">Structure des propositions</label>
                        <div id="section-container">
                            <?php if (!$preRemplir || empty($structure)): ?>
                                <div class="input-group mb-2">
                                    <input type="text" class="form-control" name="sections[]" id="sections"
                                        placeholder="Titre de la section 1 (ex: Introduction)" required>
                                </div>
                            <?php else: ?>
                                <?php foreach ($structure as $section): ?>
                                    <div class="input-group mb-2">
                                        <input type="text" class="form-control" name="sections[]"
                                            value="<?= htmlspecialchars($section->getTitreSection()) ?>" required>
                                        <?php if ($section->getOrdre() > 1): ?>
                                            <button type="button" class="btn btn-outline-danger btn-sm"
                                                onclick="removeSection(this)">Supprimer
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        <button type="button" class="btn btn-outline-secondary btn-sm mt-2" id="add-section-btn">Ajouter
                            une section
                        </button>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold mb-2">Thèmes</label>
                        <div id="themes-container">
                            <?php if (!$preRemplir || empty($themesAssocies)): ?>
                                <div class="input-group mb-2">
                                    <select class="form-select" name="themes[]" id="themes" required>
                                        <option value="">Choisir un thème...</option>
                                        <?php foreach ($themes as $theme): ?>
                                            <option value="<?= htmlspecialchars($theme->getNomTheme()) ?>">
                                                <?= htmlspecialchars($theme->getNomTheme()) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="button" class="btn btn-outline-danger btn-sm btn-remove-theme">Supprimer
                                    </button>
                                </div>
                            <?php else: ?>
                                <?php foreach ($themesAssocies as $index => $assoc): ?>
                                    <div class="input-group mb-2">
                                        <select class="form-select" name="themes[]" required>
                                            <option value="">Choisir un thème...</option>
                                            <?php foreach ($themes as $theme): ?>
                                                <?php
                                                $nomTheme = $theme->getNomTheme();
                                                $selected = ($nomTheme === $assoc->getTheme()->getNomTheme()) ? 'selected' : '';
                                                ?>
                                                <option value="<?= htmlspecialchars($nomTheme) ?>" <?= $selected ?>>
                                                    <?= htmlspecialchars($nomTheme) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <?php if ($index > 0): ?>
                                            <button type="button" class="btn btn-outline-danger btn-sm btn-remove-theme">Supprimer
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        <button type="button" class="btn btn-outline-secondary btn-sm mt-2" id="add-theme-btn">Ajouter
                            un thème
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Colonne de droite : Participants -->
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-light text-dark border-bottom">
                    <h5 class="mb-0">Participants</h5>
                </div>
                <div class="card-body">
                    <!-- Sélection Auteurs -->
                    <div class="mb-4">
                        <label class="form-label fw-bold mb-2">Sélectionner les auteurs</label>
                        <!-- Filtre Auteurs -->
                        <div class="d-flex flex-wrap gap-2 mb-2 align-items-center">
                            <select class="form-select w-auto form-select-sm" id="typeFiltreAge">
                                <option value="aucun" selected>Pas de filtre</option>
                                <option value="sup">Âge &gt;</option>
                                <option value="inf">Âge &lt;</option>
                                <option value="egal">Âge =</option>
                                <option value="intervalle">Compris entre</option>
                            </select>
                            <label id="labelAgeMin" class="form-label mb-0 small" for="ageMinFiltre"
                                style="display:none;">Âge</label>
                            <input type="number" min="0" max="150" class="form-control form-control-sm w-auto"
                                id="ageMinFiltre" placeholder="Min" hidden>
                            <span id="etSpan" class="mx-1 small" style="display:none;">et</span>
                            <label id="labelAgeMax" class="form-label mb-0 small" for="ageMaxFiltre"
                                style="display:none;">Max</label>
                            <input type="number" min="0" max="150" class="form-control form-control-sm w-auto"
                                id="ageMaxFiltre" placeholder="Max" hidden>
                        </div>
                        <div id="contBoutonsFiltreAge" class="mb-2" style="display:none;">
                            <button type="button" class="btn btn-outline-primary btn-sm"
                                id="boutonAppliquerFiltre">Appliquer
                            </button>
                            <span id="messageIncoherenceFiltres" class="text-danger small ms-2"
                                style="display:none;">Incohérence</span>
                        </div>

                        <!-- Filtre Groupes Auteurs -->
                        <div class="mb-2">
                            <button class="btn btn-sm btn-outline-secondary w-100 text-start" type="button"
                                data-bs-toggle="collapse" data-bs-target="#filtreGroupeAuteurs" aria-expanded="false">
                                <i class="bi bi-people"></i> Filtrer par groupe
                            </button>
                            <div class="collapse mt-2 p-2 border rounded bg-white" id="filtreGroupeAuteurs">
                                <input type="text" class="form-control form-control-sm mb-2" id="rechercheGroupeAuteur"
                                    placeholder="Rechercher un groupe...">
                                <div class="overflow-auto" style="max-height: 150px;" id="listeGroupesAuteurs">
                                    <?php foreach ($groupes as $grp): ?>
                                        <div class="form-check form-check-sm">
                                            <input class="form-check-input filtre-groupe-auteur" type="checkbox"
                                                value="<?= $grp->getIdGroupe() ?>"
                                                id="grp-auteur-<?= $grp->getIdGroupe() ?>">
                                            <label class="form-check-label small"
                                                for="grp-auteur-<?= $grp->getIdGroupe() ?>">
                                                <?= htmlspecialchars($grp->getNomGroupe()) ?>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                        <input type="text" class="form-control form-control-sm mb-2" id="champRechercheAuteur"
                            placeholder="Rechercher par nom...">
                        <button type="button" class="btn btn-outline-secondary btn-sm mb-2 w-100"
                            id="boutonToutCocherAuteurs">Tout cocher / décocher
                        </button>

                        <div class="border p-2 rounded bg-light" style="max-height: 200px; overflow-y: auto;"
                            id="listeAuteurs">
                            <div id="msgAucunResultatAuteurs" class="text-center text-muted small p-2"
                                style="display:none;">Aucun auteur ne correspond à vos filtres.
                            </div>
                            <?php foreach ($utilisateurs as $user): ?>
                                <?php if ($user->getLogin() === $loginOrga)
                                    continue; ?>
                                <?php
                                $displayAuteur = $user->getNom() . ' ' . $user->getPrenom();
                                $dateNaissance = $user->getDateNaissance()->format('Y-m-d');
                                $checked = ($preRemplir && $question && in_array($user->getLogin(), $loginsAuteurs)) ? 'checked' : '';
                                $userGroupes = implode(',', $groupesParUtilisateur[$user->getLogin()] ?? []);
                                ?>
                                <div class="form-check form-check-sm"
                                    data-date-naissance="<?= htmlspecialchars($dateNaissance) ?>"
                                    data-groupes="<?= htmlspecialchars($userGroupes) ?>">
                                    <input class="form-check-input auteur-checkbox" type="checkbox"
                                        id="auteur-<?= htmlspecialchars($user->getLogin()) ?>" name="auteurs[]"
                                        value="<?= htmlspecialchars($user->getLogin()) ?>" <?= $checked ?>>
                                    <label class="form-check-label small"
                                        for="auteur-<?= htmlspecialchars($user->getLogin()) ?>"><?= htmlspecialchars($displayAuteur) ?></label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Sélection Votants -->
                    <div class="mb-3">
                        <label class="form-label fw-bold mb-2">Sélectionner les votants</label>
                        <!-- Filtre Votants -->
                        <div class="d-flex flex-wrap gap-2 mb-2 align-items-center">
                            <select class="form-select w-auto form-select-sm" id="typeFiltreAgeVotants">
                                <option value="aucun" selected>Pas de filtre</option>
                                <option value="sup">Âge &gt;</option>
                                <option value="inf">Âge &lt;</option>
                                <option value="egal">Âge =</option>
                                <option value="intervalle">Compris entre</option>
                            </select>
                            <label id="labelAgeMinVotants" class="form-label mb-0 small" for="ageMinFiltreVotants"
                                style="display:none;">Âge</label>
                            <input type="number" min="0" max="150" class="form-control form-control-sm w-auto"
                                id="ageMinFiltreVotants" placeholder="Min" hidden>
                            <span id="etSpanVotants" class="mx-1 small" style="display:none;">et</span>
                            <label id="labelAgeMaxVotants" class="form-label mb-0 small" for="ageMaxFiltreVotants"
                                style="display:none;">Max</label>
                            <input type="number" min="0" max="150" class="form-control form-control-sm w-auto"
                                id="ageMaxFiltreVotants" placeholder="Max" hidden>
                        </div>
                        <div id="contBoutonsFiltreAgeVotants" class="mb-2" style="display:none;">
                            <button type="button" class="btn btn-outline-primary btn-sm"
                                id="boutonAppliquerFiltreVotants">Appliquer
                            </button>
                            <span id="messageIncoherenceFiltresVotants" class="text-danger small ms-2"
                                style="display:none;">Incohérence</span>
                        </div>

                        <!-- Filtre Groupes Votants -->
                        <div class="mb-2">
                            <button class="btn btn-sm btn-outline-secondary w-100 text-start" type="button"
                                data-bs-toggle="collapse" data-bs-target="#filtreGroupeVotants" aria-expanded="false">
                                <i class="bi bi-people"></i> Filtrer par groupe
                            </button>
                            <div class="collapse mt-2 p-2 border rounded bg-white" id="filtreGroupeVotants">
                                <input type="text" class="form-control form-control-sm mb-2" id="rechercheGroupeVotant"
                                    placeholder="Rechercher un groupe...">
                                <div class="overflow-auto" style="max-height: 150px;" id="listeGroupesVotants">
                                    <?php foreach ($groupes as $grp): ?>
                                        <div class="form-check form-check-sm">
                                            <input class="form-check-input filtre-groupe-votant" type="checkbox"
                                                value="<?= $grp->getIdGroupe() ?>"
                                                id="grp-votant-<?= $grp->getIdGroupe() ?>">
                                            <label class="form-check-label small"
                                                for="grp-votant-<?= $grp->getIdGroupe() ?>">
                                                <?= htmlspecialchars($grp->getNomGroupe()) ?>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                        <input type="text" class="form-control form-control-sm mb-2" id="champRechercheVotants"
                            placeholder="Rechercher par nom...">
                        <button type="button" class="btn btn-outline-secondary btn-sm mb-2 w-100"
                            id="boutonToutCocherVotants">Tout cocher / décocher
                        </button>

                        <div class="border p-2 rounded bg-light" style="max-height: 200px; overflow-y: auto;"
                            id="listeVotants">
                            <div id="msgAucunResultatVotants" class="text-center text-muted small p-2"
                                style="display:none;">Aucun votant ne correspond à vos filtres.
                            </div>
                            <?php foreach ($utilisateurs as $user): ?>
                                <?php if ($user->getLogin() === $loginOrga)
                                    continue; ?>
                                <?php
                                $displayVotant = $user->getNom() . ' ' . $user->getPrenom();
                                $dateNaissance = $user->getDateNaissance()->format('Y-m-d');
                                $checked = ($preRemplir && $question && in_array($user->getLogin(), $loginsVotants)) ? 'checked' : '';
                                $userGroupes = implode(',', $groupesParUtilisateur[$user->getLogin()] ?? []);
                                ?>
                                <div class="form-check form-check-sm"
                                    data-date-naissance="<?= htmlspecialchars($dateNaissance) ?>"
                                    data-groupes="<?= htmlspecialchars($userGroupes) ?>">
                                    <input class="form-check-input votant-checkbox" type="checkbox"
                                        id="votant-<?= htmlspecialchars($user->getLogin()) ?>" name="votants[]"
                                        value="<?= htmlspecialchars($user->getLogin()) ?>" <?= $checked ?>>
                                    <label class="form-check-label small"
                                        for="votant-<?= htmlspecialchars($user->getLogin()) ?>"><?= htmlspecialchars($displayVotant) ?></label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Boutons -->
    <div class="fixed-bottom bg-white border-top p-3 d-flex gap-2 justify-content-center justify-content-md-start"
        style="z-index: 1050; position: sticky; bottom: 0;">
        <a href="?controleur=question&action=afficherListe"
            class="btn btn-outline-secondary px-4">Annuler</a>
        <input class="btn btn-primary px-4" type="submit"
            value="<?= $preRemplir ? 'Modifier' : 'Créer' ?> la question" />
    </div>
</form>
<script src="../ressources/js/filtresUtilisateursGeneral.js"></script>
<script src="../ressources/js/filtresUtilisateursQuestions.js"></script>