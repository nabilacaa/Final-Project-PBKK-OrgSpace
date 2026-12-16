<?php

namespace App\Models;

use CodeIgniter\Model;

class AnggaranModel extends Model
{
    protected $table         = 'anggaran';
    protected $allowedFields = ['program_kerja_id', 'jenis', 'kategori', 'keterangan', 'jumlah', 'tanggal', 'created_by'];
    protected $useTimestamps = true;

    public function filtered(array $f): self
    {
        $this->select('anggaran.*, program_kerja.nama AS proker, program_kerja.departemen_id, departemen.singkatan, departemen.nama AS departemen');

        return $this->applyFilters($f)->orderBy('anggaran.tanggal', 'DESC');
    }

    /** Total pemasukan & pengeluaran sesuai filter. */
    public function summary(array $f): array
    {
        $row = $this->select("COALESCE(SUM(CASE WHEN anggaran.jenis='pemasukan' THEN anggaran.jumlah END),0) AS masuk,
                COALESCE(SUM(CASE WHEN anggaran.jenis='pengeluaran' THEN anggaran.jumlah END),0) AS keluar", false)
            ->applyFilters($f)->first();

        return ['masuk' => (float) $row['masuk'], 'keluar' => (float) $row['keluar']];
    }

    private function applyFilters(array $f): self
    {
        $this->join('program_kerja', 'program_kerja.id = anggaran.program_kerja_id')
            ->join('departemen', 'departemen.id = program_kerja.departemen_id', 'left');

        if (! empty($f['q'])) {
            $this->groupStart()->like('anggaran.keterangan', $f['q'])->orLike('anggaran.kategori', $f['q'])->orLike('program_kerja.nama', $f['q'])->groupEnd();
        }
        if (! empty($f['departemen_id'])) {
            $this->where('program_kerja.departemen_id', $f['departemen_id']);
        }
        if (! empty($f['program_kerja_id'])) {
            $this->where('anggaran.program_kerja_id', $f['program_kerja_id']);
        }
        if (! empty($f['jenis'])) {
            $this->where('anggaran.jenis', $f['jenis']);
        }
        if (! empty($f['dari'])) {
            $this->where('anggaran.tanggal >=', $f['dari']);
        }
        if (! empty($f['sampai'])) {
            $this->where('anggaran.tanggal <=', $f['sampai']);
        }

        return $this;
    }
}
