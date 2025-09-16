<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\MasterUnitModel;

class UserController extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $data['users'] = $userModel->findAll();
        return view('admin/users/index', $data);
    }

    public function create()
    {
        $unitModel = new MasterUnitModel();
        $data['units'] = $unitModel->orderBy('nama_unit', 'ASC')->findAll(); // <-- Diperbaiki & Disempurnakan
        return view('admin/users/create', $data);
    }

    public function store()
    {
        $userModel = new UserModel();
        $data = [
            'username'  => $this->request->getPost('username'),
            'email'     => $this->request->getPost('email'),
            'password'  => $this->request->getPost('password'),
            'role'      => $this->request->getPost('role'),
            'unit_name' => $this->request->getPost('unit_name'), // <-- DITAMBAHKAN
        ];

        if ($userModel->save($data)) {
            return redirect()->to('/admin/users')->with('message', 'User berhasil ditambahkan.');
        } else {
            return redirect()->back()->withInput()->with('errors', $userModel->errors());
        }
    }

    public function edit($id)
    {
        $userModel = new UserModel();
        $unitModel = new MasterUnitModel(); // <-- DITAMBAHKAN

        $data['user'] = $userModel->find($id);
        // Ambil juga daftar unit untuk form edit
        $data['units'] = $unitModel->orderBy('nama_unit', 'ASC')->findAll(); // <-- DITAMBAHKAN

        return view('admin/users/edit', $data);
    }

    public function update($id)
    {
        $userModel = new UserModel();
        $data = [
            'username'  => $this->request->getPost('username'),
            'email'     => $this->request->getPost('email'),
            'role'      => $this->request->getPost('role'),
            'unit_name' => $this->request->getPost('unit_name'), // <-- DITAMBAHKAN
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = $password;
        }

        if ($userModel->update($id, $data)) {
            return redirect()->to('/admin/users')->with('message', 'User berhasil diupdate.');
        } else {
            return redirect()->back()->withInput()->with('errors', $userModel->errors());
        }
    }

    public function delete($id)
    {
        $userModel = new UserModel();
        $userModel->delete($id);
        return redirect()->to('/admin/users')->with('message', 'User berhasil dihapus.');
    }
}
