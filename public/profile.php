<?php

use App\ImageUpload;
use App\Models\Catalog;
use App\Models\Experience;
use App\Models\User;
use App\Validation;

require __DIR__ . '/../bootstrap.php';

$user = current_user();
$users = new User(db());
$experiences = new Experience(db());
$professions = (new Catalog(db()))->all('professions');

$details = $user;
$experience = [
    'profession_id' => positive_int(input('profession_id')),
    'company_name' => input('company_name'),
    'date_start' => input('date_start'),
    'date_end' => input('date_end'),
    'description' => input('description'),
];
$errors = ['details' => [], 'description' => [], 'experience' => []];

if (is_post()) {
    $action = input('action');

    if ($action === 'details') {
        $details = [
            'name' => input('name'),
            'surname' => input('surname'),
            'email' => input('email'),
            'profession_id' => positive_int(input('profession_id')),
            'is_working' => (int) (input('is_working') === '1'),
            'is_looking' => (int) (input('is_looking') === '1'),
        ];
        $photo = ImageUpload::photo();
        $errors['details'] = Validation::profile($details, $professions) + array_filter(['photo' => $photo->error]);

        if (!$errors['details'] && !$users->updateDetails($user['id'], $details)) {
            $errors['details']['email'] = 'There is already an account with this email.';
        }

        if (!$errors['details']) {
            $photo->apply($user['photo'], fn (?string $path) => $users->updatePhoto($user['id'], $path));
        } elseif ($photo->isReady()) {
            $errors['details']['photo'] = 'Choose the image again.';
        }
    }

    if ($action === 'description') {
        $user['description'] = input('description');
        $errors['description'] = array_filter([
            'description' => Validation::text($user['description'], 2000, required: false),
        ]);

        if (!$errors['description']) {
            $users->updateDescription($user['id'], $user['description']);
        }
    }

    if ($action === 'add_experience') {
        $errors['experience'] = Validation::experience($experience, $professions);

        if (!$errors['experience']) {
            $experiences->create($user['id'], $experience);
        }
    }

    if ($action === 'delete_experience') {
        $experiences->delete(positive_int(input('experience_id')), $user['id']);
    }

    if (!array_filter($errors)) {
        flash('Profile updated.');
        redirect('profile.php');
    }
}

view('profile', 'Profile', [
    'photo' => $user['photo'],
    'details' => $details,
    'description' => $user['description'],
    'experience' => $experience,
    'experiences' => $experiences->forUser($user['id']),
    'professions' => $professions,
    'errors' => $errors,
]);
