<?php

namespace App\Controllers;

use App\Models\AnggaranModel;
use App\Models\DepartemenModel;
use App\Models\ProgramKerjaModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Transaksi anggaran per program kerja. Akses: admin & pengurus (departemen sendiri). */
class Anggaran extends BaseController
{
    private AnggaranModel $model;

    public function __construct()
    {
        $this->model = new AnggaranModel();
    }

    public function index()
    {
        $f = $this->filters(['q', 'departemen_id', 'program_kerja_id', 'jenis', 'dari', 'sampai']);

        return view('anggaran/index', [
            'title'      => 'Anggaran',
            'rows'       => $this->model->filtered($f)->paginate($this->perPage),
            'pager'      => $this->model->pager,
            'f'          => $f,
            'summary'    => (new AnggaranModel())->summary($f),
            'departemen' => (new DepartemenModel())->dropdown(),
            'proker'     => (new ProgramKerjaModel())->dropdown(),
        ]);
    }

    public function new()
    {
        return view('anggaran/form', $this->formData('Tambah Transaksi Anggaran', null));
    }

    public function create()
    {
        if (! $this->validate($this->rules())) {
            return $this->backWithErrors();
        }
        $data = $this->payload();
        if ($deny = $this->denyUnlessCanManage($this->deptOfProker($data['program_kerja_id']), '/anggaran')) {
            return $deny;
        }
        $data['created_by'] = auth_user('id');
        $this->model->insert($data);

        return redirect()->to('/anggaran')->with('success', 'Transaksi anggaran berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $row = $this->model->find($id) ?? throw new PageNotFoundException();
        if ($deny = $this->denyUnlessCanManage($this->deptOfProker($row['program_kerja_id']), '/anggaran')) {
            return $deny;
        }

        return view('anggaran/form', $this->formData('Edit Transaksi Anggaran', $row));
    }

    public function update(int $id)
    {
        $row = $this->model->find($id) ?? throw new PageNotFoundException();
        if ($deny = $this->denyUnlessCanManage($this->deptOfProker($row['program_kerja_id']), '/anggaran')) {
            return $deny;
        }
        if (! $this->validate($this->rules())) {
            return $this->backWithErrors();
        }
        $data = $this->payload();
        if ($deny = $this->denyUnlessCanManage($this->deptOfProker($data['program_kerja_id']), '/anggaran')) {
            return $deny;
        }
        $this->model->update($id, $data);

        return redirect()->to('/anggaran')->with('success', 'Transaksi anggaran berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $row = $this->model->find($id) ?? throw new PageNotFoundException();
        if ($deny = $this->denyUnlessCanManage($this->deptOfProker($row['program_kerja_id']), '/anggaran')) {
            return $deny;
        }
        $this->model->delete($id);

        return redirect()->to('/anggaran')->with('success', 'Transaksi anggaran berhasil dihapus.');
    }

    private function deptOfProker($prokerId): ?int
    {
        $p = (new ProgramKerjaModel())->find($prokerId);

        return $p ? (int) $p['departemen_id'] : null;
    }

    private function formData(string $title, ?array $row): array
    {
        return [
            'title'  => $title,
            'row'    => $row,
            'proker' => (new ProgramKerjaModel())->dropdown(has_role('admin') ? null : (int) auth_user('departemen_id')),
        ];
    }

    private function rules(): array
    {
        return [
            'program_kerja_id' => ['label' => 'Program kerja', 'rules' => 'required|is_not_unique[program_kerja.id]'],
            'jenis'            => ['label' => 'Jenis', 'rules' => 'required|in_list[pemasukan,pengeluaran]'],
            'kategori'         => ['label' => 'Kategori', 'rules' => 'required|max_length[50]'],
            'keterangan'       => ['label' => 'Keterangan', 'rules' => 'required|min_length[3]|max_length[255]'],
            'jumlah'           => ['label' => 'Jumlah', 'rules' => 'required|is_natural_no_zero'],
            'tanggal'          => ['label' => 'Tanggal', 'rules' => 'required|valid_date[Y-m-d]'],
        ];
    }

    private function payload(): array
    {
        $p = $this->request->getPost();

        return [
            'program_kerja_id' => $p['program_kerja_id'],
            'jenis'            => $p['jenis'],
            'kategori'         => $p['kategori'],
            'keterangan'       => $p['keterangan'],
            'jumlah'           => $p['jumlah'],
            'tanggal'          => $p['tanggal'],
        ];
    }
}
