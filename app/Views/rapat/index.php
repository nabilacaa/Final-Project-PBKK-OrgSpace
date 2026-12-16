<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?= view('partials/page_header', ['title' => $title, 'pdf' => 'rapat', 'f' => $f, 'action' => has_role('admin', 'pengurus') ? ['rapat/new', 'Tambah Rapat'] : null]) ?>

<form class="card card-body mb-3" method="get">
    <div class="row g-2">
        <div class="col-md-4"><input type="search" name="q" value="<?= esc($f['q']) ?>" class="form-control" placeholder="Cari judul atau lokasi rapat..."></div>
        <div class="col-md-2"><?= form_dropdown('departemen_id', ['' => 'Semua departemen'] + $departemen, $f['departemen_id'], 'class="form-select"') ?></div>
        <div class="col-6 col-md-2"><input type="date" name="dari" value="<?= esc($f['dari']) ?>" class="form-control" title="Dari tanggal"></div>
        <div class="col-6 col-md-2"><input type="date" name="sampai" value="<?= esc($f['sampai']) ?>" class="form-control" title="Sampai tanggal"></div>
        <div class="col-md-2 d-flex gap-2">
            <button class="btn btn-primary flex-fill"><i class="bi bi-funnel"></i> Filter</button>
            <a href="<?= site_url('rapat') ?>" class="btn btn-light">Reset</a>
        </div>
    </div>
</form>

<div class="card"><div class="table-responsive">
    <table class="table table-hover mb-0">
        <thead><tr><th>Rapat</th><th>Dept.</th><th>Waktu</th><th>Lokasi</th><th>Hadir</th><th>Presensi</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        <?php if (! $rows) : ?><tr><td colspan="7" class="text-center text-muted py-4">Data tidak ditemukan.</td></tr><?php endif ?>
        <?php foreach ($rows as $r) : ?>
            <tr>
                <td><a href="<?= site_url('rapat/' . $r['id']) ?>" class="fw-semibold text-decoration-none"><?= esc($r['judul']) ?></a>
                    <div class="small text-muted"><?= esc($r['proker'] ?? 'Umum') ?></div></td>
                <td><?= esc($r['singkatan'] ?? '-') ?></td>
                <td class="small text-nowrap"><?= tgl_indo($r['tanggal']) ?><br><?= substr($r['waktu'], 0, 5) ?> WIB</td>
                <td class="small"><?= esc($r['lokasi']) ?></td>
                <td><?= $r['jumlah_hadir'] ?></td>
                <td><?= $r['presensi_dibuka'] ? '<span class="badge text-bg-success">Dibuka</span>' : '<span class="badge text-bg-secondary">Ditutup</span>' ?></td>
                <td class="text-end text-nowrap">
                    <a href="<?= site_url('rapat/' . $r['id']) ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                    <?php if (can_manage($r['departemen_id'])) : ?>
                        <a href="<?= site_url('rapat/' . $r['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form action="<?= site_url('rapat/' . $r['id'] . '/delete') ?>" method="post" class="d-inline" data-confirm="Hapus rapat <?= esc($r['judul']) ?> beserta presensinya?">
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
