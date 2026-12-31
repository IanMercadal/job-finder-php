<?php
use App\Models\Application;

// An email can have ? and &, which would add more recipients or text to the message.
$mail = str_replace('%40', '@', rawurlencode($candidate['email']));
$link = fn ($item) => 'candidate.php?' . http_build_query(['id' => $item['id']] + $filters);
$previous = $sameJob[$position - 1] ?? null;
$next = $sameJob[$position + 1] ?? null;
?>
<nav class="candidate-nav" aria-label="Candidates">
    <a class="link" href="candidates.php<?= $filters ? '?' . e(http_build_query($filters)) : '' ?>">Back to candidates</a>
    <span><?= $position + 1 ?> of <?= count($sameJob) ?> for this job</span>
    <?php if ($previous) { ?>
        <a class="link" href="<?= e($link($previous)) ?>">Previous</a>
    <?php } ?>
    <?php if ($next) { ?>
        <a class="link" href="<?= e($link($next)) ?>">Next</a>
    <?php } ?>
</nav>

<section class="panel">
    <div class="card-header split-header">
        <?= render('partials/photo', ['photo' => $candidate['photo'], 'class' => 'photo']) ?>
        <div>
            <h2><?= e($candidate['profession'] ?? 'No profession') ?></h2>
            <p class="help"><?= $candidate['is_working'] ? 'Working' : 'Unemployed' ?>, <?= $candidate['is_looking'] ? 'wants to find a job' : 'just looking' ?></p>
        </div>
        <a class="button button-icon" href="mailto:<?= e($mail) ?>"><?= icon('mail', 20) ?> <?= e($candidate['email']) ?></a>
    </div>

    <form class="states" method="POST">
        <?= csrf_field() ?>
        <p>Applied to <a class="link" href="job.php?id=<?= $job['id'] ?>"><?= e($job['title']) ?></a> on <?= format_date($candidate['created_at']) ?></p>
        <?php foreach (Application::STATES as $state => [$label, $class]) { ?>
            <?php $isCurrent = $state === $candidate['state']; ?>
            <button class="state <?= $isCurrent ? $class : '' ?>" name="state" value="<?= $state ?>" aria-pressed="<?= $isCurrent ? 'true' : 'false' ?>"><?= $label ?></button>
        <?php } ?>
    </form>
</section>

<div class="split">
    <aside>
        <section class="panel">
            <h2>Compared with the job</h2>
            <?= render('partials/compare', ['job' => $job, 'experiences' => $experiences]) ?>
            <h3>To check with the candidate</h3>
            <p><?= e($job['technologies']) ?></p>
            <?php if ($job['languages']) { ?>
                <p><?= e($job['languages']) ?></p>
            <?php } ?>
        </section>

        <?php if ($otherJobs) { ?>
            <section class="panel">
                <h2>Also applied to</h2>
                <?php foreach ($otherJobs as $item) { ?>
                    <?php [$label, $class] = Application::STATES[$item['state']]; ?>
                    <p class="card-header">
                        <a class="link" href="candidate.php?id=<?= $item['id'] ?>"><?= e($item['job']) ?></a>
                        <span class="tag <?= $class ?>"><?= $label ?></span>
                    </p>
                <?php } ?>
            </section>
        <?php } ?>
    </aside>

    <div>
        <h2>About</h2>
        <p><?= $candidate['description'] ? nl2br(e($candidate['description'])) : 'This candidate has not written an introduction.' ?></p>

        <h2>Experience</h2>
        <?php foreach ($experiences as $item) { ?>
            <div class="timeline"><?= render('partials/experience', ['item' => $item]) ?></div>
        <?php } ?>
        <?php if (!$experiences) { ?>
            <p>This candidate has not added any experience.</p>
        <?php } ?>
    </div>
</div>
