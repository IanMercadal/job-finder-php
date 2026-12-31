<?php use App\Models\Catalog; ?>
<nav class="pagination" aria-label="Lists">
    <?php foreach (Catalog::TABLES as $key => $label) { ?>
        <a href="admin_lists.php?list=<?= $key ?>" <?= $key === $table ? 'aria-current="page"' : '' ?>><?= $label ?></a>
    <?php } ?>
</nav>

<p><button class="button" type="button" popovertarget="item-0">Add</button></p>
<?= render('partials/modal', [
    'id' => 'item-0',
    'title' => 'Add to ' . strtolower(Catalog::TABLES[$table]),
    'content' => render('forms/list-item', ['id' => 0, 'name' => '']),
    'isSmall' => true,
]) ?>

<?php foreach ($items as $id => $name) { ?>
    <div class="row">
        <span><?= e($name) ?></span>
        <form class="inline-form" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= $id ?>">
            <button class="button" type="button" popovertarget="item-<?= $id ?>" aria-label="Rename <?= e($name) ?>">Rename</button>
            <button class="button button-danger" name="action" value="delete" aria-label="Delete <?= e($name) ?>">Delete</button>
        </form>
    </div>
    <?= render('partials/modal', [
        'id' => "item-$id",
        'title' => "Rename $name",
        'content' => render('forms/list-item', ['id' => $id, 'name' => $name]),
        'isSmall' => true,
    ]) ?>
<?php } ?>
