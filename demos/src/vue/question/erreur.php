<?php /** @var string $messageErreur */ ?>

<div class="alert alert-danger py-1 px-3 fw-semibold">
    <?php echo $messageErreur; ?>
</div>

<a href="?controleur=question&action=afficherListe">
    <button class="InputAddOn-field" type="button">Revenir à la liste des questions.</button>
</a>