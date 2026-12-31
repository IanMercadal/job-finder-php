<?php use App\Access; ?>
<nav class="nav" aria-label="Main">
    <?php foreach (Access::menu($user['role'] ?? null) as [$url, $icon, $label]) { ?>
        <a class="nav-link" href="<?= $url ?>" <?= $url === current_page() ? 'aria-current="page"' : '' ?>>
            <?= icon($icon) ?> <?= $label ?>
        </a>
    <?php } ?>
</nav>

<?php if ($user) { ?>
    <form class="nav-account" action="log_out.php" method="POST">
        <?= csrf_field() ?>
        <button class="nav-link nav-log-out"><?= icon('logout') ?> Log out</button>
    </form>
<?php } else { ?>
    <div class="nav-account">
        <a class="nav-link nav-log-in" href="login.php"><?= icon('login') ?> Log in</a>
    </div>
<?php } ?>
