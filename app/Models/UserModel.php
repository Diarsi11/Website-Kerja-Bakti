<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table          = 'users';
    protected $primaryKey     = 'id';
    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false; // Ini sudah benar jika tidak pakai soft delete

    protected $allowedFields = ['nama', 'email', 'password', 'no_hp', 'alamat'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    // **KOREKSI PENTING DI SINI:**
    // Jika tabel 'users' Anda TIDAK memiliki kolom 'updated_at', set ke false atau kosong.
    // Jika ada, set ke 'updated_at'. Berdasarkan kode Anda, sepertinya tidak ada.
    protected $updatedField  = ''; // Atau set ke false: protected $updatedField = false;
    protected $deletedField  = ''; // Ini sudah benar jika tidak pakai soft delete

    protected $validationRules = [
        'nama'      => 'required|min_length[3]|max_length[100]',
        'email'     => 'required|valid_email|is_unique[users.email]',
        'password'  => 'required|min_length[8]',
        'no_hp'     => 'permit_empty|max_length[20]',
        'alamat'    => 'permit_empty'
    ];

    protected $validationMessages = [
        'email' => [
            'is_unique' => 'Maaf. Email tersebut sudah terdaftar.',
        ],
    ];

    protected $skipValidation = false;

    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }
}