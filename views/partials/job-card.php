<a href="job.php?id=<?= $job['id'] ?>" class="card">
    <div class="card-header">
        <h2><?= e($job['title']) ?></h2>
        <?php if (isset($tag)) { ?>
            <span class="tag <?= $tag[1] ?>"><?= $tag[0] ?></span>
        <?php } else { ?>
            <?= render('partials/job-tag', ['job' => $job]) ?>
        <?php } ?>
    </div>
    <p class="card-company"><?= e($job['company']) ?>, <?= e($job['location']) ?></p>
    <ul class="facts">
        <li><b>Experience:</b> <?= format_experience($job['experience']) ?></li>
        <li><b>Type:</b> <?= e($job['type']) ?></li>
        <li><b>Salary:</b> <?= format_salary($job['salary']) ?></li>
        <li><b>Techs:</b> <?= e($job['technologies']) ?></li>
        <?php if ($job['languages']) { ?>
            <li><b>Languages:</b> <?= e($job['languages']) ?></li>
        <?php } ?>
    </ul>
</a>
