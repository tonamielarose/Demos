<?php
/**
 * @var array $propositions
 * @var int $idQuestion
 * @var Vote[]|null $votes
 * @var bool $estMiseAJour
 */

use App\Demos\Modele\DataObject\Vote;

$mentions = [
    6 => 'Excellent',
    5 => 'Très Bien',
    4 => 'Bien',
    3 => 'Assez Bien',
    2 => 'Passable',
    1 => 'Insuffisant',
    0 => 'À Rejeter'
];

$action = $estMiseAJour ? 'mettreAJour' : 'creer';
$texteBouton = $estMiseAJour ? 'Mettre à jour' : 'Envoyer';
?>

<form action="?controleur=bulletin&action=<?= $action ?>" method="POST">

    <?php foreach ($propositions as $proposition): ?>
        <div class="vote-item d-flex align-items-center justify-content-between mb-3 p-3 border rounded bg-white">
            <div class="d-flex align-items-center">
                <h2 class="mb-0 fs-5 fw-bold me-3">
                    <a href="?controleur=proposition&action=afficherDetail&idProposition=<?= $proposition->getId() ?>"
                        target="_blank" class="text-decoration-none text-dark d-flex align-items-center gap-2"
                        title="Lire la proposition (nouvel onglet)">
                        <?= htmlspecialchars($proposition->getTitre()) ?>
                        <i class="bi bi-box-arrow-up-right fs-6 text-muted opacity-50"></i>
                    </a>
                </h2>
            </div>

            <div class="d-flex align-items-center">
                <label for="valeur-<?= $proposition->getId() ?>" class="vote-rank-label me-2">Mention</label>

                <select name="valeur[<?= $proposition->getId() ?>]" id="valeur-<?= $proposition->getId() ?>"
                    class="form-select vote-select" required>

                    <option value="0">-- Choisir --</option>

                    <?php foreach ($mentions as $valeur => $texte): ?>
                        <?php
                        $selected = '';
                        if ($estMiseAJour) {
                            $voteCorrespondant = array_filter($votes, fn($v) => (string) $v->getProposition()->getId() == (string) $proposition->getId() && (string) $v->getValeurVote() == (string) $valeur);
                            if (!empty($voteCorrespondant)) {
                                $selected = 'selected';
                            }
                        }
                        ?>
                        <option value="<?= htmlspecialchars($valeur) ?>" <?= $selected ?>>
                            <?= htmlspecialchars($texte) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

        </div>
    <?php endforeach; ?>

    <input type="hidden" name="idQuestion" value="<?= $idQuestion ?>">

    <div class="d-flex justify-content-between align-items-center mt-4">
        <input class="btn btn-primary vote-submit px-4 py-2" type="submit" value="<?= $texteBouton ?>" />

        <a class="btn btn-outline-secondary"
            href="?controleur=question&action=afficherDetail&idQuestion=<?= rawurlencode($idQuestion) ?>">
            Retour à la question
        </a>
    </div>

</form>