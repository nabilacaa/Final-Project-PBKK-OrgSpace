<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?= view('partials/page_header', ['title' => $title]) ?>
<div class="card"><div class="card-body">
    <form action="<?= site_url('proker' . ($row ? '/' . $row['id'] : '')) ?>" method="post" novalidate>
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Nama Program Kerja <span class="text-danger">*</span></label>
                <input name="nama" class="form-control<?= invalid('nama') ?>" value="<?= oldv('nama', $row['nama'] ?? '') ?>">
                <?= field_error('nama') ?>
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
            <div class="col-12">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="form-control<?= invalid('deskripsi') ?>"><?= oldv('deskripsi', $row['deskripsi'] ?? '') ?></textarea>
                <?= field_error('deskripsi') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label">Penanggung Jawab <span class="text-danger">*</span></label>
                <?= form_dropdown('penanggung_jawab', ['' => '-- Pilih --'] + $users, oldv('penanggung_jawab', $row['penanggung_jawab'] ?? ''), 'class="form-select' . invalid('penanggung_jawab') . '"') ?>
                <?= field_error('penanggung_jawab') ?>
            </div>
            <div class="col-6 col-md-4">
                <label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_mulai" class="form-control<?= invalid('tanggal_mulai') ?>" value="<?= oldv('tanggal_mulai', $row['tanggal_mulai'] ?? '') ?>">
                <?= field_error('tanggal_mulai') ?>
            </div>
            <div class="col-6 col-md-4">
                <label class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_selesai" class="form-control<?= invalid('tanggal_selesai') ?>" value="<?= oldv('tanggal_selesai', $row['tanggal_selesai'] ?? '') ?>">
                <?= field_error('tanggal_selesai') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label">Rencana Anggaran (Rp) <span class="text-danger">*</span></label>
                <input type="number" min="0" name="anggaran_rencana" class="form-control<?= invalid('anggaran_rencana') ?>" value="<?= oldv('anggaran_rencana', isset($row) ? (int) $row['anggaran_rencana'] : '0') ?>">
                <?= field_error('anggaran_rencana') ?>
            </div>
            <div class="col-6 col-md-4">
                <label class="form-label">Status <span class="text-danger">*</span></label>
                <?= form_dropdown('status', ['rencana' => 'Rencana', 'berjalan' => 'Berjalan', 'selesai' => 'Selesai', 'batal' => 'Batal'], oldv('status', $row['status'] ?? 'rencana'), 'class="form-select' . invalid('status') . '"') ?>
                <?= field_error('status') ?>
            </div>
            <div class="col-6 col-md-4">
                <label class="form-label">Progres (%) <span class="text-danger">*</span></label>
                <input type="number" min="0" max="100" name="progres" class="form-control<?= invalid('progres') ?>" value="<?= oldv('progres', $row['progres'] ?? '0') ?>">
                <?= field_error('progres') ?>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
            <a href="<?= site_url('proker') ?>" class="btn btn-light">Batal</a>
        </div>
    </form>
</div></div>
<?= $this->endSection() ?>
