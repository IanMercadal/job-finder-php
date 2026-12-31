<?php

use App\Access;
use App\Models\Application;
use App\Models\Company;
use App\Models\Job;

require __DIR__ . '/../bootstrap.php';

$user = current_user();

// Companies and admins go straight to their own area.
if (has_role(Access::COMPANY) || has_role(Access::ADMIN)) {
    redirect(Access::startPage($user['role']));
}

$jobs = new Job(db());

view('home', 'Find your next job in tech', [
    'user' => $user,
    'open' => $jobs->countOpen(),
    'latest' => $jobs->latest(),
    'companies' => (new Company(db()))->hiring(),
    'applications' => $user ? (new Application(db()))->forUser($user['id']) : [],
]);
