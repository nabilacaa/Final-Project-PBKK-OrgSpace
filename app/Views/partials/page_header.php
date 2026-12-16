<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <h1 class="h4 mb-0"><?= esc($heading ?? $title) ?></h1>
    <div class="d-flex flex-wrap gap-2">
        <?php if (! empty($pdf)) : ?>
            <?= view('partials/pdf_button', ['jenis' => $pdf, 'f' => $f ?? []]) ?>
        <?php endif ?>
        <?php if (! empty($action)) : ?>
            <a href="<?= site_url($action[0]) ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i><?= esc($action[1]) ?></a>
        <?php endif ?>
    </div>
</div>
