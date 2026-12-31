<?php [$label, $class] = App\Models\Job::STATUSES[$job['status']]; ?>
<span class="tag <?= $class ?>"><?= $label ?></span>
