<?php

namespace App\Controllers;

use App\Models\AnggaranModel;
use App\Models\DepartemenModel;
use App\Models\ProgramKerjaModel;
use App\Models\RapatModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Program kerja. Lihat: semua role. Kelola: admin & pengurus (departemen sendiri). */
class ProgramKerja extends BaseController
{
    private ProgramKerjaModel $model;

    public function __construct()
    {
        $this->model = new ProgramKerjaModel();
    }

    public function index()
    {
        $f = $this->filters(['q', 'departemen_id', 'status', 'dari', 'sampai']);

        return view('proker/index', [
            'title'      => 'Program Kerja',
            'rows'       => $this->model->filtered($f)->paginate($this->perPage),
            'pager'      => $this->model->pager,
            'f'          => $f,
            'departemen' => (new DepartemenModel())->dropdown(),
        ]);
    }

    public function show(int $id)
    {
        $row = $this->model->filtered([])->where('program_kerja.id', $id)->first() ?? throw new PageNotFoundException();

        return view('proker/show', [
            'title'    => $row['nama'],
            'row'      => $row,
            'rapat'    => (new RapatModel())->filtered([])->where('rapat.program_kerja_id', $id)->findAll(),
            'anggaran' => (new AnggaranModel())->filtered(['program_kerja_id' => $id])->findAll(),
        ]);
    }

    public function new()
    {
        return view('proker/form', $this->formData('Tambah Program Kerja', null));
    }

    public function create()
    {
        if (! $this->validate($this->rules())) {
            return $this->backWithErrors();
        }
        $data = $this->payload();
        if ($deny = $this->denyUnlessCanManage($data['departemen_id'], '/proker')) {
            return $deny;
        }
        $this->model->insert($data);

        return redirect()->to('/proker')->with('success', 'Program kerja berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $row = $this->model->find($id) ?? throw new PageNotFoundException();
        if ($deny = $this->denyUnlessCanManage($row['departemen_id'], '/proker')) {
            return $deny;
        }

        return view('proker/form', $this->formData('Edit Program Kerja', $row));
    }

    public function update(int $id)
    {
        $row = $this->model->find($id) ?? throw new PageNotFoundException();
        if ($deny = $this->denyUnlessCanManage($row['departemen_id'], '/proker')) {
            return $deny;
        }
        if (! $this->validate($this->rules())) {
            return $this->backWithErrors();
        }
        $data = $this->payload();
        if ($deny = $this->denyUnlessCanManage($data['departemen_id'], '/proker')) {
            return $deny;
        }
        $this->model->update($id, $data);

        return redirect()->to('/proker/' . $id)->with('success', 'Program kerja berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $row = $this->model->find($id) ?? throw new PageNotFoundException();
        if ($deny = $this->denyUnlessCanManage($row['departemen_id'], '/proker')) {
            return $deny;
        }
        $this->model->delete($id);

        return redirect()->to('/proker')->with('success', 'Program kerja berhasil dihapus.');
    }

    private function formData(string $title, ?array $row): array
    {
        return [
            'title'      => $title,
            'row'        => $row,
            'departemen' => (new DepartemenModel())->dropdown(),
            'users'      => (new UserModel())->dropdownAktif(),
        ];
    }

    private function rules(): array
    {
        return [
            'departemen_id'    => ['label' => 'Departemen', 'rules' => 'required|is_not_unique[departemen.id]'],
            'nama'             => ['label' => 'Nama program kerja', 'rules' => 'required|min_length[3]|max_length[150]'],
            'deskripsi'        => ['label' => 'Deskripsi', 'rules' => 'permit_empty|max_length[2000]'],
            'penanggung_jawab' => ['label' => 'Penanggung jawab', 'rules' => 'required|is_not_unique[users.id]'],
            'tanggal_mulai'    => ['label' => 'Tanggal mulai', 'rules' => 'required|valid_date[Y-m-d]'],
            'tanggal_selesai'  => ['label' => 'Tanggal selesai', 'rules' => 'required|valid_date[Y-m-d]|tanggal_setelah[tanggal_mulai]'],
            'anggaran_rencana' => ['label' => 'Rencana anggaran', 'rules' => 'required|is_natural'],
            'status'           => ['label' => 'Status', 'rules' => 'required|in_list[rencana,berjalan,selesai,batal]'],
            'progres'          => ['label' => 'Progres', 'rules' => 'required|is_natural|less_than_equal_to[100]'],
        ];
    }

    private function payload(): array
    {
        $p = $this->request->getPost();
        // Pengurus otomatis terkunci pada departemennya sendiri
        $dept = has_role('admin') ? $p['departemen_id'] : auth_user('departemen_id');

        return [
            'departemen_id'    => $dept,
            'nama'             => $p['nama'],
            'deskripsi'        => $p['deskripsi'] ?? null,
            'penanggung_jawab' => $p['penanggung_jawab'],
            'tanggal_mulai'    => $p['tanggal_mulai'],
            'tanggal_selesai'  => $p['tanggal_selesai'],
            'anggaran_rencana' => $p['anggaran_rencana'],
            'status'           => $p['status'],
            'progres'          => $p['status'] === 'selesai' ? 100 : $p['progres'],
        ];
    }
}
