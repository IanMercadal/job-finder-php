<p><a class="button" href="create_job.php">Create job</a></p>

<?php foreach ($jobs as $job) { ?>
    <div class="row">
        <div>
            <h2><a class="link" href="job.php?id=<?= $job['id'] ?>"><?= e($job['title']) ?></a> <?= render('partials/job-tag', ['job' => $job]) ?></h2>
            <p><?= e($job['type']) ?>, <?= format_salary($job['salary']) ?>, published on <?= format_date($job['created_at']) ?></p>
            <p><a class="link" href="candidates.php?job=<?= $job['id'] ?>"><?= $job['candidates'] ?> <?= $job['candidates'] === 1 ? 'candidate' : 'candidates' ?></a></p>
            <?php if ($job['is_blocked']) { ?>
                <p class="help">An administrator has blocked this job, so nobody can find it.</p>
            <?php } ?>
        </div>
        <form class="inline-form" method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
            <a class="button" href="edit_job.php?id=<?= $job['id'] ?>">Edit</a>
            <?php if (!$job['is_blocked']) { ?>
                <button class="button <?= $job['is_active'] ? 'button-danger' : '' ?>" name="is_active" value="<?= $job['is_active'] ? 0 : 1 ?>"><?= $job['is_active'] ? 'Close' : 'Open again' ?></button>
            <?php } ?>
        </form>
    </div>
<?php } ?>

<?php if (!$jobs) { ?>
    <?= render('partials/empty', ['text' => 'You have not published any jobs yet.']) ?>
<?php } ?>
