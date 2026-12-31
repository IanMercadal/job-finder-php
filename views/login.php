<?= render('partials/steps', ['current' => 2]) ?>

<div class="auth">
    <div>
        <form method="POST">
            <?= csrf_field() ?>
            <?= render('partials/input', ['label' => 'Email', 'name' => 'email', 'type' => 'email', 'value' => $email, 'attributes' => 'required autocomplete="email"']) ?>
            <?= render('partials/input', ['label' => 'Password', 'name' => 'password', 'type' => 'password', 'value' => '', 'error' => $error, 'attributes' => 'required autocomplete="current-password"']) ?>
            <button class="button">Log in</button>
        </form>
        <p>Are you new here? <a class="link" href="register.php">Create an account</a></p>
    </div>

    <?= render('partials/questions', ['questions' => [
        'Can I look around without an account?' => 'Yes. Anyone can see the jobs and the companies. You need an account to apply or to publish a job.',
        'Where do I go after logging in?' => 'Back to the page you wanted to open. If you came straight here, employees start at the job search and companies at their own jobs.',
        'What if I forget my password?' => 'It cannot be recovered yet, because the site does not send emails. You can create another account with a different email.',
        'Why is my account blocked?' => 'An administrator has blocked it. You cannot log in until they unblock it, and the jobs of a blocked company are hidden.',
    ]]) ?>
</div>
