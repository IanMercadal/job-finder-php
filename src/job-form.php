<?php

/**
 * Shared by create_job.php and edit_job.php.
 *
 * @var int|null $id null for a new job
 * @var array $data current values of the form
 */

use App\Models\Catalog;
use App\Models\Job;
use App\Validation;

$user = require_company();
$jobs = new Job(db());
$catalog = new Catalog(db());
$lists = [
    'professions' => $catalog->all('professions'),
    'types' => $catalog->all('job_types'),
    'technologies' => $catalog->all('technologies'),
    'languages' => $catalog->all('languages'),
];
$errors = [];

if (is_post()) {
    $data = [
        'profession_id' => positive_int(input('profession_id')),
        'type_id' => positive_int(input('type_id')),
        'salary' => input('salary'),
        'experience' => input('experience'),
        'description' => input('description'),
        'technologies' => array_unique(array_map(positive_int(...), input_array('technologies'))),
        // Language id => level. Languages without a level are not required.
        'languages' => array_filter(input_array('languages'), fn ($level) => $level !== ''),
    ];
    $errors = Validation::job($data, ...$lists);

    if (!$errors) {
        $jobs->save($id, $user['company_id'], $data);
        flash($id === null ? 'The job is published.' : 'Changes saved.');
        redirect('company_jobs.php');
    }
}

view('job-form', $id === null ? 'Create job' : 'Edit job', $lists + compact('id', 'data', 'errors') + [
    'jobs' => $jobs->forCompany($user['company_id']),
]);
