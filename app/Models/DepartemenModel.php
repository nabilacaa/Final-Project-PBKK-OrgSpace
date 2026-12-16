<?php

namespace App\Models;

use CodeIgniter\Model;

class DepartemenModel extends Model
{
    protected $table         = 'departemen';
    protected $allowedFields = ['nama', 'singkatan', 'deskripsi'];
    protected $useTimestamps = true;

    /** Daftar departemen untuk dropdown: [id => nama] */
    public function dropdown(): array
    {
        $rows = $this->orderBy('nama')->findAll();

        return array_column($rows, 'nama', 'id');
    }
}
