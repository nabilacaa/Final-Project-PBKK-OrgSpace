<?php

namespace App\Controllers;

use App\Models\DepartemenModel;
use App\Models\UserModel;

/** Profil & ganti password untuk user yang sedang login. */
class Profil extends BaseController
{
    public function index()
    {
        $user = (new UserModel())->find(auth_user('id'));
        $dept = $user['departemen_id'] ? (new DepartemenModel())->find($user['departemen_id']) : null;

        return view('profil/index', ['title' => 'Profil Saya', 'row' => $user, 'dept' => $dept]);
    }

    public function update()
    {
        $id    = (int) auth_user('id');
        $rules = [
            'nama'  => ['label' => 'Nama', 'rules' => 'required|min_length[3]|max_length[100]'],
            'email' => ['label' => 'Email', 'rules' => 'required|valid_email|is_unique[users.email,id,' . $id . ']'],
            'no_hp' => ['label' => 'No. HP', 'rules' => 'permit_empty|numeric|min_length[10]|max_length[15]'],
        ];
        if (! $this->validate($rules)) {
            return $this->backWithErrors();
        }
        $data = [
            'nama'  => $this->request->getPost('nama'),
            'email' => strtolower((string) $this->request->getPost('email')),
            'no_hp' => $this->request->getPost('no_hp') ?: null,
        ];
        (new UserModel())->update($id, $data);
        session()->set('user', array_merge(auth_user(), ['nama' => $data['nama'], 'email' => $data['email']]));

        return redirect()->to('/profil')->with('success', 'Profil berhasil diperbarui.');
    }

    public function password()
    {
        $rules = [
            'password_lama'       => ['label' => 'Password lama', 'rules' => 'required'],
            'password_baru'       => ['label' => 'Password baru', 'rules' => 'required|min_length[6]|max_length[72]'],
            'konfirmasi_password' => ['label' => 'Konfirmasi password', 'rules' => 'required|matches[password_baru]'],
        ];
        if (! $this->validate($rules)) {
            return $this->backWithErrors();
        }
        $model = new UserModel();
        $user  = $model->find(auth_user('id'));
        if (! password_verify((string) $this->request->getPost('password_lama'), $user['password'])) {
            return redirect()->back()->with('errors', ['password_lama' => 'Password lama tidak sesuai.']);
        }
        $model->update($user['id'], ['password' => password_hash((string) $this->request->getPost('password_baru'), PASSWORD_DEFAULT)]);

        return redirect()->to('/profil')->with('success', 'Password berhasil diganti.');
    }
}
