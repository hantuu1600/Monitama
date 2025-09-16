<?php

namespace App\Models;

use CodeIgniter\Model;

class HargaModel extends Model
{
    protected $table            = 'harga';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields    = [
        'user_id',
        'nomenklatur',
        'satuan',
        'harga_satuan',
        'sumber_data_harga',
        'bulan',
        'tahun',
        'unit',
        'status_approval',
        'approved_by',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
