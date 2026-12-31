<?php
use App\Access;

$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> - Job Finder</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;700&display=swap">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header class="header">
        <a href="index.php">Job Finder</a>
    </header>

    <div class="page">
        <aside class="sidebar">
            <div class="sidebar-user">
                <?php if ($user) { ?>
                    <?php if ($user['role'] !== Access::ADMIN) { ?>
                        <?= render('partials/photo', ['photo' => $user['photo'], 'class' => 'avatar']) ?>
                    <?php } ?>
                    <strong><?= e("{$user['name']} {$user['surname']}") ?></strong>
                <?php } else { ?>
                    <strong>Welcome!</strong>
                <?php } ?>
            </div>
            <?= render('partials/nav', ['user' => $user]) ?>
        </aside>

        <main class="content">
            <h1><?= e($title) ?></h1>
            <?php if ($message = take_flash()) { ?>
                <p class="flash" role="status"><?= e($message) ?></p>
            <?php } ?>
            <?= $content ?>
        </main>
    </div>

    <footer class="footer">Job Finder, a portfolio project built with PHP and MySQL</footer>
</body>

</html>
