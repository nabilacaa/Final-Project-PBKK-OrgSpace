<?php
// Tombol unduh laporan PDF sesuai filter yang sedang aktif di halaman daftar.
if (has_role('admin', 'pengurus')) :
    $query = http_build_query(array_filter([
        'jenis'         => $jenis,
        'departemen_id' => $f['departemen_id'] ?? '',
        'status'        => $f['status'] ?? '',
        'tipe'          => $f['jenis'] ?? '',
        'dari'          => ($f['dari'] ?? '') ?: date('Y-01-01'),
        'sampai'        => ($f['sampai'] ?? '') ?: date('Y-12-31'),
        'download'      => 1,
    ]));
?>
    <a href="<?= site_url('laporan/pdf?' . $query) ?>" class="btn btn-outline-danger btn-sm"><i class="bi bi-download me-1"></i>Download PDF</a>
<?php endif ?>
