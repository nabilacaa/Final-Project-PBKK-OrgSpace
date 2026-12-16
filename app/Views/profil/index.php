<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?= view('partials/page_header', ['title' => $title]) ?>
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card"><div class="card-body">
            <h2 class="h6 fw-semibold mb-3">Data Diri</h2>
            <form action="<?= site_url('profil') ?>" method="post" novalidate>
                <?= csrf_field() ?>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">NRP</label><input class="form-control" value="<?= esc($row['nrp']) ?>" disabled></div>
                    <div class="col-md-6"><label class="form-label">Departemen / Jabatan</label><input class="form-control" value="<?= esc(($dept['nama'] ?? '-') . ' / ' . ($row['jabatan'] ?? '-')) ?>" disabled></div>
                    <div class="col-md-6">
                        <label class="form-label">Nama <span class="text-danger">*</span></label>
                        <input name="nama" class="form-control<?= invalid('nama') ?>" value="<?= oldv('nama', $row['nama']) ?>">
                        <?= field_error('nama') ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control<?= invalid('email') ?>" value="<?= oldv('email', $row['email']) ?>">
                        <?= field_error('email') ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">No. HP</label>
                        <input name="no_hp" class="form-control<?= invalid('no_hp') ?>" value="<?= oldv('no_hp', $row['no_hp'] ?? '') ?>">
                        <?= field_error('no_hp') ?>
                    </div>
                    <div class="col-md-6"><label class="form-label">Role</label><div class="pt-2"><?= status_badge($row['role']) ?></div></div>
                </div>
                <button class="btn btn-primary mt-4"><i class="bi bi-save me-1"></i>Simpan Profil</button>
            </form>
        </div></div>
    </div>
    <div class="col-lg-5">
        <div class="card"><div class="card-body">
            <h2 class="h6 fw-semibold mb-3">Ganti Password</h2>
            <form action="<?= site_url('profil/password') ?>" method="post" novalidate>
                <?= csrf_field() ?>
                <?php foreach (['password_lama' => 'Password Lama', 'password_baru' => 'Password Baru', 'konfirmasi_password' => 'Konfirmasi Password Baru'] as $n => $l) : ?>
                    <div class="mb-3">
                        <label class="form-label"><?= $l ?></label>
                        <input type="password" name="<?= $n ?>" class="form-control<?= invalid($n) ?>">
                        <?= field_error($n) ?>
                    </div>
                <?php endforeach ?>
                <button class="btn btn-outline-primary"><i class="bi bi-key me-1"></i>Ganti Password</button>
            </form>
        </div></div>
    </div>
</div>
<?= $this->endSection() ?>
