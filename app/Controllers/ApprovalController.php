<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\HargaModel;

class ApprovalController extends BaseController
{

    public function index()
    {
        $hargaModel = new HargaModel();
        $data['pending_list'] = $hargaModel->where('status_approval', 'pending')->findAll();
        $data['history_list'] = $hargaModel->whereIn('status_approval', ['approved', 'rejected'])->findAll();

        return view('approval/dashboard', $data);
    }

    public function approve($id)
    {
        $hargaModel = new HargaModel();
        $approverId = session()->get('user_id');

        $data = [
            'status_approval' => 'approved',
            'approved_by'     => $approverId
        ];

        $hargaModel->update($id, $data);

        return redirect()->to('/approval/dashboard')->with('message', 'Data berhasil disetujui.');
    }

    public function reject($id)
    {
        $hargaModel = new HargaModel();
        $approverId = session()->get('user_id');

        $data = [
            'status_approval' => 'rejected',
            'approved_by'     => $approverId
        ];

        $hargaModel->update($id, $data);

        return redirect()->to('/approval/dashboard')->with('message', 'Data berhasil ditolak.');
    }
}
