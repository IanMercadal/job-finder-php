<a class="tile" href="company.php?id=<?= $company['id'] ?>">
    <?= icon('founded') ?>
    <h2><?= e($company['name']) ?></h2>
    <p><?= e($company['sector']) ?>, <?= e($company['location']) ?></p>
    <p><b><?= $company['open_jobs'] ?></b> open <?= $company['open_jobs'] === 1 ? 'job' : 'jobs' ?></p>
</a>
