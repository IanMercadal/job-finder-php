<form method="GET">
    <div class="grid grid-medium">
        <?php foreach ($fields as $field) { ?>
            <?php $field['value'] = $query[$field['name']] ?? ''; ?>
            <?= isset($field['options'])
                ? render('partials/select', $field + ['empty' => 'Any'])
                : render('partials/input', $field + ['attributes' => 'maxlength="50"']) ?>
        <?php } ?>
    </div>
    <button class="button">Search</button>
</form>
