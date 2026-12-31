<?php use App\Access; ?>
<?= render('partials/steps', ['current' => 1]) ?>

<div class="auth">
    <div>
        <form method="POST">
            <?= csrf_field() ?>
            <fieldset>
                <legend>What do you want to do?</legend>
                <?php foreach ([Access::EMPLOYEE => 'I am looking for a job', Access::COMPANY => 'I want to hire'] as $role => $label) { ?>
                    <label class="option"><input type="radio" name="role" value="<?= $role ?>" required <?= $data['role'] === $role ? 'checked' : '' ?>> <?= $label ?></label>
                <?php } ?>
                <?php if (isset($errors['role'])) { ?>
                    <p class="error"><?= e($errors['role']) ?></p>
                <?php } ?>
            </fieldset>
            <div class="grid grid-small">
                <?= render('partials/input', ['label' => 'Name', 'name' => 'name', 'value' => $data['name'], 'error' => $errors['name'] ?? null, 'attributes' => 'required maxlength="50" autocomplete="given-name"']) ?>
                <?= render('partials/input', ['label' => 'Surname', 'name' => 'surname', 'value' => $data['surname'], 'error' => $errors['surname'] ?? null, 'attributes' => 'required maxlength="50" autocomplete="family-name"']) ?>
            </div>
            <?= render('partials/input', ['label' => 'Email', 'name' => 'email', 'type' => 'email', 'value' => $data['email'], 'error' => $errors['email'] ?? null, 'attributes' => 'required maxlength="255" autocomplete="email"']) ?>
            <div class="grid grid-small">
                <?= render('partials/input', ['label' => 'Password', 'name' => 'password', 'type' => 'password', 'value' => '', 'error' => $errors['password'] ?? null, 'attributes' => 'required autocomplete="new-password" aria-describedby="password-help"']) ?>
                <?= render('partials/input', ['label' => 'Repeat password', 'name' => 'repassword', 'type' => 'password', 'value' => '', 'error' => $errors['repassword'] ?? null, 'attributes' => 'required autocomplete="new-password"']) ?>
            </div>
            <p class="help" id="password-help">At least 8 characters, with a capital letter, a number and a symbol.</p>
            <button class="button">Sign up</button>
        </form>
        <p>Do you already have an account? <a class="link" href="login.php">Log in</a></p>
    </div>

    <?= render('partials/questions', ['questions' => [
        'Which option should I choose?' => 'To look for a job, choose the first one: you will have a profile and can apply. To publish jobs and review candidates, choose the second one.',
        'Can I change it later?' => 'No. Each account has a single role. To have both, create another account with a different email.',
        'Who can see my profile?' => 'Companies see it, with your photo, only when you apply to one of their jobs. Other employees never see it.',
        'What do I need to publish a job?' => 'The name, the sector and the location of your company. The site asks for them after you log in for the first time.',
        'Is this a real job board?' => 'No. It is a portfolio project with sample jobs and companies, so do not use a password that you use on other sites.',
    ]]) ?>
</div>
