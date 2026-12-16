<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?= view('partials/page_header', ['title' => $title, 'pdf' => 'proker', 'f' => $f, 'action' => has_role('admin', 'pengurus') ? ['proker/new', 'Tambah Program Kerja'] : null]) ?>

<form class="card card-body mb-3" method="get">
    <div class="row g-2">
        <div class="col-md-3"><input type="search" name="q" value="<?= esc($f['q']) ?>" class="form-control" placeholder="Cari program kerja..."></div>
        <div class="col-6 col-md-2"><?= form_dropdown('departemen_id', ['' => 'Semua departemen'] + $departemen, $f['departemen_id'], 'class="form-select"') ?></div>
        <div class="col-6 col-md-2"><?= form_dropdown('status', ['' => 'Semua status', 'rencana' => 'Rencana', 'berjalan' => 'Berjalan', 'selesai' => 'Selesai', 'batal' => 'Batal'], $f['status'], 'class="form-select"') ?></div>
        <div class="col-6 col-md-2"><input type="date" name="dari" value="<?= esc($f['dari']) ?>" class="form-control" title="Periode dari"></div>
        <div class="col-6 col-md-2"><input type="date" name="sampai" value="<?= esc($f['sampai']) ?>" class="form-control" title="Periode sampai"></div>
        <div class="col-md-1 d-flex gap-1">
            <button class="btn btn-primary flex-fill" title="Filter"><i class="bi bi-funnel"></i></button>
            <a href="<?= site_url('proker') ?>" class="btn btn-light" title="Reset"><i class="bi bi-x-lg"></i></a>
        </div>
    </div>
</form>

<div class="card"><div class="table-responsive">
    <table class="table table-hover mb-0">
        <thead><tr><th>Program Kerja</th><th>Dept.</th><th>Periode</th><th>Status</th><th style="min-width:120px">Progres</th><th>Anggaran</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        <?php if (! $rows) : ?><tr><td colspan="7" class="text-center text-muted py-4">Data tidak ditemukan.</td></tr><?php endif ?>
        <?php foreach ($rows as $r) : ?>
            <tr>
                <td><a href="<?= site_url('proker/' . $r['id']) ?>" class="fw-semibold text-decoration-none"><?= esc($r['nama']) ?></a>
                    <div class="small text-muted">PJ: <?= esc($r['pj_nama'] ?? '-') ?></div></td>
                <td><?= esc($r['singkatan']) ?></td>
                <td class="small text-nowrap"><?= tgl_indo($r['tanggal_mulai']) ?> –<br><?= tgl_indo($r['tanggal_selesai']) ?></td>
                <td><?= status_badge($r['status']) ?></td>
                <td><div class="progress" style="height:6px"><div class="progress-bar" style="width:<?= $r['progres'] ?>%"></div></div><small><?= $r['progres'] ?>%</small></td>
                <td class="small text-nowrap"><?= rupiah($r['realisasi']) ?><br><span class="text-muted">dari <?= rupiah($r['anggaran_rencana']) ?></span></td>
                <td class="text-end text-nowrap">
                    <a href="<?= site_url('proker/' . $r['id']) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                    <?php if (can_manage($r['departemen_id'])) : ?>
                        <a href="<?= site_url('proker/' . $r['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form action="<?= site_url('proker/' . $r['id'] . '/delete') ?>" method="post" class="d-inline" data-confirm="Hapus program kerja <?= esc($r['nama']) ?>? Data anggaran terkait ikut terhapus.">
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
