<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <a href="<?= site_url('proker') ?>" class="small text-decoration-none"><i class="bi bi-arrow-left"></i> Program Kerja</a>
        <h1 class="h4 mb-0"><?= esc($row['nama']) ?></h1>
    </div>
    <?php if (can_manage($row['departemen_id'])) : ?>
        <a href="<?= site_url('proker/' . $row['id'] . '/edit') ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil me-1"></i>Edit</a>
    <?php endif ?>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card h-100"><div class="card-body">
            <dl class="row mb-0 small">
                <dt class="col-5">Departemen</dt><dd class="col-7"><?= esc($row['departemen']) ?></dd>
                <dt class="col-5">Penanggung jawab</dt><dd class="col-7"><?= esc($row['pj_nama'] ?? '-') ?></dd>
                <dt class="col-5">Periode</dt><dd class="col-7"><?= tgl_indo($row['tanggal_mulai']) ?> – <?= tgl_indo($row['tanggal_selesai']) ?></dd>
                <dt class="col-5">Status</dt><dd class="col-7"><?= status_badge($row['status']) ?></dd>
                <dt class="col-5">Progres</dt><dd class="col-7"><div class="progress" style="height:8px"><div class="progress-bar" style="width:<?= $row['progres'] ?>%"></div></div><?= $row['progres'] ?>%</dd>
                <dt class="col-5">Rencana anggaran</dt><dd class="col-7"><?= rupiah($row['anggaran_rencana']) ?></dd>
                <dt class="col-5">Realisasi</dt><dd class="col-7"><?= rupiah($row['realisasi']) ?>
                    <?php if ($row['anggaran_rencana'] > 0) : ?><span class="text-muted">(<?= round($row['realisasi'] / $row['anggaran_rencana'] * 100) ?>%)</span><?php endif ?></dd>
            </dl>
            <hr>
            <p class="small mb-0"><?= nl2br(esc($row['deskripsi'] ?? 'Tidak ada deskripsi.')) ?></p>
        </div></div>
    </div>
    <div class="col-lg-7">
        <div class="card mb-3"><div class="card-body">
            <h2 class="h6 fw-semibold">Rapat Terkait</h2>
            <?php if (! $rapat) : ?><p class="small text-muted mb-0">Belum ada rapat.</p><?php endif ?>
            <ul class="list-unstyled mb-0 small">
                <?php foreach ($rapat as $r) : ?>
                    <li class="mb-1"><a href="<?= site_url('rapat/' . $r['id']) ?>"><?= esc($r['judul']) ?></a> · <?= tgl_indo($r['tanggal']) ?> · <?= $r['jumlah_hadir'] ?> hadir</li>
                <?php endforeach ?>
            </ul>
        </div></div>
        <div class="card"><div class="card-body">
            <h2 class="h6 fw-semibold">Transaksi Anggaran</h2>
            <?php if (! $anggaran) : ?><p class="small text-muted mb-0">Belum ada transaksi.</p><?php else : ?>
            <div class="table-responsive"><table class="table table-sm mb-0 small">
                <thead><tr><th>Tanggal</th><th>Keterangan</th><th>Jenis</th><th class="text-end">Jumlah</th></tr></thead>
                <tbody>
                <?php foreach ($anggaran as $a) : ?>
                    <tr><td class="text-nowrap"><?= tgl_indo($a['tanggal']) ?></td><td><?= esc($a['keterangan']) ?></td><td><?= status_badge($a['jenis']) ?></td><td class="text-end"><?= rupiah($a['jumlah']) ?></td></tr>
                <?php endforeach ?>
                </tbody>
            </table></div>
            <?php endif ?>
        </div></div>
    </div>
</div>
<?= $this->endSection() ?>
