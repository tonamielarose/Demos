<?php
/**
 * @var string $messageErreur
 * @var string $urlRetour
 */
?>

<div class="alert alert-danger py-1 px-3 fw-semibold">
    <?php echo $messageErreur; ?>
</div>

<a href="<?= $urlRetour ?>">
    <button class="InputAddOn-field" type="button">Retour</button>
</a>