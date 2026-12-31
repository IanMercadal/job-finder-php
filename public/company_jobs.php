<?php

use App\Models\Job;

require __DIR__ . '/../bootstrap.php';

$user = require_company();
$jobs = new Job(db());

if (is_post()) {
    $isActive = input('is_active') === '1';
    $jobs->setActive(positive_int(input('job_id')), $user['company_id'], $isActive);
    flash($isActive ? 'The job is open again.' : 'The job is now closed.');
    redirect('company_jobs.php');
}

view('company-jobs', 'My jobs', ['jobs' => $jobs->forCompany($user['company_id'])]);
