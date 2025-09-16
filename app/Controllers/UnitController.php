<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\HargaModel;

class UnitController extends BaseController
{
   
    public function index()
    {
        $hargaModel = new HargaModel();
        $userId = session()->get('user_id');
        $data['harga_list'] = $hargaModel->where('user_id', $userId)->findAll();
        return view('unit/dashboard', $data);
    }

   
    public function create()
    {
        return view('unit/create_harga');
    }

    
    public function store()
    {
        $hargaModel = new HargaModel();
        $userId = session()->get('user_id');
        $unitName = session()->get('unit_name') ?? 'Nama Unit Default';

        $data = [
            'nomenklatur'       => $this->request->getPost('nomenklatur'),
            'satuan'            => $this->request->getPost('satuan'),
            'harga_satuan'      => $this->request->getPost('harga_satuan'),
            'sumber_data_harga' => $this->request->getPost('sumber_data_harga'),
            'bulan'             => $this->request->getPost('bulan'),
            'tahun'             => $this->request->getPost('tahun'),
            'user_id'           => $userId,
            'unit'              => $unitName,
        ];

        if ($hargaModel->save($data)) {
            return redirect()->to('/unit/dashboard')->with('message', 'Data berhasil ditambahkan dan menunggu persetujuan.');
        } else {
            return redirect()->back()->withInput()->with('errors', $hargaModel->errors());
        }
    }
}
