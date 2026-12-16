<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?= view('partials/page_header', ['title' => $title, 'action' => has_role('admin') ? ['anggota/new', 'Tambah Anggota'] : null]) ?>

<form class="card card-body mb-3" method="get">
    <div class="row g-2">
        <div class="col-md-4"><input type="search" name="q" value="<?= esc($f['q']) ?>" class="form-control" placeholder="Cari nama, NRP, atau email..."></div>
        <div class="col-6 col-md-2"><?= form_dropdown('departemen_id', ['' => 'Semua departemen'] + $departemen, $f['departemen_id'], 'class="form-select"') ?></div>
        <div class="col-6 col-md-2"><?= form_dropdown('role', ['' => 'Semua role', 'admin' => 'Admin', 'pengurus' => 'Pengurus', 'anggota' => 'Anggota'], $f['role'], 'class="form-select"') ?></div>
        <div class="col-6 col-md-2"><?= form_dropdown('status', ['' => 'Semua status', 'aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'], $f['status'], 'class="form-select"') ?></div>
        <div class="col-6 col-md-2 d-flex gap-2">
            <button class="btn btn-primary flex-fill"><i class="bi bi-funnel"></i> Filter</button>
            <a href="<?= site_url('anggota') ?>" class="btn btn-light">Reset</a>
        </div>
    </div>
</form>

<div class="card"><div class="table-responsive">
    <table class="table table-hover mb-0">
        <thead><tr><th>#</th><th>Nama</th><th>NRP</th><th>Departemen</th><th>Jabatan</th><th>Role</th><th>Status</th><?php if (has_role('admin')) : ?><th class="text-end">Aksi</th><?php endif ?></tr></thead>
        <tbody>
        <?php if (! $rows) : ?><tr><td colspan="8" class="text-center text-muted py-4">Data tidak ditemukan.</td></tr><?php endif ?>
        <?php foreach ($rows as $i => $r) : ?>
            <tr>
                <td><?= $i + 1 + ($pager->getCurrentPage() - 1) * $pager->getPerPage() ?></td>
                <td><div class="fw-semibold"><?= esc($r['nama']) ?></div><div class="small text-muted"><?= esc($r['email']) ?></div></td>
                <td><?= esc($r['nrp']) ?></td>
                <td><?= esc($r['singkatan'] ?? '-') ?></td>
                <td><?= esc($r['jabatan'] ?? '-') ?></td>
                <td><?= status_badge($r['role']) ?></td>
                <td><?= status_badge($r['status']) ?></td>
                <?php if (has_role('admin')) : ?>
                <td class="text-end text-nowrap">
                    <a href="<?= site_url('anggota/' . $r['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                    <form action="<?= site_url('anggota/' . $r['id'] . '/delete') ?>" method="post" class="d-inline" data-confirm="Hapus anggota <?= esc($r['nama']) ?>?">
                        <?= csrf_field() ?><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
                <?php endif ?>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div></div>
<div class="mt-3"><?= $pager->links() ?></div>
<?= $this->endSection() ?>
