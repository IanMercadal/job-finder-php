<?php
$id ??= $name;
$error ??= null;
$empty ??= null;
$attributes ??= '';
?>
<div class="field">
    <label for="<?= $id ?>"><?= $label ?></label>
    <select id="<?= $id ?>" name="<?= $name ?>" <?= $attributes ?>>
        <?php if ($empty !== null) { ?>
            <option value=""><?= $empty ?></option>
        <?php } ?>
        <?php foreach ($options as $key => $option) { ?>
            <option value="<?= e($key) ?>" <?= (string) $key === (string) $value ? 'selected' : '' ?>><?= e($option) ?></option>
        <?php } ?>
    </select>
    <?php if ($error) { ?>
        <p class="error"><?= e($error) ?></p>
    <?php } ?>
</div>
