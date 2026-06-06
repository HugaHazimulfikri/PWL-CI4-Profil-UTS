<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    protected $userModel;

    function __construct()
    {
        helper('form');
        $this->userModel = new UserModel();
    }

    public function login()
    {
        // Mengecek apakah ada request POST dari form
        if ($this->request->getPost()) {
            $rules = [
                'username' => 'required|min_length[6]',
                'password' => 'required|min_length[7]|numeric',
            ];
            
            $username = $this->request->getVar('username');
            $password = $this->request->getVar('password');

            // Menggunakan query builder untuk mencari data user berdasarkan username
            $dataUser = $this->userModel->where(['username' => $username])->first();

            // Pengecekan apakah data user ditemukan
            if ($dataUser) {
                // Mengecek kecocokan password menggunakan password_verify
                if (password_verify($password, $dataUser['password'])) {
                    
                    // Mengatur zona waktu ke WIB
                    date_default_timezone_set('Asia/Jakarta');

                    // Menyimpan data ke session
                    session()->set([
                        'username'     => $dataUser['username'],
                        'role'         => $dataUser['role'],
                        'email'        => isset($dataUser['email']) ? $dataUser['email'] : '111202415949@mhs.dinus.ac.id',
                        'waktu_login'  => date('Y-m-d H:i:s'),
                        'status_login' => 'Sudah Login',
                        'isLoggedIn'   => TRUE
                    ]);

                    return redirect()->to(base_url('/'));
                } else {
                    session()->setFlashdata('failed', 'Username & Password Salah');
                    return redirect()->back();
                }
            } else {
                session()->setFlashdata('failed', 'Username Tidak Ditemukan');
                return redirect()->back();
            }
        } else {
            return view('v_login');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('login');
    }
}