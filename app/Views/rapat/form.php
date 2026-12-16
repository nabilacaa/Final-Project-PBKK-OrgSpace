<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?= view('partials/page_header', ['title' => $title]) ?>
<div class="card"><div class="card-body">
    <form action="<?= site_url('rapat' . ($row ? '/' . $row['id'] : '')) ?>" method="post" novalidate>
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Judul Rapat <span class="text-danger">*</span></label>
                <input name="judul" class="form-control<?= invalid('judul') ?>" value="<?= oldv('judul', $row['judul'] ?? '') ?>">
                <?= field_error('judul') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label">Departemen <span class="text-danger">*</span></label>
                <?php if (has_role('admin')) : ?>
                    <?= form_dropdown('departemen_id', ['' => '-- Pilih --'] + $departemen, oldv('departemen_id', $row['departemen_id'] ?? ''), 'class="form-select' . invalid('departemen_id') . '"') ?>
                <?php else : ?>
                    <input class="form-control" value="<?= esc($departemen[auth_user('departemen_id')] ?? '-') ?>" disabled>
                    <input type="hidden" name="departemen_id" value="<?= esc(auth_user('departemen_id')) ?>">
                <?php endif ?>
                <?= field_error('departemen_id') ?>
            </div>
            <div class="col-md-6">
                <label class="form-label">Program Kerja</label>
                <?= form_dropdown('program_kerja_id', ['' => 'Umum (tidak terkait proker)'] + $proker, oldv('program_kerja_id', $row['program_kerja_id'] ?? ''), 'class="form-select' . invalid('program_kerja_id') . '"') ?>
                <?= field_error('program_kerja_id') ?>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                <input type="date" name="tanggal" class="form-control<?= invalid('tanggal') ?>" value="<?= oldv('tanggal', $row['tanggal'] ?? date('Y-m-d')) ?>">
                <?= field_error('tanggal') ?>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label">Waktu <span class="text-danger">*</span></label>
                <input type="time" name="waktu" class="form-control<?= invalid('waktu') ?>" value="<?= oldv('waktu', isset($row) ? substr($row['waktu'], 0, 5) : '') ?>">
                <?= field_error('waktu') ?>
            </div>
            <div class="col-md-6">
                <label class="form-label">Lokasi <span class="text-danger">*</span></label>
                <input name="lokasi" class="form-control<?= invalid('lokasi') ?>" value="<?= oldv('lokasi', $row['lokasi'] ?? '') ?>" placeholder="mis. Ruang Himpunan / Zoom">
                <?= field_error('lokasi') ?>
            </div>
            <div class="col-12">
                <label class="form-label">Notulen</label>
                <textarea name="notulen" rows="5" class="form-control<?= invalid('notulen') ?>"><?= oldv('notulen', $row['notulen'] ?? '') ?></textarea>
                <?= field_error('notulen') ?>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
            <a href="<?= site_url('rapat') ?>" class="btn btn-light">Batal</a>
        </div>
    </form>
</div></div>
<?= $this->endSection() ?>
