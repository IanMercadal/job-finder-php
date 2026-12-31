<?php

use App\Models\Company;
use App\Models\Job;

require __DIR__ . '/../bootstrap.php';

$jobs = new Job(db());
$job = $jobs->find(positive_int($_GET['id'] ?? null)) ?? not_found();

if (!$job['is_visible']) {
    not_found();
}

view('job', $job['title'], [
    'job' => $job,
    'languages' => $jobs->languages($job['id']),
    'company' => (new Company(db()))->find($job['company_id']),
    'similar' => $jobs->similar($job),
]);
