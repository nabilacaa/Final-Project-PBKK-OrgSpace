<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class OrgspaceSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('departemen')->insertBatch([
            ['nama' => 'Badan Pengurus Harian', 'singkatan' => 'BPH', 'deskripsi' => 'Pengurus inti organisasi.', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Pengembangan Sumber Daya Mahasiswa', 'singkatan' => 'PSDM', 'deskripsi' => 'Kaderisasi dan pengembangan anggota.', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Hubungan Luar', 'singkatan' => 'HUBLU', 'deskripsi' => 'Relasi dengan pihak eksternal.', 'created_at' => $now, 'updated_at' => $now],
            ['nama' => 'Riset dan Teknologi', 'singkatan' => 'RISTEK', 'deskripsi' => 'Pelatihan dan pengembangan teknologi.', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $pass = static fn (string $p): string => password_hash($p, PASSWORD_DEFAULT);
        $users = [
            ['Admin OrgSpace', '5025240001', 'admin@orgspace.test', 'admin123', 'admin', 1, 'Ketua Umum', 2024],
            ['Rina Pratiwi', '5025240002', 'pengurus@orgspace.test', 'pengurus123', 'pengurus', 2, 'Kepala Departemen', 2024],
            ['Bagas Saputra', '5025240003', 'bagas@orgspace.test', 'pengurus123', 'pengurus', 4, 'Kepala Departemen', 2024],
            ['Dimas Ardiansyah', '5025240004', 'anggota@orgspace.test', 'anggota123', 'anggota', 2, 'Staf', 2025],
            ['Salsa Maharani', '5025240005', 'salsa@orgspace.test', 'anggota123', 'anggota', 2, 'Staf', 2025],
            ['Fajar Nugroho', '5025240006', 'fajar@orgspace.test', 'anggota123', 'anggota', 3, 'Staf', 2025],
            ['Putri Aulia', '5025240007', 'putri@orgspace.test', 'anggota123', 'anggota', 4, 'Staf', 2025],
            ['Yoga Pranata', '5025240008', 'yoga@orgspace.test', 'anggota123', 'anggota', 4, 'Staf', 2025],
        ];
        foreach ($users as [$nama, $nrp, $email, $pw, $role, $dept, $jabatan, $angkatan]) {
            $this->db->table('users')->insert([
                'nama' => $nama, 'nrp' => $nrp, 'email' => $email, 'password' => $pass($pw),
                'role' => $role, 'departemen_id' => $dept, 'jabatan' => $jabatan, 'angkatan' => $angkatan,
                'no_hp' => '0812' . substr($nrp, -6), 'status' => 'aktif', 'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        $y = date('Y');
        $proker = [
            [2, 'Latihan Kepemimpinan Dasar', 'Pelatihan kepemimpinan untuk anggota baru.', 2, "$y-01-10", "$y-02-15", 3500000, 'selesai', 100],
            [2, 'Mentoring Akademik', 'Pendampingan belajar mata kuliah dasar.', 2, "$y-03-01", "$y-06-30", 1500000, 'berjalan', 60],
            [3, 'Kunjungan Industri', 'Kunjungan ke perusahaan teknologi.', 1, "$y-05-01", "$y-05-20", 5000000, 'berjalan', 40],
            [4, 'Workshop Web Development', 'Pelatihan CodeIgniter 4 untuk anggota.', 3, "$y-04-05", "$y-04-25", 2000000, 'selesai', 100],
            [4, 'Hackathon Internal', 'Kompetisi pengembangan aplikasi 24 jam.', 3, "$y-11-01", "$y-12-20", 4000000, 'rencana', 10],
            [1, 'Rapat Kerja Tahunan', 'Penyusunan program kerja satu periode.', 1, "$y-01-02", "$y-01-05", 1000000, 'selesai', 100],
        ];
        foreach ($proker as [$dept, $nama, $desk, $pj, $mulai, $selesai, $rencana, $status, $progres]) {
            $this->db->table('program_kerja')->insert([
                'departemen_id' => $dept, 'nama' => $nama, 'deskripsi' => $desk, 'penanggung_jawab' => $pj,
                'tanggal_mulai' => $mulai, 'tanggal_selesai' => $selesai, 'anggaran_rencana' => $rencana,
                'status' => $status, 'progres' => $progres, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        $rapat = [
            [1, 6, 'Rapat Kerja Pengurus', "$y-01-03", '09:00', 'Ruang Himpunan', 'Penetapan program kerja satu periode.', 0],
            [2, 1, 'Persiapan LKMM Dasar', "$y-01-08", '19:00', 'Zoom', 'Pembagian panitia dan rundown.', 0],
            [4, 4, 'Evaluasi Workshop Web', "$y-04-27", '16:00', 'Lab Pemrograman', 'Evaluasi materi dan peserta.', 0],
            [4, 5, 'Koordinasi Hackathon', date('Y-m-d'), '19:30', 'Ruang Himpunan', null, 1],
        ];
        foreach ($rapat as [$dept, $pk, $judul, $tgl, $waktu, $lokasi, $notulen, $buka]) {
            $this->db->table('rapat')->insert([
                'departemen_id' => $dept, 'program_kerja_id' => $pk, 'judul' => $judul, 'tanggal' => $tgl,
                'waktu' => $waktu, 'lokasi' => $lokasi, 'notulen' => $notulen, 'presensi_dibuka' => $buka,
                'created_by' => 1, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        $presensi = [
            [1, 1, 'hadir'], [1, 2, 'hadir'], [1, 3, 'hadir'], [1, 4, 'izin'], [1, 5, 'hadir'], [1, 6, 'hadir'], [1, 7, 'sakit'], [1, 8, 'hadir'],
            [2, 2, 'hadir'], [2, 4, 'hadir'], [2, 5, 'alpa'],
            [3, 3, 'hadir'], [3, 7, 'hadir'], [3, 8, 'izin'],
        ];
        foreach ($presensi as [$r, $u, $s]) {
            $this->db->table('presensi')->insert(['rapat_id' => $r, 'user_id' => $u, 'status' => $s, 'waktu_presensi' => $now]);
        }

        $anggaran = [
            [1, 'pengeluaran', 'Konsumsi', 'Konsumsi peserta LKMM', 1200000, "$y-02-10"],
            [1, 'pengeluaran', 'Perlengkapan', 'Cetak modul dan ID card', 650000, "$y-02-05"],
            [1, 'pemasukan', 'Dana Himpunan', 'Pencairan dana kegiatan', 3500000, "$y-01-20"],
            [2, 'pengeluaran', 'Konsumsi', 'Snack sesi mentoring', 300000, "$y-03-15"],
            [3, 'pengeluaran', 'Transportasi', 'Sewa bus kunjungan', 2500000, "$y-05-10"],
            [4, 'pengeluaran', 'Narasumber', 'Honor pemateri workshop', 750000, "$y-04-10"],
            [4, 'pengeluaran', 'Konsumsi', 'Makan siang peserta', 900000, "$y-04-10"],
            [6, 'pengeluaran', 'Sewa Tempat', 'Sewa ruang raker', 800000, "$y-01-03"],
        ];
        foreach ($anggaran as [$pk, $jenis, $kat, $ket, $jml, $tgl]) {
            $this->db->table('anggaran')->insert([
                'program_kerja_id' => $pk, 'jenis' => $jenis, 'kategori' => $kat, 'keterangan' => $ket,
                'jumlah' => $jml, 'tanggal' => $tgl, 'created_by' => 1, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }
}
