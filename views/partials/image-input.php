<?php
/**
 * Field to change or remove the photo of an account or the banner of a company.
 *
 * @var string $name photo or banner, which is also the partial that shows it
 * @var string $label
 * @var ?string $image
 * @var string $remove text to go back to having no image
 * @var ?string $error
 */
use App\ImageUpload;

$help ??= '';
?>
<div class="image-field <?= $name ?>-field">
    <?= render("partials/$name", [$name => $image, 'class' => $name]) ?>
    <div>
        <div class="field">
            <label for="<?= $name ?>"><?= $label ?></label>
            <input id="<?= $name ?>" name="<?= $name ?>" type="file" accept="image/jpeg,image/png,image/webp" aria-describedby="<?= $name ?>-help">
            <?php if ($error) { ?>
                <p class="error"><?= e($error) ?></p>
            <?php } ?>
        </div>
        <span class="help" id="<?= $name ?>-help">JPG, PNG or WebP, up to <?= ImageUpload::MAX_MB ?> MB. <?= $help ?></span>
        <?php if ($image) { ?>
            <label class="option"><input type="checkbox" name="remove_<?= $name ?>" value="1"> <?= $remove ?></label>
        <?php } ?>
    </div>
</div>
