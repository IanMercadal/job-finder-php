<?php

use App\Models\Catalog;
use App\Validation;

require __DIR__ . '/../bootstrap.php';

$catalog = new Catalog(db());
$table = $_GET['list'] ?? '';
if (!is_string($table) || !isset(Catalog::TABLES[$table])) {
    $table = 'professions';
}

if (is_post()) {
    $id = positive_int(input('id'));

    if (input('action') === 'delete') {
        flash($catalog->delete($table, $id) ? 'Deleted.' : 'It cannot be deleted because it is in use.');
    } elseif ($error = Validation::text(input('name'), 30)) {
        flash("Name: $error");
    } else {
        flash($catalog->save($table, $id, input('name')) ? 'Saved.' : 'That name already exists.');
    }
    redirect("admin_lists.php?list=$table");
}

view('admin-lists', 'Lists', ['table' => $table, 'items' => $catalog->all($table)]);
