<?php

namespace App\Controllers;

use App\Models\DepartemenModel;
use App\Models\PresensiModel;
use App\Models\ProgramKerjaModel;
use App\Models\RapatModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Rapat & presensi. Lihat + isi presensi: semua role. Kelola: admin & pengurus. */
class Rapat extends BaseController
{
    private RapatModel $model;

    public function __construct()
    {
        $this->model = new RapatModel();
    }

    public function index()
    {
        $f = $this->filters(['q', 'departemen_id', 'dari', 'sampai']);

        return view('rapat/index', [
            'title'      => 'Rapat & Presensi',
            'rows'       => $this->model->filtered($f)->paginate($this->perPage),
            'pager'      => $this->model->pager,
            'f'          => $f,
            'departemen' => (new DepartemenModel())->dropdown(),
        ]);
    }

    public function show(int $id)
    {
        $row      = $this->model->filtered([])->where('rapat.id', $id)->first() ?? throw new PageNotFoundException();
        $presensi = (new PresensiModel())->forRapat($id);
        $saya     = null;
        foreach ($presensi as $p) {
            if ((int) $p['user_id'] === (int) auth_user('id')) {
                $saya = $p;
            }
        }

        return view('rapat/show', [
            'title'    => $row['judul'],
            'row'      => $row,
            'presensi' => $presensi,
            'saya'     => $saya,
            'users'    => (new UserModel())->dropdownAktif(),
            'rekap'    => array_count_values(array_column($presensi, 'status')),
        ]);
    }

    public function new()
    {
        return view('rapat/form', $this->formData('Tambah Rapat', null));
    }

