<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class ProfileController extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $userId = session()->get('user_id');
        $data['user'] = $userModel->find($userId);

        return view('profile/index', $data);
    }

    public function updatePassword()
    {
        $userModel = new UserModel();
        $userId = session()->get('user_id');
        $user = $userModel->find($userId);

        $oldPassword = $this->request->getPost('old_password');
        $newPassword = $this->request->getPost('new_password');
        $confirmPassword = $this->request->getPost('confirm_password');

        
        if (!password_verify($oldPassword, $user['password'])) {
            return redirect()->back()->with('error', 'Password lama salah.');
        }

       
        if ($newPassword !== $confirmPassword) {
            return redirect()->back()->with('error', 'Konfirmasi password baru tidak cocok.');
        }
        if (strlen($newPassword) < 8) {
            return redirect()->back()->with('error', 'Password baru minimal harus 8 karakter.');
        }

       
        $data = ['password' => $newPassword];
        if ($userModel->update($userId, $data)) {
            return redirect()->to('/profile')->with('message', 'Password berhasil diubah.');
        } else {
            return redirect()->back()->with('error', 'Gagal mengubah password.');
        }
    }
}
