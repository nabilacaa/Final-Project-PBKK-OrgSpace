<?= $this->extend('laporan/pdf_layout') ?>
<?= $this->section('isi') ?>
<table class="ringkas" style="width:100%; margin: 0 0 10px;">
    <tr><td style="width:110px">Rapat</td><td>: <?= esc($rapat['judul']) ?></td></tr>
    <tr><td>Departemen</td><td>: <?= esc($rapat['departemen'] ?? '-') ?></td></tr>
    <tr><td>Program kerja</td><td>: <?= esc($rapat['proker'] ?? 'Umum') ?></td></tr>
    <tr><td>Hari, tanggal</td><td>: <?= tgl_indo($rapat['tanggal']) ?>, pukul <?= substr($rapat['waktu'], 0, 5) ?> WIB</td></tr>
    <tr><td>Lokasi</td><td>: <?= esc($rapat['lokasi']) ?></td></tr>
</table>
<table class="data">
    <thead><tr><th>No</th><th>Nama</th><th>NRP</th><th>Dept.</th><th>Status</th><th>Keterangan</th><th>Waktu Presensi</th></tr></thead>
    <tbody>
    <?php if (! $presensi) : ?><tr><td colspan="7" class="c">Belum ada presensi.</td></tr><?php endif ?>
    <?php foreach ($presensi as $i => $p) : ?>
        <tr>
            <td class="c"><?= $i + 1 ?></td><td><?= esc($p['nama']) ?></td><td><?= esc($p['nrp']) ?></td><td><?= esc($p['singkatan'] ?? '-') ?></td>
            <td><?= ucfirst($p['status']) ?></td><td><?= esc($p['keterangan'] ?? '-') ?></td>
            <td><?= $p['waktu_presensi'] ? date('d/m/Y H:i', strtotime($p['waktu_presensi'])) : '-' ?></td>
        </tr>
    <?php endforeach ?>
    </tbody>
</table>
<?php $rk = array_count_values(array_column($presensi, 'status')); ?>
<table class="ringkas">
    <?php foreach (['hadir', 'izin', 'sakit', 'alpa'] as $s) : ?><tr><td><?= ucfirst($s) ?></td><td>: <?= $rk[$s] ?? 0 ?> orang</td></tr><?php endforeach ?>
</table>
<div style="clear:both"></div>
<p style="margin-top: 70px;"><strong>Notulen:</strong><br><?= nl2br(esc($rapat['notulen'] ?? '-')) ?></p>
<?= $this->endSection() ?>
