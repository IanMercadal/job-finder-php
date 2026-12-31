<form class="company-form" method="POST" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <section class="panel" aria-labelledby="company-title">
        <div class="card-header">
            <h2 id="company-title">Company</h2>
            <?php if ($companyId) { ?>
                <a class="link" href="company.php?id=<?= $companyId ?>">See the public page</a>
            <?php } ?>
        </div>
        <?= render('partials/image-input', ['name' => 'banner', 'label' => 'Banner of the public page (optional)', 'image' => $company['banner'], 'help' => 'Best at 1760 x 440.', 'remove' => 'Use the standard banner', 'error' => $errors['company']['banner'] ?? null]) ?>
        <div class="grid grid-fill">
            <?= render('partials/input', ['label' => 'Company name', 'name' => 'name', 'value' => $company['name'], 'error' => $errors['company']['name'] ?? null, 'attributes' => 'required maxlength="50"']) ?>
            <?= render('partials/select', ['label' => 'Sector', 'name' => 'sector_id', 'options' => $sectors, 'value' => $company['sector_id'], 'empty' => 'Choose', 'error' => $errors['company']['sector_id'] ?? null, 'attributes' => 'required']) ?>
        </div>
        <div class="grid grid-fill">
            <?= render('partials/input', ['label' => 'Location', 'name' => 'location', 'value' => $company['location'], 'error' => $errors['company']['location'] ?? null, 'attributes' => 'required maxlength="50"']) ?>
            <?= render('partials/input', ['label' => 'Founded (optional)', 'name' => 'founded', 'type' => 'date', 'value' => $company['founded'], 'error' => $errors['company']['founded'] ?? null]) ?>
            <?= render('partials/input', ['label' => 'Employees (optional)', 'name' => 'employees', 'type' => 'number', 'value' => $company['employees'], 'error' => $errors['company']['employees'] ?? null, 'attributes' => 'min="1"']) ?>
        </div>
        <?= render('partials/input', ['label' => 'Description (optional)', 'name' => 'description', 'type' => 'textarea', 'value' => $company['description'], 'error' => $errors['company']['description'] ?? null, 'attributes' => 'maxlength="2000"']) ?>
    </section>

    <section class="panel" aria-labelledby="contact-title">
        <div class="card-header">
            <h2 id="contact-title">Contact person</h2>
            <span class="help">You log in with this email.</span>
        </div>
        <?= render('partials/image-input', ['name' => 'photo', 'label' => 'Photo (optional)', 'image' => $photo, 'remove' => 'Remove the photo', 'error' => $errors['contact']['photo'] ?? null]) ?>
        <div class="grid grid-fill">
            <?= render('partials/input', ['label' => 'Name', 'name' => 'contact_name', 'value' => $contact['name'], 'error' => $errors['contact']['name'] ?? null, 'attributes' => 'required maxlength="50"']) ?>
            <?= render('partials/input', ['label' => 'Surname', 'name' => 'contact_surname', 'value' => $contact['surname'], 'error' => $errors['contact']['surname'] ?? null, 'attributes' => 'required maxlength="50"']) ?>
            <?= render('partials/input', ['label' => 'Email', 'name' => 'contact_email', 'type' => 'email', 'value' => $contact['email'], 'error' => $errors['contact']['email'] ?? null, 'attributes' => 'required maxlength="255"']) ?>
        </div>
    </section>

    <button class="button">Save</button>
</form>
