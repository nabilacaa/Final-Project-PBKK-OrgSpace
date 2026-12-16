<?php

namespace App\Models;

use CodeIgniter\Model;

class RapatModel extends Model
{
    protected $table         = 'rapat';
    protected $allowedFields = ['departemen_id', 'program_kerja_id', 'judul', 'tanggal', 'waktu', 'lokasi', 'notulen', 'presensi_dibuka', 'created_by'];
    protected $useTimestamps = true;

    public function filtered(array $f): self
    {
        $this->select("rapat.*, departemen.nama AS departemen, departemen.singkatan, program_kerja.nama AS proker,
                (SELECT COUNT(*) FROM presensi p WHERE p.rapat_id = rapat.id AND p.status = 'hadir') AS jumlah_hadir")
            ->join('departemen', 'departemen.id = rapat.departemen_id', 'left')
            ->join('program_kerja', 'program_kerja.id = rapat.program_kerja_id', 'left');

        if (! empty($f['q'])) {
            $this->groupStart()->like('rapat.judul', $f['q'])->orLike('rapat.lokasi', $f['q'])->groupEnd();
        }
        if (! empty($f['departemen_id'])) {
            $this->where('rapat.departemen_id', $f['departemen_id']);
        }
        if (! empty($f['dari'])) {
            $this->where('rapat.tanggal >=', $f['dari']);
        }
        if (! empty($f['sampai'])) {
            $this->where('rapat.tanggal <=', $f['sampai']);
        }

        return $this->orderBy('rapat.tanggal', 'DESC')->orderBy('rapat.waktu', 'DESC');
    }
}
