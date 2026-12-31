<?= render('partials/banner', ['banner' => $company['banner'], 'class' => 'company-banner']) ?>

<ul class="facts facts-icons">
    <?php if ($company['founded']) { ?>
        <li><?= icon('founded') ?> <b>Founded:</b> <?= format_date($company['founded']) ?></li>
    <?php } ?>
    <li><?= icon('location') ?> <b>Location:</b> <?= e($company['location']) ?></li>
    <?php if ($company['employees']) { ?>
        <li><?= icon('user') ?> <b>Employees:</b> <?= number_format($company['employees']) ?></li>
    <?php } ?>
    <li><?= icon('sector') ?> <b>Sector:</b> <?= e($company['sector']) ?></li>
</ul>

<p><?= nl2br(e($company['description'])) ?></p>

<h2>Company jobs (<?= count($jobs) ?>)</h2>
<?php foreach ($jobs as $job) { ?>
    <?= render('partials/job-card', ['job' => $job]) ?>
<?php } ?>
<?php if (!$jobs) { ?>
    <p>This company has not published any jobs yet.</p>
<?php } ?>
