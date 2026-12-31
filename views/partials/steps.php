<?php
/**
 * Stepper with the way to start. The steps before the current one appear as done.
 *
 * @var int $current number of the current step, from 1
 */
$steps = [
    1 => ['Create an account', 'To find a job or to hire'],
    2 => ['Log in', 'And go to your own area'],
    3 => ['Add your details', 'Your profile or your company'],
    4 => ['Get started', 'Apply for jobs or publish them'],
];
?>
<ol class="steps" aria-label="How to start">
    <?php foreach ($steps as $number => [$title, $text]) { ?>
        <li class="<?= $number < $current ? 'is-done' : '' ?>" <?= $number === $current ? 'aria-current="step"' : '' ?>>
            <span class="step-number"><?= $number < $current ? icon('check', 20) : $number ?></span>
            <b><?= $title ?></b>
            <span class="help"><?= $text ?></span>
        </li>
    <?php } ?>
</ol>
