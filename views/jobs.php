<?php
use App\JobFilters;
use App\Models\Job;

$levels = array_keys(Job::LANGUAGE_LEVELS);

echo render('partials/filters', ['query' => $filters->toQuery(), 'fields' => [
    ['label' => 'Position', 'name' => 'profession', 'options' => $professions],
    ['label' => 'Experience', 'name' => 'experience', 'options' => array_map(fn ($range) => $range[0], JobFilters::EXPERIENCE)],
    ['label' => 'Location', 'name' => 'location', 'suggestions' => $locations],
    ['label' => 'Type', 'name' => 'type', 'options' => $types],
    ['label' => 'Language', 'name' => 'language', 'options' => $languages],
    ['label' => 'My level', 'name' => 'level', 'options' => array_combine($levels, $levels)],
    ['label' => 'Technology', 'name' => 'technology', 'options' => $technologies],
]]);
?>

<p><b>Results:</b> <?= $result['total'] ?></p>

<?php foreach ($result['items'] as $job) { ?>
    <?= render('partials/job-card', ['job' => $job]) ?>
<?php } ?>

<?php if (!$result['items']) { ?>
    <?= render('partials/empty', ['text' => 'No jobs match your search. Try removing a filter.']) ?>
<?php } ?>

<?= render('partials/pagination', ['result' => $result, 'query' => $filters->toQuery()]) ?>
