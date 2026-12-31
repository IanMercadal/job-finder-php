<?php

use App\ImageUpload;
use App\Models\Catalog;
use App\Models\Company;
use App\Models\User;
use App\Validation;

require __DIR__ . '/../bootstrap.php';

$user = current_user();
$users = new User(db());
$companies = new Company(db());
$sectors = (new Catalog(db()))->all('sectors');
$fields = ['name', 'founded', 'location', 'employees', 'sector_id', 'description'];

$company = $user['company_id'] ? $companies->find($user['company_id']) : array_fill_keys($fields, '') + ['banner' => null];
$contact = $user;
$errors = ['company' => [], 'contact' => []];

if (is_post()) {
    foreach ($fields as $field) {
        $company[$field] = input($field);
    }
    $company['sector_id'] = positive_int($company['sector_id']);
    $contact = ['name' => input('contact_name'), 'surname' => input('contact_surname'), 'email' => input('contact_email')];
    $photo = ImageUpload::photo();
    $banner = ImageUpload::banner();
    $errors = [
        'company' => Validation::company($company, $sectors) + array_filter(['banner' => $banner->error]),
        'contact' => Validation::contact($contact) + array_filter(['photo' => $photo->error]),
    ];

    if (!array_filter($errors)) {
        // The contact goes first: if the email is taken, nothing is saved.
        if ($users->updateContact($user['id'], $contact)) {
            $companies->save($user['id'], $user['company_id'], $company);
            $photo->apply($user['photo'], fn (?string $path) => $users->updatePhoto($user['id'], $path));
            $banner->apply($company['banner'], fn (?string $path) => $companies->updateBanner($user['id'], $path));
            flash('Changes saved.');
            redirect('company_profile.php');
        }
        $errors['contact']['email'] = 'There is already an account with this email.';
    }

    if ($photo->isReady()) {
        $errors['contact']['photo'] = 'Choose the image again.';
    }
    if ($banner->isReady()) {
        $errors['company']['banner'] = 'Choose the image again.';
    }
}

view('company-profile', 'My company', [
    'companyId' => $user['company_id'],
    'photo' => $user['photo'],
    'company' => $company,
    'contact' => $contact,
    'errors' => $errors,
    'sectors' => $sectors,
]);
