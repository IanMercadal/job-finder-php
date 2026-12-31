<?php

use App\Models\User;
use App\Validation;

require __DIR__ . '/../bootstrap.php';

if (current_user()) {
    redirect('index.php');
}

$data = ['role' => input('role'), 'name' => input('name'), 'surname' => input('surname'), 'email' => input('email')];
$errors = [];

if (is_post()) {
    // Passwords are used exactly as typed, without trimming.
    $password = clean_text($_POST['password'] ?? '');
    $repassword = clean_text($_POST['repassword'] ?? '');
    $errors = Validation::registration($data + ['password' => $password, 'repassword' => $repassword]);

    if (!$errors) {
        $isNew = (new User(db()))->create($data['name'], $data['surname'], $data['email'], $password, $data['role']);
        if ($isNew) {
            flash('Your account is ready. You can log in now.');
            redirect('login.php');
        }
        $errors['email'] = 'There is already an account with this email.';
    }
} else {
    $data['role'] = $_GET['role'] ?? '';
}

view('register', 'Register', compact('data', 'errors'));
