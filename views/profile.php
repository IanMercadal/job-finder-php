<div class="profile">
    <form class="panel" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <?= render('partials/image-input', ['name' => 'photo', 'label' => 'Photo (optional)', 'image' => $photo, 'remove' => 'Remove the photo', 'error' => $errors['details']['photo'] ?? null]) ?>
        <?= render('partials/input', ['label' => 'Name', 'name' => 'name', 'value' => $details['name'], 'error' => $errors['details']['name'] ?? null, 'attributes' => 'required maxlength="50"']) ?>
        <?= render('partials/input', ['label' => 'Surname', 'name' => 'surname', 'value' => $details['surname'], 'error' => $errors['details']['surname'] ?? null, 'attributes' => 'required maxlength="50"']) ?>
        <?= render('partials/input', ['label' => 'Email', 'name' => 'email', 'type' => 'email', 'value' => $details['email'], 'error' => $errors['details']['email'] ?? null, 'attributes' => 'required maxlength="255"']) ?>
        <?= render('partials/select', ['label' => 'Profession', 'name' => 'profession_id', 'options' => $professions, 'value' => $details['profession_id'], 'empty' => 'Not set', 'error' => $errors['details']['profession_id'] ?? null]) ?>
        <?= render('partials/select', ['label' => 'State', 'name' => 'is_working', 'options' => [0 => 'Unemployed', 1 => 'Working'], 'value' => $details['is_working']]) ?>
        <?= render('partials/select', ['label' => 'Want to', 'name' => 'is_looking', 'options' => [1 => 'Find a job', 0 => 'Just looking'], 'value' => $details['is_looking']]) ?>
        <button class="button" name="action" value="details">Save</button>
    </form>

    <div>
        <form method="POST">
            <?= csrf_field() ?>
            <?= render('partials/input', ['label' => 'About me', 'id' => 'about', 'name' => 'description', 'type' => 'textarea', 'value' => $description, 'error' => $errors['description']['description'] ?? null, 'attributes' => 'maxlength="2000"']) ?>
            <button class="button" name="action" value="description">Save</button>
        </form>

        <h2>Experience</h2>
        <details class="panel" <?= $errors['experience'] ? 'open' : '' ?>>
            <summary>Add experience</summary>
            <form method="POST">
                <?= csrf_field() ?>
                <div class="grid grid-small">
                    <?= render('partials/select', ['label' => 'Profession', 'id' => 'experience-profession', 'name' => 'profession_id', 'options' => $professions, 'value' => $experience['profession_id'], 'empty' => 'Choose', 'error' => $errors['experience']['profession_id'] ?? null, 'attributes' => 'required']) ?>
                    <?= render('partials/input', ['label' => 'Company name', 'name' => 'company_name', 'value' => $experience['company_name'], 'error' => $errors['experience']['company_name'] ?? null, 'attributes' => 'required maxlength="50"']) ?>
                    <?= render('partials/input', ['label' => 'Start date', 'name' => 'date_start', 'type' => 'date', 'value' => $experience['date_start'], 'error' => $errors['experience']['date_start'] ?? null, 'attributes' => 'required']) ?>
                    <?= render('partials/input', ['label' => 'End date (empty if current)', 'name' => 'date_end', 'type' => 'date', 'value' => $experience['date_end'], 'error' => $errors['experience']['date_end'] ?? null]) ?>
                </div>
                <?= render('partials/input', ['label' => 'Description (optional)', 'id' => 'experience-description', 'name' => 'description', 'type' => 'textarea', 'value' => $errors['experience'] ? $experience['description'] : '', 'error' => $errors['experience']['description'] ?? null, 'attributes' => 'maxlength="2000"']) ?>
                <button class="button" name="action" value="add_experience">Add</button>
            </form>
        </details>

        <?php foreach ($experiences as $item) { ?>
            <div class="row">
                <?= render('partials/experience', ['item' => $item]) ?>
                <form method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="experience_id" value="<?= $item['id'] ?>">
                    <button class="button button-danger" name="action" value="delete_experience"
                        aria-label="Delete <?= e($item['profession']) ?> at <?= e($item['company_name']) ?>">Delete</button>
                </form>
            </div>
        <?php } ?>
        <?php if (!$experiences) { ?>
            <p>You have not added any experience yet.</p>
        <?php } ?>
    </div>
</div>
