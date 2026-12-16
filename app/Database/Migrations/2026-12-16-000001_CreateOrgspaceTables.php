<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrgspaceTables extends Migration
{
    public function up()
    {
        // Departemen
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nama'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'singkatan'  => ['type' => 'VARCHAR', 'constraint' => 20],
            'deskripsi'  => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('singkatan');
        $this->forge->createTable('departemen');

        // Users (sekaligus data anggota)
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nama'          => ['type' => 'VARCHAR', 'constraint' => 100],
            'nrp'           => ['type' => 'VARCHAR', 'constraint' => 20],
            'email'         => ['type' => 'VARCHAR', 'constraint' => 100],
            'password'      => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'          => ['type' => 'ENUM', 'constraint' => ['admin', 'pengurus', 'anggota'], 'default' => 'anggota'],
            'departemen_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'jabatan'       => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'angkatan'      => ['type' => 'YEAR', 'null' => true],
            'no_hp'         => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'status'        => ['type' => 'ENUM', 'constraint' => ['aktif', 'nonaktif'], 'default' => 'aktif'],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('email');
        $this->forge->addUniqueKey('nrp');
        $this->forge->addForeignKey('departemen_id', 'departemen', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('users');

        // Program kerja
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'departemen_id'     => ['type' => 'INT', 'unsigned' => true],
            'nama'              => ['type' => 'VARCHAR', 'constraint' => 150],
            'deskripsi'         => ['type' => 'TEXT', 'null' => true],
            'penanggung_jawab'  => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'tanggal_mulai'     => ['type' => 'DATE'],
            'tanggal_selesai'   => ['type' => 'DATE'],
            'anggaran_rencana'  => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => 0],
            'status'            => ['type' => 'ENUM', 'constraint' => ['rencana', 'berjalan', 'selesai', 'batal'], 'default' => 'rencana'],
            'progres'           => ['type' => 'TINYINT', 'unsigned' => true, 'default' => 0],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('departemen_id', 'departemen', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('penanggung_jawab', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('program_kerja');

        // Rapat
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'departemen_id'    => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'program_kerja_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'judul'            => ['type' => 'VARCHAR', 'constraint' => 150],
            'tanggal'          => ['type' => 'DATE'],
            'waktu'            => ['type' => 'TIME'],
            'lokasi'           => ['type' => 'VARCHAR', 'constraint' => 100],
            'notulen'          => ['type' => 'TEXT', 'null' => true],
            'presensi_dibuka'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_by'       => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('departemen_id', 'departemen', 'id', 'CASCADE', 'SET NULL');
        $this->forge->addForeignKey('program_kerja_id', 'program_kerja', 'id', 'CASCADE', 'SET NULL');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('rapat');

        // Presensi rapat
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'rapat_id'       => ['type' => 'INT', 'unsigned' => true],
            'user_id'        => ['type' => 'INT', 'unsigned' => true],
            'status'         => ['type' => 'ENUM', 'constraint' => ['hadir', 'izin', 'sakit', 'alpa'], 'default' => 'hadir'],
            'keterangan'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'waktu_presensi' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey(['rapat_id', 'user_id']);
        $this->forge->addForeignKey('rapat_id', 'rapat', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('presensi');

        // Anggaran (transaksi realisasi per program kerja)
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'program_kerja_id' => ['type' => 'INT', 'unsigned' => true],
            'jenis'            => ['type' => 'ENUM', 'constraint' => ['pemasukan', 'pengeluaran'], 'default' => 'pengeluaran'],
            'kategori'         => ['type' => 'VARCHAR', 'constraint' => 50],
            'keterangan'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'jumlah'           => ['type' => 'DECIMAL', 'constraint' => '14,2'],
            'tanggal'          => ['type' => 'DATE'],
            'created_by'       => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addForeignKey('program_kerja_id', 'program_kerja', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('anggaran');
    }

    public function down()
    {
        foreach (['anggaran', 'presensi', 'rapat', 'program_kerja', 'users', 'departemen'] as $table) {
            $this->forge->dropTable($table, true);
        }
    }
}
