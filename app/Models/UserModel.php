<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $allowedFields = ['nama', 'nrp', 'email', 'password', 'role', 'departemen_id', 'jabatan', 'angkatan', 'no_hp', 'status'];
    protected $useTimestamps = true;

    /** Query daftar anggota beserta nama departemen, dengan pencarian & filter. */
    public function filtered(array $f): self
    {
        $this->select('users.*, departemen.nama AS departemen, departemen.singkatan')
            ->join('departemen', 'departemen.id = users.departemen_id', 'left');

        if (! empty($f['q'])) {
            $this->groupStart()
                ->like('users.nama', $f['q'])
                ->orLike('users.nrp', $f['q'])
                ->orLike('users.email', $f['q'])
                ->groupEnd();
        }
        if (! empty($f['departemen_id'])) {
            $this->where('users.departemen_id', $f['departemen_id']);
        }
        if (! empty($f['role'])) {
            $this->where('users.role', $f['role']);
        }
        if (! empty($f['status'])) {
            $this->where('users.status', $f['status']);
        }

        return $this->orderBy('users.nama');
    }

    public function dropdownAktif(): array
    {
        $rows = $this->where('status', 'aktif')->orderBy('nama')->findAll();

        return array_column($rows, 'nama', 'id');
    }
}
