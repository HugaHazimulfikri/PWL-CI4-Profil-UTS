<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class AuthController extends BaseController
{
    function __construct()
    {
        helper('form');
    }

    public function login()
    {
        // Mengecek apakah ada request POST dari form
        if ($this->request->getPost()) {
            $username = $this->request->getVar('username');
            $password = $this->request->getVar('password');

            // Data user statis sesuai kebutuhan profil
            $dataUser = [
                'username' => 'Huga', 
                'password' => '202cb962ac59075b964b07152d234b70', // password: 123 /
                'role'     => 'admin',
                'email'    => '111202415949@mhs.dinus.ac.id'
            ]; 

            if ($username == $dataUser['username']) {
                if (md5($password) == $dataUser['password']) {
                    
                    // Mengatur zona waktu ke WIB
                    date_default_timezone_set('Asia/Jakarta');

                    // Menyimpan data ke session sesuai instruksi UTS
                    session()->set([
                        'username'     => $dataUser['username'],
                        'role'         => $dataUser['role'],
                        'email'        => $dataUser['email'],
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