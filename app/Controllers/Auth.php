<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel; // Import UserModel

class Auth extends BaseController
{
    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session = \Config\Services::session();
        helper(['form', 'url']); // Load helper form dan url
    }

    public function login()
    {
        // Jika sudah login, redirect ke halaman home atau dashboard
        if ($this->session->get('logged_in')) {
            return redirect()->to(base_url('/')); // Atau ke dashboard user
        }

        $data = [
            'title' => 'Login - AksiSukaMaju',
            'validation' => \Config\Services::validation() // Untuk menampilkan error validasi
        ];
        return view('auth/login', $data);
    }

    public function processLogin()
    {
        // Jika sudah login, redirect
        if ($this->session->get('logged_in')) {
            return redirect()->to(base_url('/'));
        }

        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[8]'
        ];

        if (! $this->validate($rules)) {
            // Jika validasi gagal, kembalikan ke form login dengan error
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Cari user berdasarkan email
        $user = $this->userModel->where('email', $email)->first();

        if (!$user) {
            // User tidak ditemukan
            $this->session->setFlashdata('error', 'Email atau password salah.');
            return redirect()->back()->withInput();
        }

        // Verifikasi password
        if (!password_verify($password, $user['password'])) {
            // Password salah
            $this->session->setFlashdata('error', 'Email atau password salah.');
            return redirect()->back()->withInput();
        }

        // Login sukses, buat sesi
        $ses_data = [
            'user_id'    => $user['id'],
            'user_nama'  => $user['nama'],
            'user_email' => $user['email'],
            'logged_in'  => TRUE
        ];
        $this->session->set($ses_data);

        // Redirect ke halaman yang diinginkan setelah login
        $this->session->setFlashdata('success', 'Selamat datang kembali, ' . $user['nama'] . '!');
        return redirect()->to(base_url('/')); // Atau ke dashboard user
    }

    public function register()
    {
        // Jika sudah login, redirect
        if ($this->session->get('logged_in')) {
            return redirect()->to(base_url('/'));
        }

        $data = [
            'title' => 'Daftar Akun Baru - AksiSukaMaju',
            'validation' => \Config\Services::validation()
        ];
        return view('auth/register', $data);
    }

    public function processRegister()
    {
        // Jika sudah login, redirect
        if ($this->session->get('logged_in')) {
            return redirect()->to(base_url('/'));
        }

        $rules = [
            'nama'      => 'required|min_length[3]|max_length[100]',
            'email'     => 'required|valid_email|is_unique[users.email]',
            'password'  => 'required|min_length[8]',
            'pass_confirm' => 'required_with[password]|matches[password]' // Konfirmasi password
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama'      => $this->request->getPost('nama'),
            'email'     => $this->request->getPost('email'),
            'password'  => $this->request->getPost('password'), // Akan di-hash oleh model
            'no_hp'     => $this->request->getPost('no_hp'),
            'alamat'    => $this->request->getPost('alamat')
        ];

        if ($this->userModel->insert($data)) {
            $this->session->setFlashdata('success', 'Akun Anda berhasil dibuat! Silakan login.');
            return redirect()->to(base_url('login'));
        } else {
            // Error dari model (misal karena validasi custom yang lebih kompleks)
            $this->session->setFlashdata('error', 'Gagal membuat akun. Silakan coba lagi.');
            return redirect()->back()->withInput();
        }
    }

    public function logout()
    {
        // Hancurkan semua sesi yang terkait dengan user
        $this->session->destroy();
        $this->session->setFlashdata('success', 'Anda telah berhasil logout.');
        return redirect()->to(base_url('login')); // Arahkan kembali ke halaman login
    }
}