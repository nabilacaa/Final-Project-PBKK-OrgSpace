<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?= view('partials/page_header', ['title' => $title]) ?>
<div class="card"><div class="card-body">
    <form action="<?= site_url('departemen' . ($row ? '/' . $row['id'] : '')) ?>" method="post" novalidate>
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Nama Departemen <span class="text-danger">*</span></label>
                <input name="nama" class="form-control<?= invalid('nama') ?>" value="<?= oldv('nama', $row['nama'] ?? '') ?>">
                <?= field_error('nama') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label">Singkatan <span class="text-danger">*</span></label>
                <input name="singkatan" class="form-control text-uppercase<?= invalid('singkatan') ?>" value="<?= oldv('singkatan', $row['singkatan'] ?? '') ?>">
                <?= field_error('singkatan') ?>
            </div>
            <div class="col-12">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="form-control<?= invalid('deskripsi') ?>"><?= oldv('deskripsi', $row['deskripsi'] ?? '') ?></textarea>
                <?= field_error('deskripsi') ?>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
            <a href="<?= site_url('departemen') ?>" class="btn btn-light">Batal</a>
        </div>
    </form>
</div></div>
<?= $this->endSection() ?>
