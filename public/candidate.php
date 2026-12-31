<?php

use App\Models\Application;
use App\Models\Experience;
use App\Models\Job;

require __DIR__ . '/../bootstrap.php';

$user = require_company();
$applications = new Application(db());
$candidate = $applications->findForCompany(positive_int($_GET['id'] ?? null), $user['company_id']) ?? not_found();

if (is_post()) {
    if (isset(Application::STATES[input('state')])) {
        $applications->setState($candidate['id'], $user['company_id'], input('state'));
        flash('State updated.');
    }
    reload();
}

$all = $applications->forCompany($user['company_id']);
$sameJob = array_values(array_filter($all, fn ($item) => $item['job_id'] === $candidate['job_id']));

view('candidate', "{$candidate['name']} {$candidate['surname']}", [
    'candidate' => $candidate,
    'job' => (new Job(db()))->find($candidate['job_id']),
    'experiences' => (new Experience(db()))->forUser($candidate['user_id']),
    'sameJob' => $sameJob,
    'position' => array_search($candidate['id'], array_column($sameJob, 'id'), true),
    'otherJobs' => array_filter(
        $all,
        fn ($item) => $item['user_id'] === $candidate['user_id'] && $item['id'] !== $candidate['id']
    ),
    // Filters of the list this page was opened from, to go back to it.
    'filters' => array_filter(array_intersect_key($_GET, ['job' => 0, 'state' => 0]), is_string(...)),
]);