    public function create()
    {
        if (! $this->validate($this->rules())) {
            return $this->backWithErrors();
        }
        $data = $this->payload();
        if ($deny = $this->denyUnlessCanManage($data['departemen_id'], '/rapat')) {
            return $deny;
        }
        if ($err = $this->cekProker($data)) {
            return $err;
        }
        $data['created_by'] = auth_user('id');
        $id                 = $this->model->insert($data);

        return redirect()->to('/rapat/' . $id)->with('success', 'Rapat berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $row = $this->model->find($id) ?? throw new PageNotFoundException();
        if ($deny = $this->denyUnlessCanManage($row['departemen_id'], '/rapat')) {
            return $deny;
        }

        return view('rapat/form', $this->formData('Edit Rapat', $row));
    }

    public function update(int $id)
    {
        $row = $this->model->find($id) ?? throw new PageNotFoundException();
        if ($deny = $this->denyUnlessCanManage($row['departemen_id'], '/rapat')) {
            return $deny;
        }
        if (! $this->validate($this->rules())) {
            return $this->backWithErrors();
        }
        $data = $this->payload();
        if ($err = $this->cekProker($data)) {
            return $err;
        }
        $this->model->update($id, $data);

        return redirect()->to('/rapat/' . $id)->with('success', 'Rapat berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $row = $this->model->find($id) ?? throw new PageNotFoundException();
        if ($deny = $this->denyUnlessCanManage($row['departemen_id'], '/rapat')) {
            return $deny;
        }
        $this->model->delete($id);

        return redirect()->to('/rapat')->with('success', 'Rapat berhasil dihapus.');
    }

    /** Buka/tutup presensi mandiri untuk anggota. */
    public function togglePresensi(int $id)
    {
        $row = $this->model->find($id) ?? throw new PageNotFoundException();
        if ($deny = $this->denyUnlessCanManage($row['departemen_id'], '/rapat/' . $id)) {
            return $deny;
        }
        $this->model->update($id, ['presensi_dibuka' => $row['presensi_dibuka'] ? 0 : 1]);

        return redirect()->to('/rapat/' . $id)->with('success', $row['presensi_dibuka'] ? 'Presensi ditutup.' : 'Presensi dibuka.');
    }

    /** Anggota mengisi presensinya sendiri saat presensi dibuka. */
    public function isiPresensi(int $id)
    {
        $row = $this->model->find($id) ?? throw new PageNotFoundException();
        if (! $row['presensi_dibuka']) {
            return redirect()->to('/rapat/' . $id)->with('error', 'Presensi untuk rapat ini sedang ditutup.');
        }
        $rules = [
            'status'     => ['label' => 'Status kehadiran', 'rules' => 'required|in_list[hadir,izin,sakit]'],
            'keterangan' => ['label' => 'Keterangan', 'rules' => 'max_length[255]|required_unless_hadir[status]'],
        ];
        if (! $this->validate($rules, ['keterangan' => ['required_unless_hadir' => 'Keterangan wajib diisi untuk izin atau sakit.']])) {
            return $this->backWithErrors();
        }
        (new PresensiModel())->setStatus($id, (int) auth_user('id'), $this->request->getPost('status'), $this->request->getPost('keterangan') ?: null);

        return redirect()->to('/rapat/' . $id)->with('success', 'Presensi Anda berhasil disimpan.');
    }

    /** Pengurus mencatat / mengubah presensi anggota. */
    public function simpanPresensi(int $id)
    {
        $row = $this->model->find($id) ?? throw new PageNotFoundException();
        if ($deny = $this->denyUnlessCanManage($row['departemen_id'], '/rapat/' . $id)) {
            return $deny;
        }
        $rules = [
            'user_id'    => ['label' => 'Anggota', 'rules' => 'required|is_not_unique[users.id]'],
            'status'     => ['label' => 'Status', 'rules' => 'required|in_list[hadir,izin,sakit,alpa]'],
            'keterangan' => ['label' => 'Keterangan', 'rules' => 'permit_empty|max_length[255]'],
        ];
        if (! $this->validate($rules)) {
            return $this->backWithErrors();
        }
        (new PresensiModel())->setStatus($id, (int) $this->request->getPost('user_id'), $this->request->getPost('status'), $this->request->getPost('keterangan') ?: null);

        return redirect()->to('/rapat/' . $id)->with('success', 'Presensi berhasil disimpan.');
    }

    public function hapusPresensi(int $id, int $presensiId)
    {
        $row = $this->model->find($id) ?? throw new PageNotFoundException();
        if ($deny = $this->denyUnlessCanManage($row['departemen_id'], '/rapat/' . $id)) {
            return $deny;
        }
        (new PresensiModel())->where('rapat_id', $id)->delete($presensiId);

        return redirect()->to('/rapat/' . $id)->with('success', 'Data presensi dihapus.');
    }

    /** Program kerja yang dipilih harus milik departemen yang sama dengan rapat. */
    private function cekProker(array $data)
    {
        if ($data['program_kerja_id']) {
            $p = (new ProgramKerjaModel())->find($data['program_kerja_id']);
            if ((int) $p['departemen_id'] !== (int) $data['departemen_id']) {
                return redirect()->back()->withInput()->with('errors', ['program_kerja_id' => 'Program kerja harus berasal dari departemen yang sama.']);
            }
        }

        return null;
    }

    private function formData(string $title, ?array $row): array
    {
        return [
            'title'      => $title,
            'row'        => $row,
            'departemen' => (new DepartemenModel())->dropdown(),
            'proker'     => (new ProgramKerjaModel())->dropdown(has_role('admin') ? null : (int) auth_user('departemen_id')),
        ];
    }

    private function rules(): array
    {
        return [
            'departemen_id'    => ['label' => 'Departemen', 'rules' => 'required|is_not_unique[departemen.id]'],
            'program_kerja_id' => ['label' => 'Program kerja', 'rules' => 'permit_empty|is_not_unique[program_kerja.id]'],
            'judul'            => ['label' => 'Judul rapat', 'rules' => 'required|min_length[3]|max_length[150]'],
            'tanggal'          => ['label' => 'Tanggal', 'rules' => 'required|valid_date[Y-m-d]'],
            'waktu'            => ['label' => 'Waktu', 'rules' => 'required|regex_match[/^\d{2}:\d{2}(:\d{2})?$/]'],
            'lokasi'           => ['label' => 'Lokasi', 'rules' => 'required|max_length[100]'],
            'notulen'          => ['label' => 'Notulen', 'rules' => 'permit_empty|max_length[5000]'],
        ];
    }

    private function payload(): array
    {
        $p = $this->request->getPost();

        return [
            'departemen_id'    => has_role('admin') ? $p['departemen_id'] : auth_user('departemen_id'),
            'program_kerja_id' => ($p['program_kerja_id'] ?? '') ?: null,
            'judul'            => $p['judul'],
            'tanggal'          => $p['tanggal'],
            'waktu'            => $p['waktu'],
            'lokasi'           => $p['lokasi'],
            'notulen'          => ($p['notulen'] ?? '') ?: null,
        ];
    }
}
