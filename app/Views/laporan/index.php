<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?= view('partials/page_header', ['title' => $title]) ?>
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card"><div class="card-body">
            <p class="text-muted small">Pilih jenis laporan dan periode. <strong>Lihat PDF</strong> membuka laporan di tab baru, <strong>Download PDF</strong> langsung mengunduh file.</p>
            <form action="<?= site_url('laporan/pdf') ?>" method="get" target="_blank" novalidate>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Jenis Laporan <span class="text-danger">*</span></label>
                        <?= form_dropdown('jenis', $jenis, oldv('jenis', 'proker'), 'class="form-select' . invalid('jenis') . '"') ?>
                        <?= field_error('jenis') ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Departemen</label>
                        <?= form_dropdown('departemen_id', ['' => 'Semua departemen'] + $departemen, oldv('departemen_id'), 'class="form-select' . invalid('departemen_id') . '"') ?>
                        <?= field_error('departemen_id') ?>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Dari Tanggal <span class="text-danger">*</span></label>
                        <input type="date" name="dari" class="form-control<?= invalid('dari') ?>" value="<?= oldv('dari', date('Y-01-01')) ?>">
                        <?= field_error('dari') ?>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Sampai Tanggal <span class="text-danger">*</span></label>
                        <input type="date" name="sampai" class="form-control<?= invalid('sampai') ?>" value="<?= oldv('sampai', date('Y-12-31')) ?>">
                        <?= field_error('sampai') ?>
                    </div>
                </div>
                <div class="mt-4 d-flex flex-wrap gap-2">
                    <button class="btn btn-outline-danger"><i class="bi bi-eye me-1"></i>Lihat PDF</button>
                    <button class="btn btn-danger" name="download" value="1"><i class="bi bi-download me-1"></i>Download PDF</button>
                </div>
            </form>
        </div></div>
    </div>
    <div class="col-lg-5">
        <div class="card"><div class="card-body small">
            <h2 class="h6 fw-semibold">Isi laporan</h2>
            <ul class="mb-0">
                <li><strong>Rekap Program Kerja</strong>: status, progres, rencana dan realisasi anggaran tiap proker.</li>
                <li><strong>Rekap Rapat &amp; Presensi</strong>: daftar rapat beserta jumlah kehadiran.</li>
                <li><strong>Transaksi Anggaran</strong>: pemasukan, pengeluaran, dan saldo.</li>
                <li>Daftar hadir per rapat dapat dicetak dari halaman detail rapat.</li>
            </ul>
        </div></div>
    </div>
</div>
<?= $this->endSection() ?>
