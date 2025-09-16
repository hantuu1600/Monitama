<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        
        return view('auth/login');
    }

    public function attemptLogin()
    {
        $session = session();
        $userModel = new UserModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        
        $user = $userModel->where('email', $email)->first();

        if ($user) {
            
            if (password_verify($password, $user['password'])) {
                
                $sessionData = [
                    'user_id'    => $user['id'],
                    'username'   => $user['username'],
                    'email'      => $user['email'],
                    'role'       => $user['role'],
                    'unit_name'  => $user['unit_name'],
                    'isLoggedIn' => TRUE
                ];
                $session->set($sessionData);

            
                switch ($user['role']) {
                    case 'admin':
                        return redirect()->to('/admin/dashboard');
                    case 'approval':
                        return redirect()->to('/approval/dashboard');
                    case 'unit':
                        return redirect()->to('/unit/dashboard');
                }
            }
        }

       
        $session->setFlashdata('msg', 'Email atau Password Salah');
        return redirect()->to('/login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
