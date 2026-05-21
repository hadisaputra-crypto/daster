<?php

namespace App\Controllers\Admin;

use App\Models\UserModel;

class Auth extends \App\Controllers\BaseController
{

    public function login()
    {
        // Jika sudah login, redirect ke dashboard
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/admin/dashboard');
        }

        helper('setting');
        return view('admin/login', ['shop_name' => get_setting('shop_name', 'Daster Cantik')]);
    }

    public function loginProcess()
    {
        $session = session();
        $model = new UserModel();
        
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        
        $user = $model->where('email', $email)->first();
        
        if ($user) {
            $pass_hash = $user['password'];
            // Verifikasi password hash
            if (password_verify($password, $pass_hash)) {
                $ses_data = [
                    'id'         => $user['id'],
                    'email'      => $user['email'],
                    'isLoggedIn' => TRUE
                ];
                $session->set($ses_data);
                return redirect()->to('/admin/dashboard');
            } else {
                $session->setFlashdata('error', 'Password salah.');
                return redirect()->to('/admin/login')->withInput();
            }
        } else {
            $session->setFlashdata('error', 'Email tidak ditemukan.');
            return redirect()->to('/admin/login')->withInput();
        }
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/admin/login')->with('success', 'Berhasil logout.');
    }
}
