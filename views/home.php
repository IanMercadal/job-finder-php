<section class="hero">
    <div>
        <p>See who is hiring and what they offer. When you find your job, apply in one click and follow every application.</p>
        <?php if ($latest) { ?>
            <dl class="key-facts">
                <div><dt>Open jobs</dt><dd><?= $open['jobs'] ?></dd></div>
                <div><dt>Companies hiring</dt><dd><?= $open['companies'] ?></dd></div>
                <div><dt>Average salary</dt><dd><?= format_salary($open['salary']) ?></dd></div>
            </dl>
        <?php } ?>
        <a class="button" href="jobs.php">See all jobs</a>
    </div>
    <img src="images/hero.svg" width="931" height="633" alt="">
</section>

<?php if ($latest) { ?>
    <section class="home-section">
        <div class="card-header">
            <h2>Latest jobs</h2>
            <a class="link" href="jobs.php">See all jobs</a>
        </div>
        <div class="grid">
            <?php foreach ($latest as $job) { ?>
                <a class="card" href="job.php?id=<?= $job['id'] ?>">
                    <div class="card-header">
                        <h3><?= e($job['title']) ?></h3>
                        <b><?= format_salary($job['salary']) ?></b>
                    </div>
                    <p class="card-company"><?= e($job['company']) ?>, <?= e($job['location']) ?></p>
                    <p class="help"><?= e($job['type']) ?>, published on <?= format_date($job['created_at']) ?></p>
                </a>
            <?php } ?>
        </div>
    </section>

    <section class="home-section">
        <div class="card-header">
            <h2>Who is hiring</h2>
            <a class="link" href="companies.php">See all companies</a>
        </div>
        <div class="grid grid-fill">
            <?php foreach ($companies as $company) { ?>
                <?= render('partials/company-tile', ['company' => $company]) ?>
            <?php } ?>
        </div>
    </section>
<?php } else { ?>
    <?= render('partials/empty', ['text' => 'There are no open jobs yet.']) ?>
<?php } ?>
