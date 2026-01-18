<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\RelawanKegiatanModel; // Import Model RelawanKegiatan
use App\Models\KegiatanModel;         // Import Model Kegiatan

class Relawan extends BaseController
{
    protected $relawanKegiatanModel; // Properti untuk RelawanKegiatanModel
    protected $kegiatanModel;      // Properti untuk KegiatanModel
    protected $session;            // Properti untuk Session
    protected $helpers = ['form', 'url']; // Tambahkan helper 'form' dan 'url' jika belum ada

    public function __construct()
    {
        // Load session service
        $this->session = \Config\Services::session();
        // Inisialisasi Model
        $this->relawanKegiatanModel = new RelawanKegiatanModel();
        $this->kegiatanModel = new KegiatanModel(); 
    }

    /**
     * Menampilkan form pendaftaran relawan.
     * Halaman ini hanya bisa diakses oleh user yang sudah login.
     *
     * @param int|null $activityId ID kegiatan yang dipilih (opsional)
     */
    public function index($activityId = null)
    {
        // Cek apakah user sudah login
        if (!$this->session->get('logged_in')) {
            return redirect()->to(base_url('login'))->with('error', 'Anda harus login untuk mendaftar sebagai relawan.');
        }
        
        // Ambil semua kegiatan yang statusnya 'terjadwal' atau 'berlangsung' dari database
        $activities = $this->kegiatanModel->whereIn('status', ['terjadwal', 'berlangsung'])->findAll();

        // Cari kegiatan berdasarkan ID jika ada dan cek apakah user sudah terdaftar
        $selectedActivity = null;
        if ($activityId) {
            $selectedActivity = $this->kegiatanModel->find($activityId);

            // Jika kegiatan ditemukan, cek apakah user sudah terdaftar sebagai relawan untuk kegiatan ini
            if ($selectedActivity) {
                $userId = $this->session->get('user_id');
                $existingRelawan = $this->relawanKegiatanModel
                                        ->where('user_id', $userId)
                                        ->where('kegiatan_id', $selectedActivity->id) // <--- PERBAIKAN DI SINI
                                        ->first();
                if ($existingRelawan) {
                    // Jika user sudah terdaftar, redirect ke dashboard dengan pesan error
                    return redirect()->to(base_url('dashboard'))->with('error', 'Anda sudah terdaftar sebagai relawan untuk kegiatan ini.');
                }
            }
        }

        $data = [
            'title'            => 'Daftar Relawan - AksiSukaMaju',
            'activities'       => $activities,         // Kirim daftar kegiatan yang aktif
            'selectedActivity' => $selectedActivity,   // Kirim kegiatan yang dipilih (jika ada)
            'validation'       => \Config\Services::validation() // Kirim service validation
        ];

        return view('relawan/index', $data);
    }

    /**
     * Memproses data pendaftaran relawan dari form.
     */
    public function submit()
    {
        // Cek apakah request datang dari form (method POST)
        // Menggunakan strtolower() untuk perbandingan yang tidak peka huruf besar/kecil
        if (strtolower($this->request->getMethod()) !== 'post') {
            return redirect()->back();
        }

        // Cek apakah user sudah login sebelum submit
        if (!$this->session->get('logged_in')) {
            return redirect()->to(base_url('login'))->with('error', 'Anda harus login untuk mendaftar relawan.');
        }

        $userId = $this->session->get('user_id'); // Ambil user_id dari session

        // 1. Validasi Input Form
        $rules = [
            'kegiatan_id'   => 'required|integer',
            'pesan_relawan' => 'permit_empty|max_length[255]',
        ];

        // Ambil ID kegiatan dari request POST
        $kegiatanId = $this->request->getPost('kegiatan_id');

        // Cek apakah user sudah terdaftar untuk kegiatan ini (pencegahan pendaftaran ganda)
        $existingRelawan = $this->relawanKegiatanModel
                                ->where('user_id', $userId)
                                ->where('kegiatan_id', $kegiatanId)
                                ->first();

        if ($existingRelawan) {
            // Jika user sudah terdaftar untuk kegiatan ini, kembalikan dengan error
            return redirect()->back()->with('error', 'Anda sudah terdaftar sebagai relawan untuk kegiatan ini.');
        }

        // Jalankan validasi
        if (!$this->validate($rules)) {
            // Jika validasi gagal, kembalikan ke form dengan error
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // 2. Siapkan Data Pendaftaran Relawan untuk Database
        $relawanData = [
            'user_id'       => $userId,
            'kegiatan_id'   => $kegiatanId,
            'status'        => 'menunggu konfirmasi', // Status awal pendaftaran
            'pesan_relawan' => $this->request->getPost('pesan_relawan'),
            // created_at dan updated_at akan diisi otomatis oleh Model karena useTimestamps = true
        ];

        // 3. Insert Data ke Database
        if ($this->relawanKegiatanModel->insert($relawanData)) {
            return redirect()->to(base_url('dashboard'))->with('success', 'Pendaftaran relawan berhasil! Pendaftaran Anda sedang menunggu konfirmasi.');
        } else {
            // Tangani jika insert gagal dan tampilkan error Model (untuk debugging di log server)
            log_message('error', 'Gagal menyimpan data relawan. Error Model: ' . json_encode($this->relawanKegiatanModel->errors()));
            return redirect()->back()->with('error', 'Gagal mendaftar sebagai relawan. Silakan coba lagi.');
        }
    }
}