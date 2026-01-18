<?php

namespace App\Models;

use CodeIgniter\Model;

class RelawanKegiatanModel extends Model
{
    protected $table          = 'relawan_kegiatan';
    protected $primaryKey     = 'id';
    protected $useAutoIncrement = true;
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at'; // Jika tidak pakai soft delete, bisa diatur null atau false
    protected $allowedFields  = [
        'user_id',
        'kegiatan_id',
        'status',
        'pesan_relawan'
    ];
}