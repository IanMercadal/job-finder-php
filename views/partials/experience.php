<?php use App\Models\Experience; ?>
<div>
    <h3><?= e($item['profession']) ?></h3>
    <p><?= e($item['company_name']) ?></p>
    <p class="help"><?= format_date($item['date_start'], 'M Y') ?> - <?= $item['date_end'] ? format_date($item['date_end'], 'M Y') : 'Present' ?>, <?= format_months(Experience::months([$item])) ?></p>
    <p><?= nl2br(e($item['description'])) ?></p>
</div>
