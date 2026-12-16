<?php

namespace App\Models;

use CodeIgniter\Model;

class PresensiModel extends Model
{
    protected $table         = 'presensi';
    protected $allowedFields = ['rapat_id', 'user_id', 'status', 'keterangan', 'waktu_presensi'];

    public const STATUS = ['hadir', 'izin', 'sakit', 'alpa'];

    /** Presensi suatu rapat beserta data anggota. */
    public function forRapat(int $rapatId): array
    {
        return $this->select('presensi.*, users.nama, users.nrp, departemen.singkatan')
            ->join('users', 'users.id = presensi.user_id')
            ->join('departemen', 'departemen.id = users.departemen_id', 'left')
            ->where('rapat_id', $rapatId)
            ->orderBy('users.nama')
            ->findAll();
    }

    /** Simpan / perbarui presensi satu anggota (upsert manual). */
    public function setStatus(int $rapatId, int $userId, string $status, ?string $keterangan = null): void
    {
        $row  = $this->where(['rapat_id' => $rapatId, 'user_id' => $userId])->first();
        $data = ['status' => $status, 'keterangan' => $keterangan, 'waktu_presensi' => date('Y-m-d H:i:s')];

        if ($row) {
            $this->update($row['id'], $data);
        } else {
            $this->insert($data + ['rapat_id' => $rapatId, 'user_id' => $userId]);
        }
    }
}
