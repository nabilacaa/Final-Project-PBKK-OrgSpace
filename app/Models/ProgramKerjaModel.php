<?php

namespace App\Models;

use CodeIgniter\Model;

class ProgramKerjaModel extends Model
{
    protected $table         = 'program_kerja';
    protected $allowedFields = ['departemen_id', 'nama', 'deskripsi', 'penanggung_jawab', 'tanggal_mulai', 'tanggal_selesai', 'anggaran_rencana', 'status', 'progres'];
    protected $useTimestamps = true;

    /** Program kerja beserta departemen, penanggung jawab, dan total realisasi anggaran. */
    public function filtered(array $f): self
    {
        $this->select("program_kerja.*, departemen.nama AS departemen, departemen.singkatan, users.nama AS pj_nama,
                (SELECT COALESCE(SUM(a.jumlah),0) FROM anggaran a WHERE a.program_kerja_id = program_kerja.id AND a.jenis = 'pengeluaran') AS realisasi")
            ->join('departemen', 'departemen.id = program_kerja.departemen_id', 'left')
            ->join('users', 'users.id = program_kerja.penanggung_jawab', 'left');

        if (! empty($f['q'])) {
            $this->groupStart()->like('program_kerja.nama', $f['q'])->orLike('program_kerja.deskripsi', $f['q'])->groupEnd();
        }
        if (! empty($f['departemen_id'])) {
            $this->where('program_kerja.departemen_id', $f['departemen_id']);
        }
        if (! empty($f['status'])) {
            $this->where('program_kerja.status', $f['status']);
        }
        if (! empty($f['dari'])) {
            $this->where('program_kerja.tanggal_selesai >=', $f['dari']);
        }
        if (! empty($f['sampai'])) {
            $this->where('program_kerja.tanggal_mulai <=', $f['sampai']);
        }

        return $this->orderBy('program_kerja.tanggal_mulai', 'DESC');
    }

    public function dropdown(?int $departemenId = null): array
    {
        if ($departemenId) {
            $this->where('departemen_id', $departemenId);
        }
        $rows = $this->orderBy('nama')->findAll();

        return array_column($rows, 'nama', 'id');
    }
}
