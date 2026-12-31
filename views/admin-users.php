<?php
$roles = ['employee' => 'Employee', 'company' => 'Company', 'admin' => 'Admin'];
$query = array_filter(['text' => $text, 'role' => $role]);

echo render('partials/filters', ['query' => $query, 'fields' => [
    ['label' => 'Name, email or company', 'name' => 'text', 'attributes' => 'maxlength="255"'],
    ['label' => 'Role', 'name' => 'role', 'options' => $roles],
]]);
?>

<p><b>Results:</b> <?= $result['total'] ?></p>

<?php foreach ($result['items'] as $user) { ?>
    <div class="row">
        <div>
            <h2><?= e("{$user['name']} {$user['surname']}") ?>
                <span class="tag <?= $user['is_blocked'] ? 'tag-danger' : 'tag-info' ?>"><?= $user['is_blocked'] ? 'Blocked' : $roles[$user['role']] ?></span></h2>
            <p><?= e($user['email']) ?><?php if ($user['company']) { ?>, <a class="link" href="admin_jobs.php?<?= e(http_build_query(['company' => $user['company']])) ?>">jobs of <?= e($user['company']) ?></a><?php } ?></p>
            <p class="help">Since <?= format_date($user['created_at']) ?></p>
        </div>
        <?php if ($user['role'] !== 'admin') { ?>
            <form method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                <button class="button <?= $user['is_blocked'] ? '' : 'button-danger' ?>" name="is_blocked" value="<?= $user['is_blocked'] ? 0 : 1 ?>"
                    aria-label="<?= $user['is_blocked'] ? 'Unblock' : 'Block' ?> <?= e("{$user['name']} {$user['surname']}") ?>"><?= $user['is_blocked'] ? 'Unblock' : 'Block' ?></button>
            </form>
        <?php } ?>
    </div>
<?php } ?>

<?php if (!$result['items']) { ?>
    <?= render('partials/empty', ['text' => 'No users match your search.']) ?>
<?php } ?>

<?= render('partials/pagination', ['result' => $result, 'query' => $query]) ?>
