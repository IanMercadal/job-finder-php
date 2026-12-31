<?php
use App\Models\Job;

echo render('partials/filters', ['query' => $filters->toQuery(), 'fields' => [
    ['label' => 'Company', 'name' => 'company', 'suggestions' => $companies],
    ['label' => 'Location', 'name' => 'location', 'suggestions' => $locations],
    ['label' => 'Sector', 'name' => 'sector', 'options' => $sectors],
    ['label' => 'Position', 'name' => 'profession', 'options' => $professions],
    ['label' => 'Type', 'name' => 'type', 'options' => $types],
    ['label' => 'State', 'name' => 'status', 'options' => array_map(fn ($status) => $status[0], Job::STATUSES)],
]]);
?>

<p><b>Results:</b> <?= $result['total'] ?></p>

<?php foreach ($result['items'] as $job) { ?>
    <div class="row">
        <div>
            <h2><a class="link" href="job.php?id=<?= $job['id'] ?>"><?= e($job['title']) ?></a> <?= render('partials/job-tag', ['job' => $job]) ?></h2>
            <p><a class="link" href="admin_jobs.php?<?= e(http_build_query(['company' => $job['company']])) ?>"><?= e($job['company']) ?></a>, <?= e($job['sector']) ?>, <?= e($job['location']) ?></p>
            <p class="help"><?= e($job['type']) ?>, published on <?= format_date($job['created_at']) ?></p>
        </div>
        <form method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
            <button class="button <?= $job['is_blocked'] ? '' : 'button-danger' ?>" name="is_blocked" value="<?= $job['is_blocked'] ? 0 : 1 ?>"
                aria-label="<?= $job['is_blocked'] ? 'Unblock' : 'Block' ?> <?= e("{$job['title']} at {$job['company']}") ?>"><?= $job['is_blocked'] ? 'Unblock' : 'Block' ?></button>
        </form>
    </div>
<?php } ?>

<?php if (!$result['items']) { ?>
    <?= render('partials/empty', ['text' => 'No jobs match your search. Try removing a filter.']) ?>
<?php } ?>

<?= render('partials/pagination', ['result' => $result, 'query' => $filters->toQuery()]) ?>
