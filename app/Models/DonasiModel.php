<?php

namespace App\Models;

use CodeIgniter\Model;

class DonasiModel extends Model
{
    protected $table          = 'donasi';
    protected $primaryKey     = 'id';
    protected $useAutoIncrement = true;
    protected $returnType     = 'array';
    protected $useSoftDeletes = false; // Sudah benar
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at'; // Sudah benar jika useSoftDeletes false
    protected $allowedFields  = [
        'user_id',
        'kegiatan_id',
        'jenis_donasi',
        'jumlah',
        'nama_barang',
        'kondisi',
        'keterangan',
        'status',
        'bukti_transfer'
    ];
}