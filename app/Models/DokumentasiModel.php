<?php namespace App\Models;

use CodeIgniter\Model;

class DokumentasiModel extends Model
{
    protected $table          = 'dokumentasi';
    protected $primaryKey     = 'id';
    protected $useAutoIncrement = true;
    protected $returnType     = 'array';
    protected $useSoftDeletes = false; // Sesuaikan jika Anda menggunakan soft delete

    protected $allowedFields  = ['kegiatan_id', 'file', 'jenis', 'deskripsi']; // Pastikan semua kolom yang bisa diisi ada di sini

    // Pengaturan Timestamp
    protected $useTimestamps  = true; // Aktifkan jika Anda ingin CodeIgniter mengisi created_at secara otomatis
    protected $createdField   = 'created_at'; // Nama kolom untuk timestamp pembuatan
    protected $updatedField   = ''; // Set ke string kosong atau false jika Anda tidak memiliki kolom 'updated_at' di tabel dokumentasi
    protected $deletedField   = 'deleted_at'; // Hanya jika useSoftDeletes true

    // Aturan validasi (opsional, bisa juga di controller)
    protected $validationRules    = [];
    protected $validationMessages = [];
    protected $skipValidation     = false;
}