<?php
/**
 * Photo of an account, or an icon when it has none.
 *
 * @var ?string $photo path inside the public folder
 * @var string $class
 */
?>
<?php if ($photo) { ?>
    <img class="<?= $class ?>" src="<?= e($photo) ?>" alt="">
<?php } else { ?>
    <span class="<?= $class ?>"><?= icon('user') ?></span>
<?php } ?>
