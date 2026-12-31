<?php

use App\JobFilters;
use App\Models\Catalog;
use App\Models\Job;

require __DIR__ . '/../bootstrap.php';

$jobs = new Job(db());

if (is_post()) {
    $isBlocked = input('is_blocked') === '1';
    $jobs->setBlocked(positive_int(input('job_id')), $isBlocked);
    flash($isBlocked ? 'The job is blocked.' : 'The job is no longer blocked.');
    reload();
}

$filters = JobFilters::fromQuery($_GET);
$catalog = new Catalog(db());

view('admin-jobs', 'Jobs', [
    'filters' => $filters,
    'result' => $jobs->all($filters, positive_int($_GET['page'] ?? 1)),
    'companies' => $jobs->companies(),
    'locations' => $jobs->locations(),
    'sectors' => $catalog->all('sectors'),
    'professions' => $catalog->all('professions'),
    'types' => $catalog->all('job_types'),
]);
