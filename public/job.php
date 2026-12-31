<?php

use App\Access;
use App\Models\Application;
use App\Models\Company;
use App\Models\Experience;
use App\Models\Job;

require __DIR__ . '/../bootstrap.php';

$jobs = new Job(db());
$applications = new Application(db());

$job = $jobs->find(positive_int($_GET['id'] ?? null)) ?? not_found();
$user = current_user();
$isEmployee = has_role(Access::EMPLOYEE);
$isOwner = has_role(Access::COMPANY) && $user['company_id'] === $job['company_id'];
$state = $isEmployee ? $applications->stateOf($job['id'], $user['id']) : null;

// A blocked job is only visible for people who already have something to do with it.
if (!$job['is_visible'] && !$isOwner && !$state && !has_role(Access::ADMIN)) {
    not_found();
}

$isOpen = $job['is_visible'] && $job['is_active'];

if (is_post()) {
    if ($user === null) {
        ask_for_login();
    }
    if (!$isEmployee) {
        forbidden();
    }
    if ($isOpen) {
        $isNew = $applications->create($job['id'], $user['id']);
        flash($isNew ? 'Application sent. Good luck!' : 'You had already applied to this job.');
    }
    redirect('job.php?id=' . $job['id']);
}

if ($user === null) {
    remember_page();
}

view('job', $job['title'], compact('job', 'user', 'isEmployee', 'isOwner', 'isOpen', 'state') + [
    'languages' => $jobs->languages($job['id']),
    'company' => (new Company(db()))->find($job['company_id']),
    'experiences' => $isEmployee ? (new Experience(db()))->forUser($user['id']) : [],
    'similar' => $jobs->similar($job),
]);
