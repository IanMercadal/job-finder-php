<?php
use App\Models\Application;

$query = array_filter(['job' => $jobId, 'state' => $state]);

echo render('partials/filters', ['query' => $query, 'fields' => [
    ['label' => 'Job', 'name' => 'job', 'options' => $jobs],
    ['label' => 'State', 'name' => 'state', 'options' => array_map(fn ($option) => $option[0], Application::STATES)],
]]);
?>

<p><b>Results:</b> <?= count($candidates) ?></p>

<?php foreach ($candidates as $candidate) { ?>
    <?php [$label, $class] = Application::STATES[$candidate['state']]; ?>
    <a class="card" href="candidate.php?<?= e(http_build_query(['id' => $candidate['id']] + $query)) ?>">
        <div class="card-header">
            <h2><?= e("{$candidate['name']} {$candidate['surname']}") ?></h2>
            <span class="tag <?= $class ?>"><?= $label ?></span>
        </div>
        <p class="card-company"><?= e($candidate['profession'] ?? 'No profession') ?></p>
        <ul class="facts">
            <li><b>Applied to:</b> <?= e($candidate['job']) ?></li>
            <li><b>Date:</b> <?= format_date($candidate['created_at']) ?></li>
        </ul>
    </a>
<?php } ?>

<?php if (!$candidates) { ?>
    <?= render('partials/empty', ['text' => 'There are no candidates here yet.']) ?>
<?php } ?>
