<div class="grid">
    <?php foreach ($result['items'] as $company) { ?>
        <?= render('partials/company-tile', ['company' => $company]) ?>
    <?php } ?>
</div>

<?= render('partials/pagination', ['result' => $result, 'query' => []]) ?>
