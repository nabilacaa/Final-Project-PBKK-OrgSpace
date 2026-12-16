<?php

namespace App\Commands;

use App\Database\Seeds\OrgspaceSeeder;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * php spark app:setup
 * Menjalankan migrasi lalu mengisi data contoh bila tabel users masih kosong.
 * Dipanggil otomatis saat container dijalankan (deploy).
 */
class Setup extends BaseCommand
{
    protected $group       = 'OrgSpace';
    protected $name        = 'app:setup';
    protected $description = 'Migrasi database dan isi data contoh jika masih kosong.';

    public function run(array $params)
    {
        $migrate = service('migrations');
        $migrate->setNamespace(null)->latest();
        CLI::write('Migrasi selesai.', 'green');

        $db = db_connect();
        if ($db->table('users')->countAllResults() === 0) {
            (new OrgspaceSeeder(config('Database'), $db))->run();
            CLI::write('Data contoh berhasil diisi.', 'green');
        } else {
            CLI::write('Data sudah ada, seeding dilewati.', 'yellow');
        }
    }
}
