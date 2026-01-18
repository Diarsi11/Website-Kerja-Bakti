<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\DonasiModel;
use App\Models\KegiatanModel;

class Donasi extends BaseController
{
    protected $donasiModel;
    protected $kegiatanModel;
    protected $session;
    protected $helpers = ['form', 'url'];

    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->donasiModel = new DonasiModel();
        $this->kegiatanModel = new KegiatanModel();
    }

    public function index()
    {
        if (!$this->session->get('logged_in')) {
            return redirect()->to(base_url('login'))->with('error', 'Anda harus login untuk bisa berdonasi.');
        }

        $activities = $this->kegiatanModel->whereIn('status', ['terjadwal', 'berlangsung'])->findAll();

        $data = [
            'title'      => 'Form Donasi - AksiSukaMaju',
            'activities' => $activities,
            'validation' => \Config\Services::validation()
        ];

        return view('donasi/index', $data);
    }

    public function submit()
    {
        // Cek apakah request datang dari form (method POST) - Perbaikan case-sensitivity di sini
        if (strtolower($this->request->getMethod()) !== 'post') {
            return redirect()->back();
        }

        // 1. Validasi Input Form
        $rules = [
            'kegiatan_id'    => 'required|integer',
            'jenis_donasi'   => 'required|in_list[Uang,Barang]',
            'deskripsi'      => 'required|max_length[255]',
            'bukti_transfer' => 'uploaded[bukti_transfer]|max_size[bukti_transfer,1024]|ext_in[bukti_transfer,jpg,jpeg,png,pdf]',
        ];

        if ($this->request->getPost('jenis_donasi') === 'Uang') {
            $rules['jumlah'] = 'required|numeric|greater_than[0]';
        } else {
            $rules['jumlah'] = 'permit_empty|numeric';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // 2. Unggah File Bukti Transfer
        $file = $this->request->getFile('bukti_transfer');
        $bukti_transfer_path = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $uploadDir = ROOTPATH . 'public/uploads/donasi';

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            if (!is_writable($uploadDir)) {
                log_message('error', 'Folder upload tidak dapat ditulisi: ' . $uploadDir);
                return redirect()->back()->with('error', 'Terjadi masalah saat mengunggah file (izin folder).');
            }

            try {
                $file->move($uploadDir, $newName);
                $bukti_transfer_path = 'uploads/donasi/' . $newName;
            } catch (\Exception $e) {
                log_message('error', 'Gagal memindahkan file bukti transfer: ' . $e->getMessage());
                return redirect()->back()->with('error', 'Gagal mengunggah bukti transfer. Silakan coba lagi.');
            }
        } else {
            if ($this->request->getPost('jenis_donasi') === 'Uang') {
                return redirect()->back()->with('error', 'Gagal mengunggah bukti transfer atau bukti transfer wajib untuk donasi uang.');
            }
        }

        // 3. Siapkan Data Donasi untuk Database
        $jenisDonasi = $this->request->getPost('jenis_donasi');
        $jumlahForm = $this->request->getPost('jumlah');
        $deskripsiForm = $this->request->getPost('deskripsi');

        $namaBarang = null;
        $keteranganDb = null;
        $kondisiBarang = null;

        if ($jenisDonasi === 'Uang') {
            $keteranganDb = $deskripsiForm;
            $namaBarang = null;
            $kondisiBarang = null;
        } else {
            $namaBarang = $deskripsiForm;
            $keteranganDb = null;

            if (empty($jumlahForm)) {
                $jumlahForm = 1;
            }
            $kondisiBarang = 'baru';
        }

        $donasiData = [
            'user_id'        => $this->session->get('user_id'), // <--- INI KOREKSI PENTINGNYA!
            'kegiatan_id'    => $this->request->getPost('kegiatan_id'),
            'jenis_donasi'   => $jenisDonasi,
            'jumlah'         => $jumlahForm,
            'nama_barang'    => $namaBarang,
            'kondisi'        => $kondisiBarang,
            'keterangan'     => $keteranganDb,
            'status'         => 'menunggu',
            'bukti_transfer' => $bukti_transfer_path,
        ];

        if ($donasiData['jenis_donasi'] === 'Barang' && empty($donasiData['jumlah'])) {
            $donasiData['jumlah'] = 1;
        }

        // 4. Insert Data ke Database
        if ($this->donasiModel->insert($donasiData)) {
            return redirect()->to(base_url('dashboard'))->with('success', 'Terima kasih atas donasi Anda! Donasi sedang menunggu konfirmasi.');
        } else {
            log_message('error', 'Gagal menyimpan data donasi ke database. Error Model: ' . json_encode($this->donasiModel->errors()));
            return redirect()->back()->with('error', 'Gagal menyimpan data donasi. Silakan coba lagi.');
        }
    }
}