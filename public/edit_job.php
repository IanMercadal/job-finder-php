<?php

use App\Models\Job;

require __DIR__ . '/../bootstrap.php';

$id = positive_int($_GET['id'] ?? null);
$data = (new Job(db()))->findForEdit($id, require_company()['company_id']) ?? not_found();

require __DIR__ . '/../src/job-form.php';
