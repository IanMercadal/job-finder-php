<?php

use App\JobFilters;
use App\Models\Catalog;
use App\Models\Job;

require __DIR__ . '/../bootstrap.php';

$filters = JobFilters::fromQuery($_GET);
$jobs = new Job(db());
$catalog = new Catalog(db());

view('jobs', 'Jobs', [
    'filters' => $filters,
    'result' => $jobs->search($filters, positive_int($_GET['page'] ?? 1)),
    'professions' => $catalog->all('professions'),
    'locations' => $jobs->locations(),
    'types' => $catalog->all('job_types'),
    'technologies' => $catalog->all('technologies'),
    'languages' => $catalog->all('languages'),
]);
