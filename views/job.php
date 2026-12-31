<?php use App\Models\Job; ?>
<section class="panel">
    <div class="card-header split-header">
        <div>
            <h2>
                <?php if ($company) { ?>
                    <a class="link" href="company.php?id=<?= $company['id'] ?>"><?= e($company['name']) ?></a>
                <?php } else { ?>
                    <?= e($job['company']) ?>
                <?php } ?>
                <?php if ($job['status'] !== 'active') { ?>
                    <?= render('partials/job-tag', ['job' => $job]) ?>
                <?php } ?>
            </h2>
            <p class="help"><?= e($job['location']) ?></p>
        </div>
    </div>

    <dl class="key-facts">
        <div><dt>Salary</dt><dd><?= format_salary($job['salary']) ?></dd></div>
        <div><dt>Type</dt><dd><?= e($job['type']) ?></dd></div>
        <div><dt>Experience</dt><dd><?= format_experience($job['experience']) ?></dd></div>
        <div><dt>Published</dt><dd><?= format_date($job['created_at']) ?></dd></div>
    </dl>
</section>

<div class="split">
    <div>
        <h2>About the job</h2>
        <p><?= nl2br(e($job['description'])) ?></p>

        <h2>Technologies</h2>
        <ul class="chips">
            <?php foreach (explode(', ', $job['technologies'] ?? '') as $technology) { ?>
                <li><?= e($technology) ?></li>
            <?php } ?>
        </ul>

        <h2>Languages</h2>
        <?php if ($languages) { ?>
            <ul class="chips">
                <?php foreach ($languages as $language => $level) { ?>
                    <li><b><?= e($language) ?></b> <?= $level ?> - <?= Job::LANGUAGE_LEVELS[$level] ?></li>
                <?php } ?>
            </ul>
        <?php } else { ?>
            <p>This job has no language requirements.</p>
        <?php } ?>

        <?php if ($company) { ?>
            <section class="panel">
                <div class="card-header">
                    <h2>About <?= e($company['name']) ?></h2>
                    <a class="link" href="company.php?id=<?= $company['id'] ?>">See all its jobs</a>
                </div>
                <p><?= nl2br(e($company['description'])) ?></p>
                <dl class="key-facts">
                    <div><dt>Sector</dt><dd><?= e($company['sector']) ?></dd></div>
                    <?php if ($company['employees']) { ?>
                        <div><dt>Employees</dt><dd><?= number_format($company['employees']) ?></dd></div>
                    <?php } ?>
                    <?php if ($company['founded']) { ?>
                        <div><dt>Founded</dt><dd><?= format_date($company['founded'], 'Y') ?></dd></div>
                    <?php } ?>
                </dl>
            </section>
        <?php } ?>
    </div>

    <?php if ($similar) { ?>
        <aside>
            <div class="card-header">
                <h2>Similar jobs</h2>
                <a class="link" href="jobs.php?profession=<?= $job['profession_id'] ?>">See all</a>
            </div>
            <?php foreach ($similar as $item) { ?>
                <a class="card" href="job.php?id=<?= $item['id'] ?>">
                    <div class="card-header">
                        <h3><?= e($item['company']) ?></h3>
                        <b><?= format_salary($item['salary']) ?></b>
                    </div>
                    <p class="card-company"><?= e($item['location']) ?>, <?= e($item['type']) ?></p>
                </a>
            <?php } ?>
        </aside>
    <?php } ?>
</div>
