<?php

namespace App\Controllers;

use App\Models\DepartemenModel;

/** CRUD departemen (khusus admin). */
class Departemen extends BaseController
{
    private DepartemenModel $model;

    public function __construct()
    {
        $this->model = new DepartemenModel();
    }

    public function index()
    {
        $f = $this->filters(['q']);
        $this->model->select("departemen.*,
            (SELECT COUNT(*) FROM users u WHERE u.departemen_id = departemen.id) AS jumlah_anggota,
            (SELECT COUNT(*) FROM program_kerja p WHERE p.departemen_id = departemen.id) AS jumlah_proker");
        if ($f['q'] !== '') {
            $this->model->groupStart()->like('nama', $f['q'])->orLike('singkatan', $f['q'])->groupEnd();
        }

        return view('departemen/index', [
            'title' => 'Departemen',
            'rows'  => $this->model->orderBy('nama')->paginate($this->perPage),
            'pager' => $this->model->pager,
            'f'     => $f,
        ]);
    }

    public function new()
    {
        return view('departemen/form', ['title' => 'Tambah Departemen', 'row' => null]);
    }

    public function create()
    {
        if (! $this->validate($this->rules())) {
            return $this->backWithErrors();
        }
        $this->model->insert($this->payload());

        return redirect()->to('/departemen')->with('success', 'Departemen berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $row = $this->model->find($id) ?? throw new \CodeIgniter\Exceptions\PageNotFoundException();

        return view('departemen/form', ['title' => 'Edit Departemen', 'row' => $row]);
    }

    public function update(int $id)
    {
        $this->model->find($id) ?? throw new \CodeIgniter\Exceptions\PageNotFoundException();
        if (! $this->validate($this->rules($id))) {
            return $this->backWithErrors();
        }
        $this->model->update($id, $this->payload());

        return redirect()->to('/departemen')->with('success', 'Departemen berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $this->model->delete($id);

        return redirect()->to('/departemen')->with('success', 'Departemen berhasil dihapus.');
    }

    private function rules(?int $id = null): array
    {
        return [
            'nama'      => ['label' => 'Nama departemen', 'rules' => 'required|min_length[3]|max_length[100]'],
            'singkatan' => ['label' => 'Singkatan', 'rules' => 'required|alpha_numeric_space|max_length[20]|is_unique[departemen.singkatan,id,' . ($id ?? 0) . ']'],
            'deskripsi' => ['label' => 'Deskripsi', 'rules' => 'permit_empty|max_length[1000]'],
        ];
    }

    private function payload(): array
    {
        return [
            'nama'      => $this->request->getPost('nama'),
            'singkatan' => strtoupper((string) $this->request->getPost('singkatan')),
            'deskripsi' => $this->request->getPost('deskripsi'),
        ];
    }
}
