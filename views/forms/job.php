<?php use App\Models\Job; ?>
<form method="POST">
    <?= csrf_field() ?>
    <div class="grid grid-medium">
        <?= render('partials/select', ['label' => 'Position', 'name' => 'profession_id', 'options' => $professions, 'value' => $data['profession_id'], 'empty' => 'Choose', 'error' => $errors['profession_id'] ?? null, 'attributes' => 'required']) ?>
        <?= render('partials/select', ['label' => 'Type', 'name' => 'type_id', 'options' => $types, 'value' => $data['type_id'], 'empty' => 'Choose', 'error' => $errors['type_id'] ?? null, 'attributes' => 'required']) ?>
        <?= render('partials/input', ['label' => 'Yearly salary ($)', 'name' => 'salary', 'type' => 'number', 'value' => $data['salary'], 'error' => $errors['salary'] ?? null, 'attributes' => 'required min="1" placeholder="35000"']) ?>
        <?= render('partials/input', ['label' => 'Years of experience', 'name' => 'experience', 'type' => 'number', 'value' => $data['experience'], 'error' => $errors['experience'] ?? null, 'attributes' => 'required min="0" max="50" placeholder="2"']) ?>
    </div>

    <fieldset>
        <legend>Technologies</legend>
        <div class="checks">
            <?php foreach ($technologies as $technologyId => $name) { ?>
                <label><input type="checkbox" name="technologies[]" value="<?= $technologyId ?>" <?= in_array($technologyId, $data['technologies'], true) ? 'checked' : '' ?>> <?= e($name) ?></label>
            <?php } ?>
        </div>
        <?php if (isset($errors['technologies'])) { ?>
            <p class="error"><?= e($errors['technologies']) ?></p>
        <?php } ?>
    </fieldset>

    <fieldset>
        <legend>Languages</legend>
        <p class="help">Choose the minimum level for each language the job needs.</p>
        <div class="grid grid-small">
            <?php foreach ($languages as $languageId => $name) { ?>
                <div class="field">
                    <label for="language-<?= $languageId ?>"><?= e($name) ?></label>
                    <select id="language-<?= $languageId ?>" name="languages[<?= $languageId ?>]">
                        <option value="">Not required</option>
                        <?php foreach (Job::LANGUAGE_LEVELS as $level => $levelName) { ?>
                            <option value="<?= $level ?>" <?= ($data['languages'][$languageId] ?? '') === $level ? 'selected' : '' ?>><?= "$level - $levelName" ?></option>
                        <?php } ?>
                    </select>
                </div>
            <?php } ?>
        </div>
        <?php if (isset($errors['languages'])) { ?>
            <p class="error"><?= e($errors['languages']) ?></p>
        <?php } ?>
    </fieldset>

    <?= render('partials/input', ['label' => 'Description', 'name' => 'description', 'type' => 'textarea', 'value' => $data['description'], 'error' => $errors['description'] ?? null, 'attributes' => 'required maxlength="5000"']) ?>
    <button class="button"><?= $id === null ? 'Publish' : 'Save' ?></button>
    <a class="link" href="company_jobs.php">Cancel</a>
</form>
