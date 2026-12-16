<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $kelola = can_manage($row['departemen_id']); ?>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <a href="<?= site_url('rapat') ?>" class="small text-decoration-none"><i class="bi bi-arrow-left"></i> Rapat</a>
        <h1 class="h4 mb-0"><?= esc($row['judul']) ?></h1>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?php if (has_role('admin', 'pengurus')) : ?>
            <a href="<?= site_url('laporan/presensi/' . $row['id']) ?>" target="_blank" class="btn btn-outline-danger btn-sm"><i class="bi bi-file-earmark-pdf me-1"></i>PDF Daftar Hadir</a>
        <?php endif ?>
        <?php if ($kelola) : ?>
            <form action="<?= site_url('rapat/' . $row['id'] . '/toggle') ?>" method="post">
                <?= csrf_field() ?>
                <button class="btn btn-sm <?= $row['presensi_dibuka'] ? 'btn-warning' : 'btn-success' ?>">
                    <i class="bi bi-<?= $row['presensi_dibuka'] ? 'lock' : 'unlock' ?> me-1"></i><?= $row['presensi_dibuka'] ? 'Tutup' : 'Buka' ?> Presensi
                </button>
            </form>
            <a href="<?= site_url('rapat/' . $row['id'] . '/edit') ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
        <?php endif ?>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card mb-3"><div class="card-body small">
            <dl class="row mb-0">
                <dt class="col-5">Departemen</dt><dd class="col-7"><?= esc($row['departemen'] ?? '-') ?></dd>
                <dt class="col-5">Program kerja</dt><dd class="col-7"><?= esc($row['proker'] ?? 'Umum') ?></dd>
                <dt class="col-5">Tanggal</dt><dd class="col-7"><?= tgl_indo($row['tanggal']) ?></dd>
                <dt class="col-5">Waktu</dt><dd class="col-7"><?= substr($row['waktu'], 0, 5) ?> WIB</dd>
                <dt class="col-5">Lokasi</dt><dd class="col-7"><?= esc($row['lokasi']) ?></dd>
                <dt class="col-5">Presensi</dt><dd class="col-7"><?= $row['presensi_dibuka'] ? '<span class="badge text-bg-success">Dibuka</span>' : '<span class="badge text-bg-secondary">Ditutup</span>' ?></dd>
            </dl>
            <hr>
            <div class="fw-semibold mb-1">Notulen</div>
            <div><?= nl2br(esc($row['notulen'] ?? 'Belum ada notulen.')) ?></div>
        </div></div>

        <!-- Presensi mandiri -->
        <div class="card"><div class="card-body">
            <h2 class="h6 fw-semibold">Presensi Saya</h2>
            <?php if ($saya) : ?>
                <p class="small mb-2">Status Anda: <?= status_badge($saya['status']) ?></p>
            <?php endif ?>
            <?php if ($row['presensi_dibuka']) : ?>
                <form action="<?= site_url('rapat/' . $row['id'] . '/hadir') ?>" method="post" novalidate>
                    <?= csrf_field() ?>
                    <?= form_dropdown('status', ['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit'], oldv('status', $saya['status'] ?? 'hadir'), 'class="form-select mb-2' . invalid('status') . '"') ?>
                    <input name="keterangan" class="form-control mb-1<?= invalid('keterangan') ?>" placeholder="Keterangan (wajib jika izin/sakit)" value="<?= oldv('keterangan') ?>">
                    <?= field_error('keterangan') ?>
                    <button class="btn btn-primary btn-sm w-100 mt-2"><i class="bi bi-check2-circle me-1"></i>Kirim Presensi</button>
                </form>
            <?php elseif (! $saya) : ?>
                <p class="small text-muted mb-0">Presensi belum dibuka oleh pengurus.</p>
            <?php endif ?>
        </div></div>
    </div>

    <div class="col-lg-8">
        <div class="card"><div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="h6 fw-semibold mb-0">Daftar Hadir (<?= count($presensi) ?>)</h2>
                <div class="d-flex gap-1">
                    <?php foreach (\App\Models\PresensiModel::STATUS as $s) : ?>
                        <span class="badge text-bg-light border"><?= ucfirst($s) ?>: <?= $rekap[$s] ?? 0 ?></span>
                    <?php endforeach ?>
                </div>
            </div>

            <?php if ($kelola) : ?>
                <form action="<?= site_url('rapat/' . $row['id'] . '/presensi') ?>" method="post" class="row g-2 mb-3" novalidate>
                    <?= csrf_field() ?>
                    <div class="col-md-4"><?= form_dropdown('user_id', ['' => '-- Pilih anggota --'] + $users, '', 'class="form-select form-select-sm' . invalid('user_id') . '"') ?><?= field_error('user_id') ?></div>
                    <div class="col-md-2"><?= form_dropdown('status', array_combine(\App\Models\PresensiModel::STATUS, array_map('ucfirst', \App\Models\PresensiModel::STATUS)), 'hadir', 'class="form-select form-select-sm"') ?></div>
                    <div class="col-md-4"><input name="keterangan" class="form-control form-control-sm" placeholder="Keterangan (opsional)"></div>
                    <div class="col-md-2"><button class="btn btn-primary btn-sm w-100">Catat</button></div>
                </form>
            <?php endif ?>

            <div class="table-responsive"><table class="table table-sm mb-0">
                <thead><tr><th>Nama</th><th>NRP</th><th>Dept.</th><th>Status</th><th>Keterangan</th><th>Waktu</th><?php if ($kelola) : ?><th></th><?php endif ?></tr></thead>
                <tbody>
                <?php if (! $presensi) : ?><tr><td colspan="7" class="text-center text-muted py-3">Belum ada presensi.</td></tr><?php endif ?>
                <?php foreach ($presensi as $p) : ?>
                    <tr>
                        <td><?= esc($p['nama']) ?></td><td><?= esc($p['nrp']) ?></td><td><?= esc($p['singkatan'] ?? '-') ?></td>
                        <td><?= status_badge($p['status']) ?></td><td class="small"><?= esc($p['keterangan'] ?? '-') ?></td>
                        <td class="small text-nowrap"><?= $p['waktu_presensi'] ? date('d/m H:i', strtotime($p['waktu_presensi'])) : '-' ?></td>
                        <?php if ($kelola) : ?>
                            <td><form action="<?= site_url('rapat/' . $row['id'] . '/presensi/' . $p['id'] . '/delete') ?>" method="post" data-confirm="Hapus presensi <?= esc($p['nama']) ?>?">
                                <?= csrf_field() ?><button class="btn btn-sm btn-link text-danger p-0"><i class="bi bi-x-circle"></i></button></form></td>
                        <?php endif ?>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table></div>
        </div></div>
    </div>
</div>
<?= $this->endSection() ?>
