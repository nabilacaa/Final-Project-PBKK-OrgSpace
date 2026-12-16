<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $db    = db_connect();
        $user  = auth_user();
        $tahun = date('Y');

        $data = [
            'title'        => 'Dashboard',
            'totalAnggota' => $db->table('users')->where('status', 'aktif')->countAllResults(),
            'totalProker'  => $db->table('program_kerja')->countAllResults(),
            'rapatBulanIni' => $db->table('rapat')->where('tanggal >=', date('Y-m-01'))->where('tanggal <=', date('Y-m-t'))->countAllResults(),
            'totalRealisasi' => (float) ($db->table('anggaran')->selectSum('jumlah')->where('jenis', 'pengeluaran')->get()->getRow()->jumlah ?? 0),
        ];

        // Grafik 1: jumlah program kerja per status
        $statusRows = $db->table('program_kerja')->select('status, COUNT(*) AS total')->groupBy('status')->get()->getResultArray();
        $status     = array_fill_keys(['rencana', 'berjalan', 'selesai', 'batal'], 0);
        foreach ($statusRows as $r) {
            $status[$r['status']] = (int) $r['total'];
        }
        $data['chartStatus'] = $status;

        // Grafik 2: anggaran rencana vs realisasi per departemen
        $data['chartAnggaran'] = $db->query("
            SELECT d.singkatan,
                   COALESCE(SUM(pk.anggaran_rencana),0) AS rencana,
                   COALESCE((SELECT SUM(a.jumlah) FROM anggaran a JOIN program_kerja p2 ON p2.id = a.program_kerja_id
                             WHERE p2.departemen_id = d.id AND a.jenis = 'pengeluaran'),0) AS realisasi
            FROM departemen d LEFT JOIN program_kerja pk ON pk.departemen_id = d.id
            GROUP BY d.id, d.singkatan ORDER BY d.singkatan")->getResultArray();

        // Rapat terdekat & proker berjalan
        $data['rapatMendatang'] = $db->table('rapat')->select('rapat.*, departemen.singkatan')
            ->join('departemen', 'departemen.id = rapat.departemen_id', 'left')
            ->where('tanggal >=', date('Y-m-d'))->orderBy('tanggal')->orderBy('waktu')->limit(5)->get()->getResultArray();
        $data['prokerBerjalan'] = $db->table('program_kerja')->select('program_kerja.*, departemen.singkatan')
            ->join('departemen', 'departemen.id = program_kerja.departemen_id', 'left')
            ->where('status', 'berjalan')->orderBy('tanggal_selesai')->limit(5)->get()->getResultArray();

        // Statistik kehadiran pribadi
        $hadir = $db->table('presensi')->select('status, COUNT(*) AS total')->where('user_id', $user['id'])->groupBy('status')->get()->getResultArray();
        $data['presensiSaya'] = array_merge(array_fill_keys(['hadir', 'izin', 'sakit', 'alpa'], 0), array_column($hadir, 'total', 'status'));

        return view('dashboard/index', $data);
    }
}
