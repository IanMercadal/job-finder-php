<?php

use App\Models\User;

require __DIR__ . '/../bootstrap.php';

$users = new User(db());

if (is_post()) {
    $isBlocked = input('is_blocked') === '1';
    $users->setBlocked(positive_int(input('user_id')), $isBlocked);
    flash($isBlocked ? 'The user is blocked.' : 'The user can log in again.');
    reload();
}

$role = clean_text($_GET['role'] ?? '');
$text = trim(clean_text($_GET['text'] ?? ''));

view('admin-users', 'Users', [
    'role' => $role,
    'text' => $text,
    'result' => $users->search($role, $text, positive_int($_GET['page'] ?? 1)),
]);
