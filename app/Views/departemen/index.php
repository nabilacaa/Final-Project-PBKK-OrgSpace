<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?= view('partials/page_header', ['title' => $title, 'action' => ['departemen/new', 'Tambah Departemen']]) ?>

<form class="card card-body mb-3" method="get">
    <div class="row g-2">
        <div class="col-md-9"><input type="search" name="q" value="<?= esc($f['q']) ?>" class="form-control" placeholder="Cari nama atau singkatan departemen..."></div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-primary flex-fill"><i class="bi bi-search me-1"></i>Cari</button>
            <a href="<?= site_url('departemen') ?>" class="btn btn-light">Reset</a>
        </div>
    </div>
</form>

<div class="card"><div class="table-responsive">
    <table class="table table-hover mb-0">
        <thead><tr><th>#</th><th>Singkatan</th><th>Nama</th><th>Deskripsi</th><th>Anggota</th><th>Proker</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        <?php if (! $rows) : ?><tr><td colspan="7" class="text-center text-muted py-4">Data tidak ditemukan.</td></tr><?php endif ?>
        <?php foreach ($rows as $i => $r) : ?>
            <tr>
                <td><?= $i + 1 + ($pager->getCurrentPage() - 1) * $pager->getPerPage() ?></td>
                <td><span class="badge text-bg-primary"><?= esc($r['singkatan']) ?></span></td>
                <td class="fw-semibold"><?= esc($r['nama']) ?></td>
                <td class="small text-muted"><?= esc($r['deskripsi'] ?? '-') ?></td>
                <td><?= $r['jumlah_anggota'] ?></td>
                <td><?= $r['jumlah_proker'] ?></td>
                <td class="text-end text-nowrap">
                    <a href="<?= site_url('departemen/' . $r['id'] . '/edit') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                    <form action="<?= site_url('departemen/' . $r['id'] . '/delete') ?>" method="post" class="d-inline" data-confirm="Hapus departemen <?= esc($r['nama']) ?>? Program kerja di dalamnya ikut terhapus.">
                        <?= csrf_field() ?><button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div></div>
<div class="mt-3"><?= $pager->links() ?></div>
<?= $this->endSection() ?>
