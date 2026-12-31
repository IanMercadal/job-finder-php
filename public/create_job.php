<?php

require __DIR__ . '/../bootstrap.php';

$id = null;
$data = [
    'profession_id' => 0,
    'type_id' => 0,
    'salary' => '',
    'experience' => '',
    'description' => '',
    'technologies' => [],
    'languages' => [],
];

require __DIR__ . '/../src/job-form.php';
