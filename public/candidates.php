<?php

use App\Models\Application;
use App\Models\Job;

require __DIR__ . '/../bootstrap.php';

$user = require_company();
$jobId = positive_int($_GET['job'] ?? null);
$state = $_GET['state'] ?? '';
if (!is_string($state) || !isset(Application::STATES[$state])) {
    $state = '';
}

$jobs = [];
foreach ((new Job(db()))->forCompany($user['company_id']) as $job) {
    $jobs[$job['id']] = "{$job['title']} ({$job['type']}, " . format_date($job['created_at']) . ')';
}

view('candidates', 'Candidates', [
    'jobs' => $jobs,
    'jobId' => $jobId,
    'state' => $state,
    'candidates' => (new Application(db()))->forCompany($user['company_id'], $jobId, $state),
]);
