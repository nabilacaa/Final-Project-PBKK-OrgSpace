<?php foreach (['success' => 'check-circle', 'error' => 'exclamation-triangle'] as $type => $icon) : ?>
    <?php if (session()->getFlashdata($type)) : ?>
        <div class="alert alert-<?= $type === 'error' ? 'danger' : 'success' ?> alert-dismissible fade show" role="alert">
            <i class="bi bi-<?= $icon ?> me-1"></i><?= esc(session()->getFlashdata($type)) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif ?>
<?php endforeach ?>
<?php if (session('errors')) : ?>
    <div class="alert alert-warning py-2"><i class="bi bi-info-circle me-1"></i>Periksa kembali isian form yang ditandai.</div>
<?php endif ?>
