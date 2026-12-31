<?php

use App\Access;
use App\Models\LoginAttempt;
use App\Models\User;

require __DIR__ . '/../bootstrap.php';

if (current_user()) {
    redirect('index.php');
}

$email = input('email');
$error = null;

if (is_post()) {
    $attempts = new LoginAttempt(db());
    $isAllowed = $attempts->start($email, $_SERVER['REMOTE_ADDR']);
    $user = $isAllowed ? (new User(db()))->authenticate($email, clean_text($_POST['password'] ?? '')) : null;

    if (!$isAllowed) {
        http_response_code(429);
        $error = 'Too many attempts. Wait ' . LoginAttempt::MINUTES . ' minutes and try again.';
    } elseif ($user === null) {
        $error = 'The email or the password is not correct.';
    } elseif ($user['is_blocked']) {
        $error = 'This account is blocked.';
    } else {
        $attempts->clear($email, $_SERVER['REMOTE_ADDR']);

        // Back to the page they wanted, unless it belongs to another role.
        $destination = $_SESSION['return_to'] ?? '';
        if (!Access::allows(explode('?', $destination)[0], $user['role'])) {
            $destination = Access::startPage($user['role']);
        }

        // A new session, so an id or a form token known before the login is useless.
        session_regenerate_id(true);
        $_SESSION = ['user_id' => $user['id']];
        redirect($destination);
    }
}

view('login', 'Log in', compact('email', 'error'));
