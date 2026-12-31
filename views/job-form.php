<?= render('company-jobs', ['jobs' => $jobs]) ?>

<?= render('partials/modal', [
    'id' => 'job-form',
    'title' => $id === null ? 'Create job' : 'Edit job',
    'content' => render('forms/job', compact('id', 'data', 'errors', 'professions', 'types', 'technologies', 'languages')),
    'isOpen' => true,
    'closeUrl' => 'company_jobs.php',
]) ?>
