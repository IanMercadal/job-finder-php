<?php
/**
 * Window with a form. A button with popovertarget opens it in the browser.
 * With $isOpen the server sends it already open, to show the errors of a form or a page that is only a form.
 *
 * @var string $id
 * @var string $title
 * @var string $content HTML of the form
 */
$isOpen ??= false;
$isSmall ??= false;
$closeUrl ??= current_page();
$class = 'modal' . ($isSmall ? ' modal-small' : '') . ($isOpen ? ' modal-open' : '');
?>
<?php if ($isOpen) { ?>
    <div class="modal-backdrop"></div>
<?php } ?>
<div class="<?= $class ?>" id="<?= $id ?>" role="dialog"
    aria-labelledby="<?= $id ?>-title" <?= $isOpen ? 'aria-modal="true" tabindex="-1" autofocus' : 'popover' ?>>
    <div class="modal-header">
        <h2 id="<?= $id ?>-title"><?= e($title) ?></h2>
        <?php if ($isOpen) { ?>
            <a class="modal-close" href="<?= $closeUrl ?>" aria-label="Close"><?= icon('close') ?></a>
        <?php } else { ?>
            <button class="modal-close" type="button" popovertarget="<?= $id ?>" popovertargetaction="hide" aria-label="Close"><?= icon('close') ?></button>
        <?php } ?>
    </div>
    <?= $content ?>
</div>
