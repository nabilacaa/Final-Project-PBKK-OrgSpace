<?= $this->extend('laporan/pdf_layout') ?>
<?= $this->section('isi') ?>
<div class="meta"><?= esc($departemen) ?> · Periode <?= tgl_indo($f['dari']) ?> – <?= tgl_indo($f['sampai']) ?><?= $f['status'] ? ' · Status: ' . esc(ucfirst($f['status'])) : '' ?><?= $f['tipe'] ? ' · ' . esc(ucfirst($f['tipe'])) : '' ?></div>
<table class="data">
    <thead><tr><th>No</th><th>Tanggal</th><th>Waktu</th><th>Judul Rapat</th><th>Dept.</th><th>Program Kerja</th><th>Lokasi</th><th class="r">Hadir</th><th class="r">Tercatat</th></tr></thead>
    <tbody>
    <?php $th = $tp = 0; ?>
    <?php if (! $rows) : ?><tr><td colspan="9" class="c">Tidak ada data pada periode ini.</td></tr><?php endif ?>
    <?php foreach ($rows as $i => $r) : $th += $r['jumlah_hadir']; $tp += $r['jumlah_presensi']; ?>
        <tr>
            <td class="c"><?= $i + 1 ?></td><td><?= tgl_indo($r['tanggal']) ?></td><td><?= substr($r['waktu'], 0, 5) ?></td><td><?= esc($r['judul']) ?></td>
            <td><?= esc($r['singkatan'] ?? '-') ?></td><td><?= esc($r['proker'] ?? 'Umum') ?></td><td><?= esc($r['lokasi']) ?></td>
            <td class="r"><?= $r['jumlah_hadir'] ?></td><td class="r"><?= $r['jumlah_presensi'] ?></td>
        </tr>
    <?php endforeach ?>
    <tr class="total"><td colspan="7">Total (<?= count($rows) ?> rapat)</td><td class="r"><?= $th ?></td><td class="r"><?= $tp ?></td></tr>
    </tbody>
</table>
<table class="ringkas"><tr><td>Tingkat kehadiran</td><td>: <?= $tp > 0 ? round($th / $tp * 100, 1) : 0 ?>% dari presensi tercatat</td></tr></table>
<?= $this->endSection() ?>
