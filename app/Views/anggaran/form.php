<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?= view('partials/page_header', ['title' => $title]) ?>
<div class="card"><div class="card-body">
    <form action="<?= site_url('anggaran' . ($row ? '/' . $row['id'] : '')) ?>" method="post" novalidate>
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Program Kerja <span class="text-danger">*</span></label>
                <?= form_dropdown('program_kerja_id', ['' => '-- Pilih --'] + $proker, oldv('program_kerja_id', $row['program_kerja_id'] ?? ''), 'class="form-select' . invalid('program_kerja_id') . '"') ?>
                <?= field_error('program_kerja_id') ?>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label">Jenis <span class="text-danger">*</span></label>
                <?= form_dropdown('jenis', ['pengeluaran' => 'Pengeluaran', 'pemasukan' => 'Pemasukan'], oldv('jenis', $row['jenis'] ?? 'pengeluaran'), 'class="form-select' . invalid('jenis') . '"') ?>
                <?= field_error('jenis') ?>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                <input type="date" name="tanggal" class="form-control<?= invalid('tanggal') ?>" value="<?= oldv('tanggal', $row['tanggal'] ?? date('Y-m-d')) ?>">
                <?= field_error('tanggal') ?>
            </div>
            <div class="col-md-4">
                <label class="form-label">Kategori <span class="text-danger">*</span></label>
                <input name="kategori" list="kategori-list" class="form-control<?= invalid('kategori') ?>" value="<?= oldv('kategori', $row['kategori'] ?? '') ?>">
                <datalist id="kategori-list">
                    <?php foreach (['Konsumsi', 'Perlengkapan', 'Transportasi', 'Sewa Tempat', 'Narasumber', 'Publikasi', 'Dana Himpunan', 'Sponsor'] as $k) : ?><option value="<?= $k ?>"><?php endforeach ?>
                </datalist>
                <?= field_error('kategori') ?>
            </div>
            <div class="col-md-5">
                <label class="form-label">Keterangan <span class="text-danger">*</span></label>
                <input name="keterangan" class="form-control<?= invalid('keterangan') ?>" value="<?= oldv('keterangan', $row['keterangan'] ?? '') ?>">
                <?= field_error('keterangan') ?>
            </div>
            <div class="col-md-3">
                <label class="form-label">Jumlah (Rp) <span class="text-danger">*</span></label>
                <input type="number" min="1" name="jumlah" class="form-control<?= invalid('jumlah') ?>" value="<?= oldv('jumlah', isset($row) ? (int) $row['jumlah'] : '') ?>">
                <?= field_error('jumlah') ?>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
            <a href="<?= site_url('anggaran') ?>" class="btn btn-light">Batal</a>
        </div>
    </form>
</div></div>
<?= $this->endSection() ?>
