<?php

use App\Models\Application;

require __DIR__ . '/../bootstrap.php';

$user = current_user();

$state = $_GET['state'] ?? '';
if (!is_string($state) || !isset(Application::STATES[$state])) {
    $state = '';
}

view('candidatures', 'Candidatures', [
    'state' => $state,
    'applications' => (new Application(db()))->forUser($user['id'], $state),
]);
