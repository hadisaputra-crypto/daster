<?php

namespace App\Controllers\Admin;

use App\Models\UserModel;

class Profile extends \App\Controllers\BaseController
{

    public function edit()
    {
        $userId = session()->get('id');
        $model = new UserModel();
        $user = $model->find($userId);

        if (empty($user)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('User tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Profil',
            'user'  => $user,
        ];

        return view('admin/profile/edit', $data);
    }

    public function update()
    {
        $userId = session()->get('id');
        $model = new UserModel();
        $user = $model->find($userId);

        if (empty($user)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('User tidak ditemukan.');
        }

        $rules = [
            'email' => 'required|valid_email|is_unique[users.email,id,' . $userId . ']',
        ];

        $password = $this->request->getPost('password');

        if (!empty($password)) {
            $rules['password'] = 'required|min_length[8]';
            $rules['pass_confirm'] = 'required|matches[password]';
        }

        if (!$this->validate($rules)) {
            return redirect()->to('/admin/profile')->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'email' => $this->request->getPost('email'),
        ];

        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $model->update($userId, $data);

        session()->set('email', $data['email']);

        return redirect()->to('/admin/profile')->with('success', 'Profil berhasil diperbarui.');
    }
}
