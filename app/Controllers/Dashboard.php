<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;
use App\Models\RelawanKegiatanModel; 
use App\Models\DonasiModel;
use App\Models\KegiatanModel;

class Dashboard extends BaseController
{
    protected $userModel;
    protected $relawanKegiatanModel; 
    protected $donasiModel;
    protected $kegiatanModel;
    protected $session;

    public function __construct()
    {
        // Inisialisasi Session
        $this->session = \Config\Services::session();

        // Inisialisasi Model
        $this->userModel = new UserModel();
        $this->relawanKegiatanModel = new RelawanKegiatanModel(); // Inisialisasi
        $this->donasiModel = new DonasiModel();
        $this->kegiatanModel = new KegiatanModel();
    }

    public function index()
    {
        // Cek apakah user sudah login
        if (!$this->session->get('logged_in')) {
            return redirect()->to(base_url('login'))->with('error', 'Anda harus login untuk mengakses halaman ini.');
        }

        // Ambil user_id dari sesi
        $userId = $this->session->get('user_id');

        // 1. Ambil Data Profil Pengguna dari Database
        $userData = $this->userModel->find($userId);

        if (!$userData) {
            // Jika data user tidak ditemukan di DB, mungkin sesi invalid atau user_id salah
            return redirect()->to(base_url('login'))->with('error', 'Data pengguna tidak ditemukan. Silakan login kembali.');
        }

        // 2. Ambil Riwayat Relawan dari Database
        // Menggunakan join untuk mendapatkan detail kegiatan
        $riwayatRelawanDb = $this->relawanKegiatanModel // Gunakan RelawanKegiatanModel
                               ->select('relawan_kegiatan.*, kegiatan.judul, kegiatan.tanggal AS tanggal_kegiatan')
                               ->join('kegiatan', 'kegiatan.id = relawan_kegiatan.kegiatan_id')
                               ->where('relawan_kegiatan.user_id', $userId)
                               ->orderBy('relawan_kegiatan.created_at', 'DESC')
                               ->findAll();
        
        // Memformat data agar sesuai dengan yang diharapkan di view
        $formattedRelawan = [];
        foreach ($riwayatRelawanDb as $item) {
            $formattedRelawan[] = [
                'kegiatan' => esc($item['judul']), // Kolom di KegiatanModel adalah 'judul'
                'tanggal'  => date('d M Y', strtotime($item['tanggal_kegiatan'])), // Kolom tanggal kegiatan
                'status'   => esc($item['status']), // Status dari relawan_kegiatan
            ];
        }

        // 3. Ambil Riwayat Donasi dari Database
        // Menggunakan join untuk mendapatkan detail kegiatan
        $riwayatDonasiDb = $this->donasiModel
                              ->select('donasi.*, kegiatan.judul') // Kolom di KegiatanModel adalah 'judul'
                              ->join('kegiatan', 'kegiatan.id = donasi.kegiatan_id')
                              ->where('donasi.user_id', $userId)
                              ->orderBy('donasi.created_at', 'DESC')
                              ->findAll();

        // Memformat data agar sesuai dengan yang diharapkan di view
        $formattedDonasi = [];
        foreach ($riwayatDonasiDb as $item) {
            $donasiDetail = '';
            if ($item['jenis_donasi'] === 'Uang') {
                $donasiDetail = 'Rp ' . number_format($item['jumlah'], 0, ',', '.');
            } else { // Barang
                // Jika 'jumlah' adalah 1 untuk barang, tampilkan hanya nama barang
                if ($item['jumlah'] == 1 && !empty($item['nama_barang'])) {
                    $donasiDetail = esc($item['nama_barang']);
                } else if (!empty($item['nama_barang'])) {
                    $donasiDetail = esc($item['jumlah']) . ' ' . esc($item['nama_barang']);
                } else {
                    $donasiDetail = esc($item['keterangan']); // Fallback ke keterangan jika nama_barang kosong
                }
                // Anda bisa tambahkan kondisi barang jika mau: ' (' . esc($item['kondisi']) . ')'
            }

            $formattedDonasi[] = [
                'kegiatan' => esc($item['judul']), // Nama kegiatan
                'donasi'   => $donasiDetail,
                'tanggal'  => date('d M Y H:i', strtotime($item['created_at'])), // Tanggal dan waktu donasi
                'status'   => esc($item['status']), // Status dari donasi
            ];
        }

        $data = [
            'title'          => 'Dashboard User - AksiSukaMaju',
            'userData'       => $userData,         // Data user dari DB
            'riwayatDonasi'  => $formattedDonasi,  // Data donasi dari DB
            'riwayatRelawan' => $formattedRelawan  // Data relawan dari DB
        ];
        
        return view('dashboard/index', $data);
    }
}