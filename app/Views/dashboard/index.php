<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<h1 class="h4 mb-1">Dashboard</h1>
<p class="text-muted mb-4">Halo, <?= esc(auth_user('nama')) ?>. Berikut ringkasan organisasi saat ini.</p>

<div class="row g-3 mb-4">
    <?php
    $cards = [
        ['Anggota Aktif', $totalAnggota, 'people', 'primary'],
        ['Program Kerja', $totalProker, 'kanban', 'success'],
        ['Rapat Bulan Ini', $rapatBulanIni, 'calendar-check', 'warning'],
        ['Total Pengeluaran', rupiah($totalRealisasi), 'wallet2', 'danger'],
    ];
    foreach ($cards as [$label, $value, $icon, $color]) : ?>
        <div class="col-6 col-xl-3">
            <div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon bg-<?= $color ?>-subtle text-<?= $color ?>"><i class="bi bi-<?= $icon ?>"></i></div>
                <div class="min-vw-0">
                    <div class="text-muted small"><?= $label ?></div>
                    <div class="fs-5 fw-bold text-truncate"><?= $value ?></div>
                </div>
            </div></div>
        </div>
    <?php endforeach ?>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-5">
        <div class="card h-100"><div class="card-body">
            <h2 class="h6 fw-semibold">Status Program Kerja</h2>
            <div style="height: 260px;"><canvas id="chartStatus"></canvas></div>
        </div></div>
    </div>
    <div class="col-lg-7">
        <div class="card h-100"><div class="card-body">
            <h2 class="h6 fw-semibold">Anggaran Rencana vs Realisasi per Departemen</h2>
            <div style="height: 260px;"><canvas id="chartAnggaran"></canvas></div>
        </div></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card h-100"><div class="card-body">
            <h2 class="h6 fw-semibold mb-3">Kehadiran Rapat Saya</h2>
            <?php $totalP = array_sum($presensiSaya); ?>
            <?php foreach ($presensiSaya as $s => $n) : ?>
                <div class="d-flex justify-content-between small mb-1"><span><?= status_badge($s) ?></span><span><?= $n ?> rapat</span></div>
            <?php endforeach ?>
            <div class="mt-3 small text-muted">Persentase hadir:
                <strong><?= $totalP ? round($presensiSaya['hadir'] / $totalP * 100) : 0 ?>%</strong></div>
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100"><div class="card-body">
            <h2 class="h6 fw-semibold mb-3">Rapat Mendatang</h2>
            <?php if (! $rapatMendatang) : ?><p class="text-muted small mb-0">Belum ada rapat terjadwal.</p><?php endif ?>
            <ul class="list-unstyled mb-0">
                <?php foreach ($rapatMendatang as $r) : ?>
                    <li class="mb-2">
                        <a href="<?= site_url('rapat/' . $r['id']) ?>" class="fw-semibold text-decoration-none"><?= esc($r['judul']) ?></a>
                        <div class="small text-muted"><?= tgl_indo($r['tanggal']) ?>, <?= substr($r['waktu'], 0, 5) ?> · <?= esc($r['singkatan'] ?? '-') ?></div>
                    </li>
                <?php endforeach ?>
            </ul>
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100"><div class="card-body">
            <h2 class="h6 fw-semibold mb-3">Program Kerja Berjalan</h2>
            <?php if (! $prokerBerjalan) : ?><p class="text-muted small mb-0">Tidak ada program kerja berjalan.</p><?php endif ?>
            <?php foreach ($prokerBerjalan as $p) : ?>
                <div class="mb-3">
                    <div class="d-flex justify-content-between small">
                        <a href="<?= site_url('proker/' . $p['id']) ?>" class="text-decoration-none"><?= esc($p['nama']) ?></a>
                        <span><?= $p['progres'] ?>%</span>
                    </div>
                    <div class="progress" style="height: 6px;"><div class="progress-bar" style="width: <?= $p['progres'] ?>%"></div></div>
                </div>
            <?php endforeach ?>
        </div></div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/chartjs/chart.umd.min.js') ?>"></script>
<script>
    const status = <?= json_encode($chartStatus) ?>;
    new Chart(document.getElementById('chartStatus'), {
        type: 'doughnut',
        data: {
            labels: ['Rencana', 'Berjalan', 'Selesai', 'Batal'],
            datasets: [{ data: Object.values(status), backgroundColor: ['#9ca3af', '#3b82f6', '#22c55e', '#ef4444'] }]
        },
        options: { maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
    });

    const ang = <?= json_encode($chartAnggaran) ?>;
    new Chart(document.getElementById('chartAnggaran'), {
        type: 'bar',
        data: {
            labels: ang.map(r => r.singkatan),
            datasets: [
                { label: 'Rencana', data: ang.map(r => +r.rencana), backgroundColor: '#a5b4fc' },
                { label: 'Realisasi', data: ang.map(r => +r.realisasi), backgroundColor: '#4f46e5' }
            ]
        },
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } },
            scales: { y: { ticks: { callback: v => 'Rp' + (v / 1e6) + ' jt' } } }
        }
    });
</script>
<?= $this->endSection() ?>
