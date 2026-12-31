<?php

use App\Models\Company;
use App\Models\Job;

require __DIR__ . '/../bootstrap.php';

$jobs = new Job(db());

view('home', 'Find your next job in tech', [
    'open' => $jobs->countOpen(),
    'latest' => $jobs->latest(),
    'companies' => (new Company(db()))->hiring(),
]);
