<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?= view('partials/page_header', ['title' => $title]) ?>
<div class="card"><div class="card-body">
    <form action="<?= site_url('anggota' . ($row ? '/' . $row['id'] : '')) ?>" method="post" novalidate>
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input name="nama" class="form-control<?= invalid('nama') ?>" value="<?= oldv('nama', $row['nama'] ?? '') ?>">
                <?= field_error('nama') ?>
            </div>
            <div class="col-md-6">
                <label class="form-label">NRP <span class="text-danger">*</span></label>
                <input name="nrp" inputmode="numeric" class="form-control<?= invalid('nrp') ?>" value="<?= oldv('nrp', $row['nrp'] ?? '') ?>">
                <?= field_error('nrp') ?>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control<?= invalid('email') ?>" value="<?= oldv('email', $row['email'] ?? '') ?>">
                <?= field_error('email') ?>
            </div>
            <div class="col-md-6">
                <label class="form-label">Password <?= $row ? '<small class="text-muted">(kosongkan jika tidak diubah)</small>' : '<span class="text-danger">*</span>' ?></label>
                <input type="password" name="password" class="form-control<?= invalid('password') ?>" autocomplete="new-password">
                <?= field_error('password') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label">Role <span class="text-danger">*</span></label>
                <?= form_dropdown('role', ['anggota' => 'Anggota', 'pengurus' => 'Pengurus', 'admin' => 'Admin'], oldv('role', $row['role'] ?? 'anggota'), 'class="form-select' . invalid('role') . '"') ?>
                <?= field_error('role') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label">Departemen <span class="text-danger">*</span></label>
                <?= form_dropdown('departemen_id', ['' => '-- Pilih --'] + $departemen, oldv('departemen_id', $row['departemen_id'] ?? ''), 'class="form-select' . invalid('departemen_id') . '"') ?>
                <?= field_error('departemen_id') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label">Jabatan</label>
                <input name="jabatan" class="form-control<?= invalid('jabatan') ?>" value="<?= oldv('jabatan', $row['jabatan'] ?? '') ?>" placeholder="mis. Staf">
                <?= field_error('jabatan') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label">Angkatan</label>
                <input type="number" name="angkatan" class="form-control<?= invalid('angkatan') ?>" value="<?= oldv('angkatan', $row['angkatan'] ?? '') ?>">
                <?= field_error('angkatan') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label">No. HP</label>
                <input name="no_hp" inputmode="tel" class="form-control<?= invalid('no_hp') ?>" value="<?= oldv('no_hp', $row['no_hp'] ?? '') ?>">
                <?= field_error('no_hp') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label">Status <span class="text-danger">*</span></label>
                <?= form_dropdown('status', ['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'], oldv('status', $row['status'] ?? 'aktif'), 'class="form-select' . invalid('status') . '"') ?>
                <?= field_error('status') ?>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
            <a href="<?= site_url('anggota') ?>" class="btn btn-light">Batal</a>
        </div>
    </form>
</div></div>
<?= $this->endSection() ?>
