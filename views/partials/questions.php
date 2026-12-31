<?php /** @var array $questions question => answer */ ?>
<section class="questions panel">
    <h2>Questions and answers</h2>
    <?php foreach ($questions as $question => $answer) { ?>
        <details>
            <summary><?= e($question) ?></summary>
            <p><?= e($answer) ?></p>
        </details>
    <?php } ?>
</section>
