<?php
use App\Models\Application;
use App\Models\Job;
?>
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

        <?php if ($isOwner) { ?>
            <div class="job-action">
                <a class="button" href="edit_job.php?id=<?= $job['id'] ?>">Edit job</a>
                <a class="button" href="candidates.php?job=<?= $job['id'] ?>">See candidates</a>
            </div>
        <?php } elseif ($state) { ?>
            <?php [$label, $class] = Application::STATES[$state]; ?>
            <div class="job-action">
                <p>You applied to this job. <span class="tag <?= $class ?>"><?= $label ?></span></p>
                <a class="link" href="candidatures.php">See all my candidatures</a>
            </div>
        <?php } elseif (!$isOpen) { ?>
            <p class="job-action">This job is closed and does not accept applications.</p>
        <?php } elseif ($isEmployee) { ?>
            <form class="job-action" method="POST">
                <?= csrf_field() ?>
                <button class="button">Apply</button>
                <p class="help">The company will see your profile and your email.</p>
            </form>
        <?php } elseif ($user === null) { ?>
            <div class="job-action">
                <a class="button" href="login.php">Log in to apply</a>
                <p class="help">New here? <a class="link" href="register.php">Create an account</a></p>
            </div>
        <?php } ?>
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

    <?php if ($isEmployee || $similar) { ?>
        <aside>
            <?php if ($isEmployee) { ?>
                <section class="panel">
                    <h2>Your experience and this job</h2>
                    <?= render('partials/compare', ['job' => $job, 'experiences' => $experiences]) ?>
                    <a class="link" href="profile.php">Update my profile</a>
                </section>
            <?php } ?>

            <?php if ($similar) { ?>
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
            <?php } ?>
        </aside>
    <?php } ?>
</div>
