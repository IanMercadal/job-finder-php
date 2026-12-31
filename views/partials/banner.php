<?php
/**
 * Banner of a company, or the standard one when it has none.
 *
 * @var ?string $banner path inside the public folder
 * @var string $class
 */
?>
<img class="<?= $class ?>" src="<?= e($banner ?? 'images/company-banner.jpeg') ?>" alt="">
