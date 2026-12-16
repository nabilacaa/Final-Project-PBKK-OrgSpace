<?= $this->extend('laporan/pdf_layout') ?>
<?= $this->section('isi') ?>
<div class="meta"><?= esc($departemen) ?> · Periode <?= tgl_indo($f['dari']) ?> – <?= tgl_indo($f['sampai']) ?><?= $f['status'] ? ' · Status: ' . esc(ucfirst($f['status'])) : '' ?><?= $f['tipe'] ? ' · ' . esc(ucfirst($f['tipe'])) : '' ?></div>
<table class="data">
    <thead><tr><th>No</th><th>Tanggal</th><th>Keterangan</th><th>Program Kerja</th><th>Kategori</th><th class="r">Pemasukan</th><th class="r">Pengeluaran</th></tr></thead>
    <tbody>
    <?php $m = $k = 0; ?>
    <?php if (! $rows) : ?><tr><td colspan="7" class="c">Tidak ada data pada periode ini.</td></tr><?php endif ?>
    <?php foreach ($rows as $i => $r) : $masuk = $r['jenis'] === 'pemasukan'; $masuk ? $m += $r['jumlah'] : $k += $r['jumlah']; ?>
        <tr>
            <td class="c"><?= $i + 1 ?></td><td><?= tgl_indo($r['tanggal']) ?></td><td><?= esc($r['keterangan']) ?></td>
            <td><?= esc($r['proker']) ?> (<?= esc($r['singkatan']) ?>)</td><td><?= esc($r['kategori']) ?></td>
            <td class="r"><?= $masuk ? rupiah($r['jumlah']) : '-' ?></td><td class="r"><?= $masuk ? '-' : rupiah($r['jumlah']) ?></td>
        </tr>
    <?php endforeach ?>
    <tr class="total"><td colspan="5">Total</td><td class="r"><?= rupiah($m) ?></td><td class="r"><?= rupiah($k) ?></td></tr>
    </tbody>
</table>
<table class="ringkas">
    <tr><td>Total pemasukan</td><td>: <?= rupiah($m) ?></td></tr>
    <tr><td>Total pengeluaran</td><td>: <?= rupiah($k) ?></td></tr>
    <tr><td><strong>Saldo</strong></td><td>: <strong><?= rupiah($m - $k) ?></strong></td></tr>
</table>
<?= $this->endSection() ?>
