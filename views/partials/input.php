<?php
$id ??= $name;
$type ??= 'text';
$error ??= null;
$attributes ??= '';
$suggestions ??= [];
?>
<div class="field">
    <label for="<?= $id ?>"><?= $label ?></label>
    <?php if ($type === 'textarea') { ?>
        <textarea id="<?= $id ?>" name="<?= $name ?>" <?= $attributes ?>><?= e($value) ?></textarea>
    <?php } else { ?>
        <input id="<?= $id ?>" name="<?= $name ?>" type="<?= $type ?>" value="<?= e($value) ?>" <?= $suggestions ? "list=\"$id-list\"" : '' ?> <?= $attributes ?>>
    <?php } ?>
    <?php if ($suggestions) { ?>
        <datalist id="<?= $id ?>-list">
            <?php foreach ($suggestions as $suggestion) { ?>
                <option value="<?= e($suggestion) ?>"></option>
            <?php } ?>
        </datalist>
    <?php } ?>
    <?php if ($error) { ?>
        <p class="error"><?= e($error) ?></p>
    <?php } ?>
</div>
