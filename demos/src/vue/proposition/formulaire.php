<?php

use App\Demos\Modele\DataObject\Groupe;
use App\Demos\Modele\DataObject\Proposition;
use App\Demos\Modele\DataObject\Section;
use App\Demos\Modele\DataObject\StructureProposition;
use App\Demos\Modele\DataObject\Utilisateur;

/**
 * @var string $titreFormulaire
 * @var string $action
 * @var string $loginAuteur
 * @var StructureProposition[] $structure
 * @var Section[]|null $sections
 * @var Proposition|null $proposition
 * @var Utilisateur[] $utilisateurs
 * @var Groupe[] $groupes
 * @var boolean $preRemplir
 * @var boolean $estAuteur
 * @var string[] $loginsCoAuteurs
 */

$titre = $proposition ? $proposition->getTitre() : "";

// Construction d'une map (tableau associatif) ID Structure -> Objet Section pour une recherche facile
$mapStructureSection = [];
if (!empty($sections)) {
    foreach ($sections as $sect) {
        $mapStructureSection[$sect->getStructure()->getId()] = $sect;
    }
}
?>

<form method="POST" action="<?= $action ?>" class="container-fluid p-0">
    <input type="hidden" name="loginAuteur" value="<?= rawurlencode($loginAuteur) ?>">
    <h2 class="fs-4 mb-4"><?= htmlspecialchars($titreFormulaire) ?></h2>

    <div class="row g-4 pb-5">

        <!-- Colonne de gauche -->
        <div class="col-lg">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-light text-dark border-bottom">
                    <h5 class="mb-0">Détails de la proposition</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold" for="Titre">Titre</label>
                        <input class="form-control" type="text" placeholder="Titre de votre proposition." name="titre"
                            id="Titre" maxlength="128" value="<?= htmlspecialchars($titre) ?>" required />
                    </div>

                    <?php foreach ($structure as $struct):
                        $structId = $struct->getId();
                        $valeur = "";
                        $nameKey = $structId; // Par défaut pour la création (utiliser l'ID de la structure)
                    
                        if (isset($mapStructureSection[$structId])) {
                            $section = $mapStructureSection[$structId];
                            $valeur = $section->getTexteContenu();
                            $nameKey = $section->getId(); // Utiliser l'ID de la section pour la mise à jour
                        }
                        ?>
                        <div class="mb-3">
                            <label class="form-label fw-bold"
                                for="contenu-<?= $nameKey ?>"><?= htmlspecialchars($struct->getTitreSection()) ?></label>
                            <textarea class="form-control" name="contenu[<?= $nameKey ?>]" id="contenu-<?= $nameKey ?>"
                                maxlength="10000" rows="5"
                                placeholder="Contenu de la section <?= htmlspecialchars($struct->getTitreSection()) ?>..."
                                required><?= htmlspecialchars($valeur) ?></textarea>
                        </div>
                    <?php endforeach; ?>

                </div>
            </div>
        </div>


        <!-- colonne de droite, apparait seulement à l'auteur principal -->
        <?php if (!isset($estAuteur) || $estAuteur): ?>
            <div class="col-lg-auto layout-fixed-right">
                <div class="card shadow-sm">
                    <div class="card-header bg-light text-dark border-bottom">
                        <h5 class="mb-0">Co-Auteurs</h5>
                    </div>
                    <div class="card-body">
                        <!-- Sélection Auteurs -->
                        <div>
                            <label class="form-label fw-bold mb-2">Sélectionner les co-auteurs</label>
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

                            <div class="border p-2 rounded bg-light author-list-scroll" id="listeAuteurs">
                                <div id="msgAucunResultatAuteurs" class="text-center text-muted small p-2"
                                    style="display:none;">Aucun auteur ne correspond à vos filtres.
                                </div>
                                <?php foreach ($utilisateurs as $user): ?>
                                    <?php if ($user->getLogin() === $loginAuteur)
                                        continue; ?>
                                    <?php
                                    $displayAuteur = $user->getNom() . ' ' . $user->getPrenom();
                                    $dateNaissance = $user->getDateNaissance()->format('Y-m-d');
                                    $dossier = $proposition?->getDossier();
                                    $checked = ($preRemplir && $dossier && in_array($user->getLogin(), $loginsCoAuteurs)) ? 'checked' : '';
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
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>



    <!-- Actions en bas de page -->
    <div class="fixed-bottom bg-white border-top p-3" style="z-index: 1050; position: sticky; bottom: 0;">
        <div class="row justify-content-center">
            <div class="col-lg-8 d-flex gap-2">
                <?php
                // Déterminer le lien d'annulation
                $cancelLink = "javascript:history.back()";
                if (isset($proposition)) {
                    $cancelLink = "?controleur=proposition&action=afficherDetail&idProposition=" . rawurlencode($proposition->getId());
                } elseif (isset($_GET['idQuestion'])) {
                    $cancelLink = "?controleur=proposition&action=afficherListe&idQuestion=" . rawurlencode($_GET['idQuestion']);
                }
                ?>
                <a href="<?= $cancelLink ?>" class="btn btn-outline-secondary px-4">Annuler</a>
                <input class="btn btn-primary px-4" type="submit"
                    value="<?= $proposition ? 'Modifier' : 'Créer' ?> la proposition" />
            </div>
        </div>
    </div>
</form>
<script src="../ressources/js/filtresUtilisateursGeneral.js"></script>
<script src="../ressources/js/filtresUtilisateursQuestions.js"></script>