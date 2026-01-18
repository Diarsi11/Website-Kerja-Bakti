<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class AuthAdmin extends BaseController
{
    /**
     * Menampilkan form login admin.
     */
    public function loginForm()
    {
        // Logika untuk menampilkan form login
        return view('Admin/login'); // Pastikan view ini ada di app/Views/Admin/login.php
    }

    /**
     * Memproses permintaan login admin.
     */
    public function login()
    {
        $session = session();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // --- Logika otentikasi (verifikasi username dan password) ---
        // Ini adalah contoh sederhana. Dalam aplikasi nyata, Anda akan:
        // 1. Mengambil data pengguna dari database (misal: menggunakan UserModel).
        // 2. Memverifikasi password yang di-hash (misal: password_verify($password, $user['password'])).

        // Contoh dummy otentikasi:
        if ($username === 'admin' && $password === 'password123') { // Ganti dengan logika otentikasi nyata
            $session->set([
                'isLoggedInAdmin' => true,
                'adminUsername'   => $username,
                // Anda bisa menyimpan data admin lain di sini
            ]);
            return redirect()->to(base_url('admin/dashboard'))->with('message', 'Login berhasil!');
        } else {
            $session->setFlashdata('error', 'Username atau password salah.');
            return redirect()->back()->withInput();
        }
    }

    /**
     * Melakukan proses logout admin (menghancurkan sesi).
     */
    public function logout()
    {
        $session = session();
        $session->destroy(); // Menghancurkan semua data sesi

        // Redirect ke halaman login admin dengan pesan sukses
        return redirect()->to(base_url('admin/login'))->with('message', 'Anda telah berhasil logout.');
    }
}
