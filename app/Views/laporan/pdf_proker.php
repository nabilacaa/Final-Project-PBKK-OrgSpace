<?= $this->extend('laporan/pdf_layout') ?>
<?= $this->section('isi') ?>
<div class="meta"><?= esc($departemen) ?> · Periode <?= tgl_indo($f['dari']) ?> – <?= tgl_indo($f['sampai']) ?><?= $f['status'] ? ' · Status: ' . esc(ucfirst($f['status'])) : '' ?><?= $f['tipe'] ? ' · ' . esc(ucfirst($f['tipe'])) : '' ?></div>
<table class="data">
    <thead><tr><th>No</th><th>Program Kerja</th><th>Dept.</th><th>Penanggung Jawab</th><th>Periode</th><th>Status</th><th class="r">Progres</th><th class="r">Rencana</th><th class="r">Realisasi</th></tr></thead>
    <tbody>
    <?php $tr = $tz = 0; ?>
    <?php if (! $rows) : ?><tr><td colspan="9" class="c">Tidak ada data pada periode ini.</td></tr><?php endif ?>
    <?php foreach ($rows as $i => $r) : $tr += $r['anggaran_rencana']; $tz += $r['realisasi']; ?>
        <tr>
            <td class="c"><?= $i + 1 ?></td><td><?= esc($r['nama']) ?></td><td><?= esc($r['singkatan']) ?></td><td><?= esc($r['pj_nama'] ?? '-') ?></td>
            <td><?= tgl_indo($r['tanggal_mulai']) ?> – <?= tgl_indo($r['tanggal_selesai']) ?></td><td><?= ucfirst($r['status']) ?></td>
            <td class="r"><?= $r['progres'] ?>%</td><td class="r"><?= rupiah($r['anggaran_rencana']) ?></td><td class="r"><?= rupiah($r['realisasi']) ?></td>
        </tr>
    <?php endforeach ?>
    <tr class="total"><td colspan="7">Total (<?= count($rows) ?> program kerja)</td><td class="r"><?= rupiah($tr) ?></td><td class="r"><?= rupiah($tz) ?></td></tr>
    </tbody>
</table>
<?php $st = array_count_values(array_column($rows, 'status')); ?>
<table class="ringkas">
    <?php foreach (['rencana', 'berjalan', 'selesai', 'batal'] as $s) : ?><tr><td><?= ucfirst($s) ?></td><td>: <?= $st[$s] ?? 0 ?> program kerja</td></tr><?php endforeach ?>
    <tr><td>Serapan anggaran</td><td>: <?= $tr > 0 ? round($tz / $tr * 100, 1) : 0 ?>%</td></tr>
</table>
<?= $this->endSection() ?>
