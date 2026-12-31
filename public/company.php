<?php

use App\Models\Company;
use App\Models\Job;

require __DIR__ . '/../bootstrap.php';

$company = (new Company(db()))->find(positive_int($_GET['id'] ?? null)) ?? not_found();
$jobs = (new Job(db()))->forCompany($company['id']);

view('company', $company['name'], [
    'company' => $company,
    'jobs' => array_filter($jobs, fn ($job) => $job['is_visible']),
]);
