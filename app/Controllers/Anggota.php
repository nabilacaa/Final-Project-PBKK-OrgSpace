<?php

namespace App\Controllers;

use App\Models\DepartemenModel;
use App\Models\UserModel;

/** Data anggota & akun pengguna. Lihat: admin & pengurus. Kelola: admin. */
class Anggota extends BaseController
{
    private UserModel $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    public function index()
    {
        $f = $this->filters(['q', 'departemen_id', 'role', 'status']);

        return view('anggota/index', [
            'title'      => 'Anggota',
            'rows'       => $this->model->filtered($f)->paginate($this->perPage),
            'pager'      => $this->model->pager,
            'f'          => $f,
            'departemen' => (new DepartemenModel())->dropdown(),
        ]);
    }

    public function new()
    {
        return view('anggota/form', ['title' => 'Tambah Anggota', 'row' => null, 'departemen' => (new DepartemenModel())->dropdown()]);
    }

    public function create()
    {
        if (! $this->validate($this->rules())) {
            return $this->backWithErrors();
        }
        $data             = $this->payload();
        $data['password'] = password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT);
        $this->model->insert($data);

        return redirect()->to('/anggota')->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $row = $this->model->find($id) ?? throw new \CodeIgniter\Exceptions\PageNotFoundException();

        return view('anggota/form', ['title' => 'Edit Anggota', 'row' => $row, 'departemen' => (new DepartemenModel())->dropdown()]);
    }

    public function update(int $id)
    {
        $this->model->find($id) ?? throw new \CodeIgniter\Exceptions\PageNotFoundException();
        if (! $this->validate($this->rules($id))) {
            return $this->backWithErrors();
        }
        $data = $this->payload();
        if ($id === (int) auth_user('id')) {
            // Cegah admin mengunci dirinya sendiri
            $data['role']   = 'admin';
            $data['status'] = 'aktif';
        }
        if ($this->request->getPost('password')) {
            $data['password'] = password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT);
        }
        $this->model->update($id, $data);

        return redirect()->to('/anggota')->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        if ($id === (int) auth_user('id')) {
            return redirect()->to('/anggota')->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }
        $this->model->delete($id);

        return redirect()->to('/anggota')->with('success', 'Anggota berhasil dihapus.');
    }

    private function rules(?int $id = null): array
    {
        $ignore = ',id,' . ($id ?? 0);

        return [
            'nama'          => ['label' => 'Nama', 'rules' => 'required|min_length[3]|max_length[100]'],
            'nrp'           => ['label' => 'NRP', 'rules' => 'required|numeric|min_length[10]|max_length[20]|is_unique[users.nrp' . $ignore . ']'],
            'email'         => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[100]|is_unique[users.email' . $ignore . ']'],
            'password'      => ['label' => 'Password', 'rules' => ($id ? 'permit_empty' : 'required') . '|min_length[6]|max_length[72]'],
            'role'          => ['label' => 'Role', 'rules' => 'required|in_list[admin,pengurus,anggota]'],
            'departemen_id' => ['label' => 'Departemen', 'rules' => 'required|is_not_unique[departemen.id]'],
            'jabatan'       => ['label' => 'Jabatan', 'rules' => 'permit_empty|max_length[50]'],
            'angkatan'      => ['label' => 'Angkatan', 'rules' => 'permit_empty|integer|greater_than_equal_to[2000]|less_than_equal_to[' . date('Y') . ']'],
            'no_hp'         => ['label' => 'No. HP', 'rules' => 'permit_empty|numeric|min_length[10]|max_length[15]'],
            'status'        => ['label' => 'Status', 'rules' => 'required|in_list[aktif,nonaktif]'],
        ];
    }

    private function payload(): array
    {
        $p = $this->request->getPost();

        return [
            'nama'          => $p['nama'],
            'nrp'           => $p['nrp'],
            'email'         => strtolower($p['email']),
            'role'          => $p['role'],
            'departemen_id' => $p['departemen_id'],
            'jabatan'       => ($p['jabatan'] ?? '') ?: null,
            'angkatan'      => ($p['angkatan'] ?? '') ?: null,
            'no_hp'         => ($p['no_hp'] ?? '') ?: null,
            'status'        => $p['status'],
        ];
    }
}
