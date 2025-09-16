<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\UserModel;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $userModel = new UserModel();

        // Data untuk user admin
        $adminData = [
            'username' => 'admin',
            'email'    => 'admin@widyatama.ac.id',
            'password' => 'admin', 
            'role'     => 'admin',
        ];

        
        $userModel->save($adminData);

        echo "Akun admin berhasil dibuat.\n";
        echo "Email: admin@widyatama.ac.id\n";
        echo "Password: admin\n";
    }
}
