<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?= view('partials/page_header', ['title' => $title, 'pdf' => 'anggaran', 'f' => $f, 'action' => ['anggaran/new', 'Tambah Transaksi']]) ?>

<div class="row g-3 mb-3">
    <?php foreach ([['Pemasukan', $summary['masuk'], 'success', 'arrow-down-circle'], ['Pengeluaran', $summary['keluar'], 'danger', 'arrow-up-circle'], ['Saldo', $summary['masuk'] - $summary['keluar'], 'primary', 'wallet2']] as [$l, $v, $c, $i]) : ?>
        <div class="col-md-4"><div class="card"><div class="card-body d-flex align-items-center gap-3">
            <div class="stat-icon bg-<?= $c ?>-subtle text-<?= $c ?>"><i class="bi bi-<?= $i ?>"></i></div>
            <div><div class="small text-muted"><?= $l ?> (sesuai filter)</div><div class="fs-5 fw-bold"><?= rupiah($v) ?></div></div>
        </div></div></div>
    <?php endforeach ?>
</div>

<form class="card card-body mb-3" method="get">
    <div class="row g-2">
        <div class="col-md-3"><input type="search" name="q" value="<?= esc($f['q']) ?>" class="form-control" placeholder="Cari keterangan, kategori..."></div>
        <div class="col-6 col-md-2"><?= form_dropdown('departemen_id', ['' => 'Semua dept.'] + $departemen, $f['departemen_id'], 'class="form-select"') ?></div>
        <div class="col-6 col-md-2"><?= form_dropdown('jenis', ['' => 'Semua jenis', 'pemasukan' => 'Pemasukan', 'pengeluaran' => 'Pengeluaran'], $f['jenis'], 'class="form-select"') ?></div>
        <div class="col-6 col-md-2"><input type="date" name="dari" value="<?= esc($f['dari']) ?>" class="form-control" title="Dari tanggal"></div>
        <div class="col-6 col-md-2"><input type="date" name="sampai" value="<?= esc($f['sampai']) ?>" class="form-control" title="Sampai tanggal"></div>
        <div class="col-md-1 d-flex gap-1">
            <button class="btn btn-primary flex-fill" title="Filter"><i class="bi bi-funnel"></i></button>
            <a href="<?= site_url('anggaran') ?>" class="btn btn-light" title="Reset"><i class="bi bi-x-lg"></i></a>
        </div>
    </div>
</form>

<div class="card"><div class="table-responsive">
    <table class="table table-hover mb-0">
        <thead><tr><th>Tanggal</th><th>Keterangan</th><th>Program Kerja</th><th>Kategori</th><th>Jenis</th><th class="text-end">Jumlah</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        <?php if (! $rows) : ?><tr><td colspan="7" class="text-center text-muted py-4">Data tidak ditemukan.</td></tr><?php endif ?>
        <?php foreach ($rows as $r) : ?>
            <tr>
                <td class="text-nowrap small"><?= tgl_indo($r['tanggal']) ?></td>
                <td><?= esc($r['keterangan']) ?></td>
                <td class="small"><a href="<?= site_url('proker/' . $r['program_kerja_id']) ?>" class="text-decoration-none"><?= esc($r['proker']) ?></a> <span class="text-muted">(<?= esc($r['singkatan']) ?>)</span></td>
                <td class="small"><?= esc($r['kategori']) ?></td>
                <td><?= status_badge($r['jenis']) ?></td>
                <td class="text-end text-nowrap fw-semibold"><?= rupiah($r['jumlah']) ?></td>
                <td class="text-end text-nowrap">
                    <?php if (can_manage($r['departemen_id'])) : ?>
                        <a href="<?= site_url('anggaran/' . $r['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form action="<?= site_url('anggaran/' . $r['id'] . '/delete') ?>" method="post" class="d-inline" data-confirm="Hapus transaksi ini?">
                            <?= csrf_field() ?><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    <?php endif ?>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div></div>
<div class="mt-3"><?= $pager->links() ?></div>
<?= $this->endSection() ?>
