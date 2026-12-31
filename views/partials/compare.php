<?php
use App\Models\Experience;

$asked = $job['experience'] * 12;
$worked = [
    'In total' => Experience::months($experiences),
    "As {$job['title']}" => Experience::months(
        array_filter($experiences, fn ($item) => $item['profession'] === $job['title'])
    ),
];
?>
<p class="help"><?= $asked ? 'It asks for ' . format_experience($job['experience']) . ' of experience.' : 'It does not ask for experience.' ?></p>
<dl class="compare">
    <?php foreach ($worked as $label => $months) { ?>
        <div>
            <dt><?= e($label) ?></dt>
            <dd class="<?= $asked ? ($months >= $asked ? 'is-enough' : 'is-short') : '' ?>"><?= format_months($months) ?></dd>
        </div>
    <?php } ?>
</dl>
