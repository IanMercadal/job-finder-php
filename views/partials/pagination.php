<?php if ($result['pages'] > 1) { ?>
    <nav class="pagination" aria-label="Pages">
        <?php for ($page = 1; $page <= $result['pages']; $page++) { ?>
            <a href="<?= current_page() ?>?<?= e(http_build_query($query + ['page' => $page])) ?>"
                aria-label="Page <?= $page ?>" <?= $page === $result['page'] ? 'aria-current="page"' : '' ?>><?= $page ?></a>
        <?php } ?>
    </nav>
<?php } ?>
