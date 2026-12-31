<?php
$links = [
    ['index.php', 'home', 'Home'],
    ['jobs.php', 'briefcase', 'Jobs'],
    ['companies.php', 'companies', 'Companies'],
];
?>
<nav class="nav" aria-label="Main">
    <?php foreach ($links as [$url, $icon, $label]) { ?>
        <a class="nav-link" href="<?= $url ?>" <?= $url === current_page() ? 'aria-current="page"' : '' ?>>
            <?= icon($icon) ?> <?= $label ?>
        </a>
    <?php } ?>
</nav>
