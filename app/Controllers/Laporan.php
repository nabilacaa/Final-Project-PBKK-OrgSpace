<?php

namespace App\Controllers;

use App\Models\AnggaranModel;
use App\Models\DepartemenModel;
use App\Models\PresensiModel;
use App\Models\ProgramKerjaModel;
use App\Models\RapatModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use Dompdf\Dompdf;
use Dompdf\Options;

/** Generate laporan PDF dengan Dompdf. Akses: admin & pengurus. */
class Laporan extends BaseController
{
    private const JENIS = [
        'proker'   => 'Laporan Rekap Program Kerja',
        'rapat'    => 'Laporan Rekap Rapat & Presensi',
        'anggaran' => 'Laporan Transaksi Anggaran',
    ];

    public function index()
    {
        return view('laporan/index', [
            'title'      => 'Laporan PDF',
            'jenis'      => self::JENIS,
            'departemen' => (new DepartemenModel())->dropdown(),
        ]);
    }

    public function generate()
    {
        $rules = [
            'jenis'         => ['label' => 'Jenis laporan', 'rules' => 'required|in_list[proker,rapat,anggaran]'],
            'departemen_id' => ['label' => 'Departemen', 'rules' => 'permit_empty|is_not_unique[departemen.id]'],
            'dari'          => ['label' => 'Tanggal awal', 'rules' => 'required|valid_date[Y-m-d]'],
            'sampai'        => ['label' => 'Tanggal akhir', 'rules' => 'required|valid_date[Y-m-d]|tanggal_setelah[dari]'],
            'status'        => ['label' => 'Status', 'rules' => 'permit_empty|in_list[rencana,berjalan,selesai,batal]'],
            'tipe'          => ['label' => 'Tipe transaksi', 'rules' => 'permit_empty|in_list[pemasukan,pengeluaran]'],
        ];
        if (! $this->validateData($this->request->getGet(), $rules)) {
            return redirect()->to('/laporan')->withInput()->with('errors', $this->validator->getErrors());
        }

        $f     = $this->filters(['jenis', 'departemen_id', 'dari', 'sampai', 'status', 'tipe']);
        $jenis = $f['jenis'];
        // Filter data dipisah dari jenis laporan (kolom anggaran.jenis = pemasukan/pengeluaran)
        $filter          = $f;
        $filter['jenis'] = $f['tipe'];
        $data  = [
            'judul'      => self::JENIS[$jenis],
            'f'          => $f,
            'departemen' => $f['departemen_id'] ? (new DepartemenModel())->find($f['departemen_id'])['nama'] : 'Semua Departemen',
        ];

        if ($jenis === 'proker') {
            $data['rows'] = (new ProgramKerjaModel())->filtered($filter)->findAll();
        } elseif ($jenis === 'rapat') {
            $data['rows'] = (new RapatModel())->filtered($filter)->select("(SELECT COUNT(*) FROM presensi p WHERE p.rapat_id = rapat.id) AS jumlah_presensi")->findAll();
        } else {
            $data['rows'] = (new AnggaranModel())->filtered($filter)->findAll();
        }

        return $this->pdf('laporan/pdf_' . $jenis, $data, 'laporan-' . $jenis . '-' . $f['dari'] . '-sd-' . $f['sampai']);
    }

    /** PDF daftar hadir untuk satu rapat. */
    public function presensi(int $rapatId)
    {
        $rapat = (new RapatModel())->filtered([])->where('rapat.id', $rapatId)->first() ?? throw new PageNotFoundException();

        return $this->pdf('laporan/pdf_presensi', [
            'judul'    => 'Daftar Hadir Rapat',
            'rapat'    => $rapat,
            'presensi' => (new PresensiModel())->forRapat($rapatId),
        ], 'presensi-rapat-' . $rapatId);
    }

    private function pdf(string $view, array $data, string $filename)
    {
        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml(view($view, $data + ['dicetak' => date('Y-m-d H:i'), 'oleh' => auth_user('nama')]));
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $this->response
            ->setContentType('application/pdf')
            ->setHeader('Content-Disposition', ($this->request->getGet('download') ? 'attachment' : 'inline') . '; filename="' . $filename . '.pdf"')
            ->setBody($dompdf->output());
    }
}
