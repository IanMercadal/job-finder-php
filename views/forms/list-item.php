<form method="POST">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= $id ?>">
    <?= render('partials/input', ['label' => 'Name', 'id' => "name-$id", 'name' => 'name', 'value' => $name, 'attributes' => 'required maxlength="30"']) ?>
    <button class="button" name="action" value="save">Save</button>
</form>
