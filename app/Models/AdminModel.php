<?php
namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $table      = 'admins';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'username', 'password', 'email'];
    
    /**
     * Cari admin berdasarkan username dan password (plain text)
     */
    public function getAdminByCredentials($username, $password)
    {
        return $this->where('username', $username)
                   ->where('password', $password)
                   ->first();
    }
}