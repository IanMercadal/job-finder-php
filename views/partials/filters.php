<?php
/**
 * Button that opens the filters in a window, and a tag to remove each filter in use.
 *
 * @var array $query filters in use, name => value
 * @var array $fields label and name of each filter, with its options if it is a list
 */
$used = array_filter($fields, fn ($field) => isset($query[$field['name']]));
?>
<button class="button button-icon" type="button" popovertarget="filters">
    <?= icon('filter', 20) ?> Filters<?= $used ? ' (' . count($used) . ')' : '' ?>
</button>

<?= render('partials/modal', [
    'id' => 'filters',
    'title' => 'Filters',
    'content' => render('forms/filters', compact('query', 'fields')),
    'isSmall' => count($fields) === 1,
]) ?>

<?php if ($query) { ?>
    <ul class="filter-tags" aria-label="Filters in use">
        <?php foreach ($used as $field) { ?>
            <?php
            $value = $query[$field['name']];
            $text = $field['label'] . ': ' . ($field['options'][$value] ?? $value);
            $others = array_diff_key($query, [$field['name'] => true]);
            $url = current_page() . ($others ? '?' . http_build_query($others) : '');
            ?>
            <li><a class="filter-tag" href="<?= e($url) ?>" aria-label="Remove filter, <?= e($text) ?>"><?= e($text) ?> <?= icon('close', 16) ?></a></li>
        <?php } ?>
        <li><a class="link" href="<?= current_page() ?>">Clear filters</a></li>
    </ul>
<?php } ?>
