<?php
use App\Models\Application;

echo render('partials/filters', ['query' => array_filter(['state' => $state]), 'fields' => [
    ['label' => 'State', 'name' => 'state', 'options' => array_map(fn ($option) => $option[0], Application::STATES)],
]]);
?>

<p><b>Results:</b> <?= count($applications) ?></p>

<?php foreach ($applications as $application) { ?>
    <?= render('partials/job-card', ['job' => $application, 'tag' => Application::STATES[$application['state']]]) ?>
<?php } ?>

<?php if (!$applications) { ?>
    <?= render('partials/empty', ['text' => $state ? 'You have no candidatures in this state.' : 'You have not applied to any job yet.']) ?>
<?php } ?>
