<?php

namespace App\Models;

use CodeIgniter\Model;

class KegiatanModel extends Model
{
    protected $table          = 'kegiatan';
    protected $primaryKey     = 'id';
    protected $useAutoIncrement = true;
    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    // **KOREKSI PENTING DI SINI:**
    // Pastikan ini sesuai dengan nama kolom updated_at di tabel 'kegiatan' Anda.
    // Jika tidak ada kolom updated_at, set ke ''; atau false;
    protected $updatedField   = 'updated_at'; 
    protected $deletedField   = null;

    // **KOREKSI PENTING DI SINI:** Pastikan ini sesuai dengan NAMA KOLOM di database Anda
    protected $allowedFields  = [
        'judul',           // <-- Di Controller, kita akan mengambil 'judul' untuk nama kegiatan
        'gambar',
        'tanggal',         // <-- Di Controller, kita akan mengambil 'tanggal' untuk tanggal kegiatan
        'waktu',
        'lokasi',
        'map_link',
        'deskripsi',
        'manfaat',
        'persyaratan',
        'jumlah_relawan',
        'kebutuhan_logistik',
        'status'
    ];
}