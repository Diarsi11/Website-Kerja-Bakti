<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KegiatanModel;
use App\Models\UserModel;
use App\Models\DonasiModel;
use App\Models\DokumentasiModel;
use App\Models\AdminModel;
use App\Models\RelawanKegiatanModel; // Import RelawanKegiatanModel

class DashboardAdmin extends BaseController
{
    // Deklarasi properti model
    protected $kegiatanModel;
    protected $donasiModel;
    protected $userModel;
    protected $dokumentasiModel; // Pastikan ini diinisialisasi jika digunakan di metode lain
    protected $adminModel;       // Pastikan ini diinisialisasi jika digunakan di metode lain
    protected $relawanKegiatanModel; // Deklarasi properti untuk RelawanKegiatanModel

    public function __construct()
    {
        // Inisialisasi Model di konstruktor
        $this->kegiatanModel = new KegiatanModel();
        $this->donasiModel = new DonasiModel();
        $this->userModel = new UserModel();
        $this->dokumentasiModel = new DokumentasiModel(); // Inisialisasi
        $this->adminModel = new AdminModel();             // Inisialisasi
        $this->relawanKegiatanModel = new RelawanKegiatanModel(); // Inisialisasi RelawanKegiatanModel
    }

    /**
     * Menampilkan halaman dashboard utama admin.
     */
    public function index()
    {
        // Mengambil total kegiatan dari tabel 'kegiatan'
        $totalKegiatan = $this->kegiatanModel->countAllResults();

        // Mengambil total donasi dari kolom 'jumlah' di tabel 'donasi'
        $totalDonasiResult = $this->donasiModel->selectSum('jumlah')->first();
        $totalDonasi = $totalDonasiResult['jumlah'] ?? 0;

        // Mengambil total pengguna dari tabel 'users'
        $totalPengguna = $this->userModel->countAllResults();

        // --- Bagian baru: Mengambil pendaftaran relawan yang menunggu konfirmasi ---
        $pendingRelawanRegistrations = $this->relawanKegiatanModel
                                            ->select('relawan_kegiatan.*, users.nama as user_name, kegiatan.judul as kegiatan_judul')
                                            ->join('users', 'users.id = relawan_kegiatan.user_id')
                                            ->join('kegiatan', 'kegiatan.id = relawan_kegiatan.kegiatan_id')
                                            ->where('relawan_kegiatan.status', 'menunggu konfirmasi')
                                            ->orderBy('relawan_kegiatan.created_at', 'ASC') // Urutkan berdasarkan waktu pendaftaran
                                            ->findAll();
        // --- Akhir bagian baru ---

        // Menyiapkan data untuk dikirim ke view
        $data['title'] = 'Dashboard Admin';
        $data['totalKegiatan'] = $totalKegiatan;
        $data['totalDonasi'] = $totalDonasi;
        $data['totalPengguna'] = $totalPengguna;
        $data['pendingRelawanRegistrations'] = $pendingRelawanRegistrations; // Kirim data pendaftaran relawan ke view

        return view('Admin/DashboardAdmin', $data);
    }

// --- Metode baru: Menerima Pendaftaran Relawan ---
    public function approveRelawan($id)
    {
        // CodeIgniter 4 otomatis menangani Spoofing PUT jika rute diset .put
        if ($this->relawanKegiatanModel->update($id, ['status' => 'diterima'])) {
            return redirect()->to(base_url('admin/dashboard'))->with('message', 'Pendaftaran relawan berhasil diterima.');
        } else {
            return redirect()->to(base_url('admin/dashboard'))->with('error', 'Gagal menerima pendaftaran relawan.');
        }
    }

    // --- Metode baru: Menolak Pendaftaran Relawan ---
    public function rejectRelawan($id)
    {
        if ($this->relawanKegiatanModel->update($id, ['status' => 'ditolak'])) {
            return redirect()->to(base_url('admin/dashboard'))->with('message', 'Pendaftaran relawan berhasil ditolak.');
        } else {
            return redirect()->to(base_url('admin/dashboard'))->with('error', 'Gagal menolak pendaftaran relawan.');
        }
    }
    // --- Kegiatan ---
    public function kegiatanIndex() {
      $kegiatanModel = new KegiatanModel();
      $data['title'] = 'Daftar Kegiatan';
      $data['kegiatan_list'] = $kegiatanModel->findAll();
      return view('Admin/Kegiatan/Index', $data);
    }
    public function createKegiatan() {
      $data['title'] = 'Tambah Kegiatan Baru';
      return view('Admin/Kegiatan/Create', $data);
    }
    public function saveKegiatan() {
        $kegiatanModel = new KegiatanModel();
        $dokumentasiModel = new DokumentasiModel();

        // Validasi data kegiatan utama dan FILE GAMBAR UTAMA
        if (! $this->validate([
            'judul' => 'required|min_length[3]|max_length[100]',
            'gambar' => [ // <<< ATURAN VALIDASI UNTUK GAMBAR UTAMA
                'uploaded[gambar]', // Pastikan file diupload
                'max_size[gambar,2048]', // Maksimal 2MB (sesuai pesan di view)
                'is_image[gambar]', // Pastikan itu adalah gambar
                'mime_in[gambar,image/jpg,image/jpeg,image/png]', // Tipe MIME yang diizinkan
                'ext_in[gambar,jpg,jpeg,png]', // Ekstensi file yang diizinkan
            ],
            'deskripsi' => 'required', // Tambahkan ini jika belum ada dan itu field wajib
            'tanggal' => 'required|valid_date',
            'waktu' => 'permit_empty|max_length[50]', // Tambahkan jika ada validasi spesifik
            'lokasi' => 'permit_empty|max_length[255]',
            'map_link' => 'permit_empty|valid_url',
            'manfaat' => 'permit_empty',
            'persyaratan' => 'permit_empty',
            'jumlah_relawan' => 'permit_empty|integer',
            'kebutuhan_logistik' => 'permit_empty',
            'status' => 'required|in_list[terjadwal,berlangsung,selesai]',
            'media_file' => [
                'if_exist',
                'uploaded[media_file]',
                'max_size[media_file,10240]',
                'mime_in[media_file,image/jpg,image/jpeg,image/png,video/mp4,video/quicktime]',
                'ext_in[media_file,jpg,jpeg,png,mp4,mov]', // Tambahkan ekstensi jika belum ada
            ],
            'media_jenis' => 'permit_empty|in_list[foto,video]',
        ])) {
            // Mengirim error upload file jika ada
            $errors = $this->validator->getErrors();
            if (isset($errors['gambar'])) {
                session()->setFlashdata('error_upload', $errors['gambar']);
                unset($errors['gambar']); // Hapus dari daftar errors umum
            }
            if (isset($errors['media_file'])) {
                session()->setFlashdata('error_upload', (session()->getFlashdata('error_upload') ?? '') . ' ' . $errors['media_file']);
                unset($errors['media_file']); // Hapus dari daftar errors umum
            }
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        // Tangani unggahan file GAMBAR UTAMA kegiatan
        $gambarKegiatan = $this->request->getFile('gambar');
        $namaGambarKegiatan = null;

        if ($gambarKegiatan && $gambarKegiatan->isValid() && ! $gambarKegiatan->hasMoved()) {
            $newNameGambar = $gambarKegiatan->getRandomName();
            $uploadPathGambar = FCPATH . 'uploads/dokumentasi';

            if (!is_dir($uploadPathGambar)) {
                mkdir($uploadPathGambar, 0777, true);
            }
            $gambarKegiatan->move($uploadPathGambar, $newNameGambar);
            $namaGambarKegiatan = $newNameGambar;
        } else if ($gambarKegiatan && $gambarKegiatan->getError() != UPLOAD_ERR_NO_FILE) {
            // Jika ada masalah upload selain tidak ada file
            return redirect()->back()->withInput()->with('error_upload', 'Gagal mengunggah gambar utama: ' . $gambarKegiatan->getErrorString());
        }


        // Simpan data kegiatan utama
        $dataKegiatan = [
            'judul' => $this->request->getPost('judul'),
            'gambar' => $namaGambarKegiatan, // <<< SIMPAN NAMA FILE GAMBAR UTAMA DI SINI
            'deskripsi'      => $this->request->getPost('deskripsi'),
            'tanggal'        => $this->request->getPost('tanggal'),
            'waktu'          => $this->request->getPost('waktu'), // Pastikan ada di form Create.php
            'lokasi'         => $this->request->getPost('lokasi'),
            'map_link'       => $this->request->getPost('map_link'), // Pastikan ada di form Create.php
            'manfaat'        => $this->request->getPost('manfaat'), // Pastikan ada di form Create.php
            'persyaratan'    => $this->request->getPost('persyaratan'), // Pastikan ada di form Create.php
            'jumlah_relawan'   => $this->request->getPost('jumlah_relawan'),
            'kebutuhan_logistik' => $this->request->getPost('kebutuhan_logistik'),
            'status'         => $this->request->getPost('status'),
            // 'created_at' => date('Y-m-d H:i:s'), // Hapus jika model otomatis
            // 'updated_at' => date('Y-m-d H:i:s'), // Hapus jika model otomatis
        ];
        $this->kegiatanModel->save($dataKegiatan);
        $kegiatanId = $this->kegiatanModel->getInsertID();

        // Tangani unggahan file media tambahan jika ada (logic ini sudah ada dan terlihat benar)
        $fileMedia = $this->request->getFile('media_file');
        if ($fileMedia && $fileMedia->isValid() && ! $fileMedia->hasMoved()) {
            $newName = $fileMedia->getRandomName();
            $uploadPath = FCPATH . 'uploads/dokumentasi';

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            $fileMedia->move($uploadPath, $newName);

            // Simpan data media ke tabel dokumentasi
            $dataDokumentasi = [
                'kegiatan_id' => $kegiatanId,
                'file'        => $newName,
                'jenis'       => $this->request->getPost('media_jenis'),
                'deskripsi'   => $this->request->getPost('media_deskripsi'),
            ];
            $this->dokumentasiModel->save($dataDokumentasi);
        } elseif ($fileMedia && $fileMedia->getError() != UPLOAD_ERR_NO_FILE) {
            return redirect()->back()->withInput()->with('error_upload', 'Gagal mengunggah file media tambahan: ' . $fileMedia->getErrorString());
        }

        return redirect()->to(base_url('admin/kegiatan'))->with('message', 'Kegiatan berhasil ditambahkan!');
    }
    public function editKegiatan($id) {
        $kegiatanModel = new KegiatanModel();
        $dokumentasiModel = new DokumentasiModel();

        $data['title'] = 'Edit Kegiatan';
        $data['kegiatan'] = $kegiatanModel->find($id);

        if (empty($data['kegiatan'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kegiatan dengan ID ' . $id . ' tidak ditemukan.');
        }

        // Ambil dokumentasi yang terkait dengan kegiatan ini
        $data['dokumentasi_list'] = $dokumentasiModel->where('kegiatan_id', $id)->findAll();

        return view('Admin/Kegiatan/Edit', $data);
    }
    public function updateKegiatan($id) {
        $kegiatanModel = new KegiatanModel();
        $dokumentasiModel = new DokumentasiModel();

        // Ambil data kegiatan saat ini untuk validasi unik gambar
        $currentKegiatan = $kegiatanModel->find($id);

        // Validasi data kegiatan utama
        if (! $this->validate([
        'judul' => 'required|min_length[3]|max_length[100]',
            'gambar' => [ // <<< ATURAN VALIDASI UNTUK GAMBAR UTAMA DI UPDATE
                'if_exist', // Hanya validasi jika ada file baru diunggah
                'uploaded[gambar]',
                'max_size[gambar,2048]',
                'is_image[gambar]',
                'mime_in[gambar,image/jpg,image/jpeg,image/png]',
                'ext_in[gambar,jpg,jpeg,png]',
            ],
            'deskripsi' => 'required',
            'tanggal' => 'required|valid_date',
            'waktu' => 'permit_empty|max_length[50]',
            'lokasi' => 'permit_empty|max_length[255]',
            'map_link' => 'permit_empty|valid_url',
            'manfaat' => 'permit_empty',
            'persyaratan' => 'permit_empty',
            'jumlah_relawan' => 'permit_empty|integer',
            'kebutuhan_logistik' => 'permit_empty',
            'status' => 'required|in_list[terjadwal,berlangsung,selesai]',
            'media_file' => [
            'if_exist',
            'uploaded[media_file]',
            'max_size[media_file,10240]',
            'mime_in[media_file,image/jpg,image/jpeg,image/png,video/mp4,video/quicktime]',
                'ext_in[media_file,jpg,jpeg,png,mp4,mov]',
            ],
            'media_jenis' => 'permit_empty|in_list[foto,video]',
        ])) {
            $errors = $this->validator->getErrors();
            if (isset($errors['gambar'])) {
                session()->setFlashdata('error_upload', $errors['gambar']);
                unset($errors['gambar']);
            }
            if (isset($errors['media_file'])) {
                session()->setFlashdata('error_upload', (session()->getFlashdata('error_upload') ?? '') . ' ' . $errors['media_file']);
                unset($errors['media_file']);
            }
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        // Perbarui data kegiatan utama
        $dataToUpdate = [
            'judul' => $this->request->getPost('judul'),
            'deskripsi'      => $this->request->getPost('deskripsi'),
            'tanggal'        => $this->request->getPost('tanggal'),
            'waktu'          => $this->request->getPost('waktu'),
            'lokasi'         => $this->request->getPost('lokasi'),
            'map_link'       => $this->request->getPost('map_link'),
            'manfaat'        => $this->request->getPost('manfaat'),
            'persyaratan'    => $this->request->getPost('persyaratan'),
            'jumlah_relawan'   => $this->request->getPost('jumlah_relawan'),
            'kebutuhan_logistik' => $this->request->getPost('kebutuhan_logistik'),
            'status'         => $this->request->getPost('status'),
        ];

        // Tangani unggahan file GAMBAR UTAMA baru jika ada
        $gambarKegiatan = $this->request->getFile('gambar');
        if ($gambarKegiatan && $gambarKegiatan->isValid() && ! $gambarKegiatan->hasMoved()) {
        $newNameGambar = $gambarKegiatan->getRandomName();
        $uploadPathGambar = FCPATH . 'uploads/dokumentasi';

        if (!is_dir($uploadPathGambar)) {
            mkdir($uploadPathGambar, 0777, true);
        }
        $gambarKegiatan->move($uploadPathGambar, $newNameGambar);
        $dataToUpdate['gambar'] = $newNameGambar; // Simpan nama file baru

        // Hapus gambar lama jika ada dan berbeda dari yang baru
        if (!empty($currentKegiatan['gambar']) && $currentKegiatan['gambar'] !== $newNameGambar) {
            $oldFilePath = $uploadPathGambar . '/' . $currentKegiatan['gambar'];
            if (file_exists($oldFilePath)) {
                unlink($oldFilePath);
            }
        }
        } else if ($gambarKegiatan && $gambarKegiatan->getError() != UPLOAD_ERR_NO_FILE) {
      return redirect()->back()->withInput()->with('error_upload', 'Gagal mengunggah gambar utama: ' . $gambarKegiatan->getErrorString());
    }

        $this->kegiatanModel->update($id, $dataToUpdate);

        // Tangani unggahan file media baru jika ada
        $fileMedia = $this->request->getFile('media_file');
        if ($fileMedia && $fileMedia->isValid() && ! $fileMedia->hasMoved()) {
          $newName = $fileMedia->getRandomName();
          $uploadPath = FCPATH . 'uploads/dokumentasi';

          if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
          }

          $fileMedia->move($uploadPath, $newName);

            // Simpan data media baru ke tabel dokumentasi
            $dataDokumentasi = [
                'kegiatan_id' => $id,
                'file' => $newName,
                'deskripsi'=> $this->request->getPost('media_deskripsi'),
            ];
            $this->dokumentasiModel->save($dataDokumentasi);
        } elseif ($fileMedia && $fileMedia->getError() != UPLOAD_ERR_NO_FILE) {
            return redirect()->back()->withInput()->with('error_upload', 'Gagal mengunggah file media tambahan: ' . $fileMedia->getErrorString());
        }

        return redirect()->to(base_url('admin/kegiatan'))->with('message', 'Kegiatan berhasil diperbarui!');
    }
    public function hapusKegiatan($id) {
        $kegiatanModel = new KegiatanModel();
        $data['title'] = 'Hapus Kegiatan';
        $data['kegiatan'] = $kegiatanModel->find($id);

        if (empty($data['kegiatan'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kegiatan dengan ID ' . $id . ' tidak ditemukan.');
        }

        return view('Admin/Kegiatan/Hapus', $data);
    }
    public function deleteKegiatan($id) {
    $kegiatanModel = new KegiatanModel();
    $dokumentasiModel = new DokumentasiModel();

    $kegiatan = $kegiatanModel->find($id); // Ambil data kegiatan yang akan dihapus

        // Hapus file fisik gambar utama jika ada
        if ($kegiatan && !empty($kegiatan['gambar'])) {
        $imagePath = FCPATH . 'uploads/dokumentasi/' . $kegiatan['gambar'];
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        // Opsional: Hapus file fisik dokumentasi terkait sebelum menghapus entri database
        $relatedDocs = $dokumentasiModel->where('kegiatan_id', $id)->findAll();
        foreach ($relatedDocs as $doc) {
            $filePath = FCPATH . 'uploads/dokumentasi/' . $doc['file'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }
        // Hapus dokumentasi terkait dari database
        $dokumentasiModel->where('kegiatan_id', $id)->delete();

        // Hapus kegiatan dari database
        $kegiatanModel->delete($id);

        return redirect()->to(base_url('admin/kegiatan'))->with('message', 'Kegiatan berhasil dihapus!');
    }

    // --- Dokumentasi ---
    public function dokumentasiIndex() {
        $data['title'] = 'Manajemen Dokumentasi';
        
        // Mengambil data dokumentasi dan melakukan join dengan tabel kegiatan
        $data['dokumentasi_list'] = $this->dokumentasiModel
                                         ->select('dokumentasi.*, kegiatan.judul as kegiatan_judul') // Pilih judul kegiatan
                                         ->join('kegiatan', 'kegiatan.id = dokumentasi.kegiatan_id', 'left') // LEFT JOIN
                                         ->orderBy('dokumentasi.created_at', 'DESC') // Urutkan berdasarkan created_at
                                         ->findAll();
        return view('Admin/Dokumentasi/index', $data);
    }

    public function uploadDokumentasiForm() {
        $data['title'] = 'Unggah Dokumentasi Baru';
        $data['kegiatan_list'] = $this->kegiatanModel->findAll(); // Ambil semua data kegiatan
        return view('Admin/Dokumentasi/Upload', $data);
    }

    public function uploadDokumentasiProcess() {
        $validation = \Config\Services::validation();

        // Aturan validasi
        $rules = [
            'kegiatan_id' => 'permit_empty|integer',
            'deskripsi'   => 'permit_empty|max_length[500]', // Ubah max_length jika perlu
            'jenis'       => 'required|in_list[foto,video]',
            'file_dokumen' => [
                'uploaded[file_dokumen]',
                'mime_in[file_dokumen,image/jpg,image/jpeg,image/png,video/mp4,video/quicktime,video/webm,video/ogg]', // Tambahkan jenis video umum
                // Batas ukuran: 5MB untuk foto (5000KB), 40MB untuk video (40000KB)
                'max_size[file_dokumen,40000]', // Maksimum 40MB (dalam KB)
            ],
        ];

        // Set pesan error kustom untuk ukuran file
        $validation->setRules($rules, [
            'file_dokumen' => [
                'max_size' => 'Ukuran file {field} terlalu besar. Maksimal 40MB.',
                'mime_in' => 'Format file {field} tidak didukung. Hanya JPG, JPEG, PNG, MP4, Quicktime, WebM, Ogg.',
            ],
        ]);

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $file = $this->request->getFile('file_dokumen');
        $newName = $file->getRandomName();
        $uploadPath = FCPATH . 'uploads/dokumentasi';

        // Buat folder jika belum ada
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        if ($file->isValid() && ! $file->hasMoved()) {
            $file->move($uploadPath, $newName);

            $dataToSave = [
                'kegiatan_id' => $this->request->getPost('kegiatan_id'),
                'file'        => $newName,
                'jenis'       => $this->request->getPost('jenis'),
                'deskripsi'   => $this->request->getPost('deskripsi'),
            ];

            if ($this->dokumentasiModel->save($dataToSave)) {
                return redirect()->to(base_url('admin/dokumentasi'))->with('message', 'Dokumentasi berhasil diunggah!');
            } else {
                // Jika gagal save ke DB, hapus file yang sudah diunggah
                if (file_exists($uploadPath . '/' . $newName)) {
                    unlink($uploadPath . '/' . $newName);
                }
                log_message('error', 'Gagal menyimpan dokumentasi ke database: ' . json_encode($this->dokumentasiModel->errors()));
                return redirect()->back()->with('error', 'Gagal menyimpan dokumentasi ke database. Silakan coba lagi.');
            }
        } else {
            return redirect()->back()->with('error', 'Gagal mengunggah file: ' . $file->getErrorString());
        }
    }

    // --- Metode baru: Edit Dokumentasi Form ---
    public function editDokumentasi($id) {
        $data['title'] = 'Edit Dokumentasi';
        $data['dokumentasi'] = $this->dokumentasiModel->find($id);
        $data['kegiatan_list'] = $this->kegiatanModel->findAll(); // Untuk dropdown kegiatan

        if (empty($data['dokumentasi'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Dokumentasi dengan ID ' . $id . ' tidak ditemukan.');
        }
        return view('Admin/Dokumentasi/Edit', $data); // Anda perlu membuat file Edit.php untuk dokumentasi
    }

    // --- Metode baru: Update Dokumentasi Process ---
    public function updateDokumentasi($id) {
        // Pastikan request adalah POST dan _method adalah PUT
        if (strtolower($this->request->getMethod()) !== 'post' || $this->request->getPost('_method') !== 'PUT') {
            return redirect()->back();
        }

        $currentDokumentasi = $this->dokumentasiModel->find($id);
        if (empty($currentDokumentasi)) {
            return redirect()->back()->with('error', 'Dokumentasi tidak ditemukan.');
        }

        $rules = [
            'kegiatan_id' => 'permit_empty|integer',
            'deskripsi'   => 'permit_empty|max_length[500]',
            'jenis'       => 'required|in_list[foto,video]',
            'file_dokumen' => [
                'if_exist',
                'uploaded[file_dokumen]',
                // PERBAIKAN MIME TYPE UNTUK MKV DAN TAMBAH EXT_IN
                'mime_in[file_dokumen,image/jpg,image/jpeg,image/png,video/mp4,video/quicktime,video/webm,video/ogg,video/x-matroska,video/matroska]',
                'max_size[file_dokumen,40000]', // Maksimum 40MB
                'ext_in[file_dokumen,jpg,jpeg,png,mp4,mov,webm,ogg,mkv]', // TAMBAH EKSTENSI MKV
            ],
        ];

        $validation = \Config\Services::validation();
        $validation->setRules($rules, [
            'file_dokumen' => [
                'max_size' => 'Ukuran file {field} terlalu besar. Maksimal 40MB.',
                'mime_in' => 'Format file {field} tidak didukung. Hanya JPG, JPEG, PNG, MP4, Quicktime, WebM, Ogg.',
            ],
        ]);

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $dataToUpdate = [
            'kegiatan_id' => $this->request->getPost('kegiatan_id'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'jenis'       => $this->request->getPost('jenis'),
        ];

        // Handle file upload jika ada file baru
        $file = $this->request->getFile('file_dokumen');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $uploadPath = FCPATH . 'uploads/dokumentasi';

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }
            $file->move($uploadPath, $newName);
            $dataToUpdate['file'] = $newName;

            // Hapus file lama jika ada dan berbeda dari yang baru
            if (!empty($currentDokumentasi['file']) && file_exists($uploadPath . '/' . $currentDokumentasi['file'])) {
                unlink($uploadPath . '/' . $currentDokumentasi['file']);
            }
        } elseif ($file && $file->getError() != UPLOAD_ERR_NO_FILE) {
            // Tangani error upload jika ada file tapi gagal
            return redirect()->back()->withInput()->with('error', 'Gagal mengunggah file: ' . $file->getErrorString());
        }

        if ($this->dokumentasiModel->update($id, $dataToUpdate)) {
            return redirect()->to(base_url('admin/dokumentasi'))->with('message', 'Dokumentasi berhasil diperbarui!');
        } else {
            log_message('error', 'Gagal memperbarui dokumentasi ID: ' . $id . '. Error: ' . json_encode($this->dokumentasiModel->errors()));
            return redirect()->back()->with('error', 'Gagal memperbarui dokumentasi. Silakan coba lagi.');
        }
    }

    // --- Metode baru: Delete Dokumentasi ---
    public function deleteDokumentasi($id) {

        $dokumentasi = $this->dokumentasiModel->find($id);

        if ($dokumentasi) {
            // Hapus file fisik jika ada
            if (!empty($dokumentasi['file'])) {
                $filePath = FCPATH . 'uploads/dokumentasi/' . $dokumentasi['file'];
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }
            // Hapus entri dari database
            if ($this->dokumentasiModel->delete($id)) {
                return redirect()->to(base_url('admin/dokumentasi'))->with('message', 'Dokumentasi berhasil dihapus!');
            } else {
                log_message('error', 'Gagal menghapus dokumentasi ID: ' . $id . '. Error: ' . json_encode($this->dokumentasiModel->errors()));
                return redirect()->back()->with('error', 'Gagal menghapus dokumentasi dari database.');
            }
        } else {
            return redirect()->back()->with('error', 'Dokumentasi tidak ditemukan.');
        }
    }

    // --- Donasi ---
    public function donasiIndex() {
        $data['title'] = 'Daftar Donasi';

        // Mengambil data donasi dan melakukan join dengan tabel users dan kegiatan
        $data['donasi_list'] = $this->donasiModel
                                     ->select('donasi.*, users.nama as nama_donatur, kegiatan.judul as kegiatan_judul')
                                     ->join('users', 'users.id = donasi.user_id', 'left')
                                     ->join('kegiatan', 'kegiatan.id = donasi.kegiatan_id', 'left')
                                     ->orderBy('donasi.created_at', 'DESC')
                                     ->findAll();

        return view('Admin/Donasi/Index', $data);
    }
    public function updateStatus($id)
    {
        $status = $this->request->getVar('status');

        if (!$status) {
            return redirect()->back()->with('error', 'Status donasi tidak valid.');
        }

        $this->donasiModel->update($id, [
            'status' => $status
        ]);

        return redirect()->to(base_url('admin/donasi'))
            ->with('message', 'Status donasi berhasil diperbarui.');
    }

    // --- Pengguna ---
    public function penggunaIndex() {
        $userModel = new UserModel();
        $data['title'] = 'Manajemen Pengguna';
        $data['users_list'] = $userModel->findAll();
        return view('Admin/pengguna/index', $data);
    }
    public function createPengguna() {
        $data['title'] = 'Tambah Pengguna Baru';
        return view('Admin/pengguna/create_form', $data);
    }

    // --- Login & Logout Admin ---
    public function loginForm() {
        return view('Admin/login');
    }
    public function login() {
        $session = session();
        $adminModel = new AdminModel();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        if (! $this->validate([
            'username' => 'required|min_length[3]',
            'password' => 'required|min_length[6]',
        ])) {
            $session->setFlashdata('error', 'Masukkan username dan password yang valid.');
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $admin = $adminModel->where('username', $username)->first();

        if ($admin) {
            // PERINGATAN KEAMANAN: Membandingkan password tanpa hashing.
            // Ini sangat tidak aman untuk lingkungan produksi.
            // Selalu gunakan password_hash() saat menyimpan dan password_verify() saat memverifikasi.
            if ($password === $admin['password']) {
                $session->set([
                    'isLoggedInAdmin' => true,
                    'adminId'         => $admin['id'],
                    'adminNama'       => $admin['nama'],
                    'adminUsername'   => $admin['username'],
                    'adminEmail'      => $admin['email'],
                    'adminProfileImage' => $admin['profile_image'] ?? null, // Simpan gambar profil di sesi
                ]);
                return redirect()->to(base_url('admin/dashboard'))->with('message', 'Login berhasil!');
            } else {
                $session->setFlashdata('error', 'Username atau password salah.');
                return redirect()->back()->withInput();
            }
        } else {
            $session->setFlashdata('error', 'Username atau password salah.');
            return redirect()->back()->withInput();
        }
    }
    public function logout() {
        $session = session();
        $session->destroy();

        return redirect()->to(base_url('admin/login'))->with('message', 'Anda telah berhasil logout.');
    }

    // --- Profil Admin ---
    /**
     * Menampilkan halaman profil admin.
     */
    public function profileIndex()
    {
        $session = session();
        $adminModel = new AdminModel();
        $data['title'] = 'Profil Admin';

        // Mengambil ID admin dari sesi
        $adminId = $session->get('adminId');

        // Mengambil data admin terbaru dari database
        $adminData = $adminModel->find($adminId);

        if ($adminData) {
            $data['admin'] = $adminData;
        } else {
            // Handle jika data admin tidak ditemukan (misalnya, sesi tidak valid)
            $session->setFlashdata('error', 'Data profil admin tidak ditemukan.');
            return redirect()->to(base_url('admin/login'));
        }

        return view('Admin/Profile/index', $data);
    }

    /**
     * Menampilkan form untuk mengedit profil admin.
     */
    public function editProfile()
    {
        $session = session();
        $adminModel = new AdminModel();
        $data['title'] = 'Edit Profil Admin';

        $adminId = $session->get('adminId');
        $adminData = $adminModel->find($adminId);

        if ($adminData) {
            $data['admin'] = $adminData;
        } else {
            $session->setFlashdata('error', 'Data profil admin tidak ditemukan.');
            return redirect()->to(base_url('admin/profile'));
        }

        return view('Admin/Profile/edit', $data);
    }

    /**
     * Memproses pembaruan profil admin.
     */
    public function updateProfile()
    {
        $session = session();
        $adminModel = new AdminModel();
        $adminId = $session->get('adminId');

        // Get current admin data to compare
        $currentAdmin = $adminModel->find($adminId);

        // Define initial rules
        $rules = [
            'nama' => 'required|min_length[3]|max_length[100]',
        ];

        // Get submitted values
        $submittedUsername = $this->request->getPost('username');
        $submittedEmail = $this->request->getPost('email');

        // Conditionally add unique rules for username
        if ($submittedUsername !== $currentAdmin['username']) {
            $rules['username'] = 'required|min_length[3]|max_length[50]|is_unique[admins.username]';
        } else {
            $rules['username'] = 'required|min_length[3]|max_length[50]'; // Still required, but not unique against itself
        }

        // Conditionally add unique rules for email
        if ($submittedEmail !== $currentAdmin['email']) {
            $rules['email'] = 'required|valid_email|is_unique[admins.email]';
        } else {
            $rules['email'] = 'required|valid_email'; // Still required, but not unique against itself
        }

        // Handle profile image upload conditionally
        $fileGambar = $this->request->getFile('profile_image');
        if ($fileGambar && $fileGambar->isValid() && $fileGambar->getError() == UPLOAD_ERR_OK) {
            // Add image validation rules only if a file is actually uploaded
            $rules['profile_image'] = [
                'uploaded[profile_image]',
                'max_size[profile_image,1024]', // Max 1MB
                'mime_in[profile_image,image/jpg,image/jpeg,image/png]',
            ];
        }

        // Run validation
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $dataToUpdate = [
            'nama'     => $this->request->getPost('nama'),
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
        ];

        // Process image upload if it was provided and validated
        if (isset($rules['profile_image'])) { // Check if image rules were applied (meaning a file was uploaded)
            $newName = $fileGambar->getRandomName();
            $uploadPath = FCPATH . 'uploads/profile_images'; // Path untuk menyimpan gambar profil

            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0777, true);
            }

            $fileGambar->move($uploadPath, $newName);
            $dataToUpdate['profile_image'] = $newName; // Simpan nama file ke database

            // Hapus gambar lama jika ada dan berbeda dari yang baru
            $oldAdminData = $adminModel->find($adminId);
            if ($oldAdminData && !empty($oldAdminData['profile_image']) && $oldAdminData['profile_image'] !== $newName) {
                $oldFilePath = $uploadPath . '/' . $oldAdminData['profile_image'];
                if (file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }
            }
        }

        $adminModel->update($adminId, $dataToUpdate);

        // Perbarui sesi dengan data terbaru
        $session->set([
            'adminNama'         => $dataToUpdate['nama'],
            'adminUsername'     => $dataToUpdate['username'],
            'adminEmail'        => $dataToUpdate['email'],
            // Jika Anda menyimpan 'profile_image' di sesi, perbarui juga
            'adminProfileImage' => $dataToUpdate['profile_image'] ?? $session->get('adminProfileImage'),
        ]);

        return redirect()->to(base_url('admin/profile'))->with('message', 'Profil berhasil diperbarui!');
    }

    /**
     * Menampilkan form untuk mengubah password admin.
     */
    public function changePasswordForm()
    {
        $data['title'] = 'Ubah Password Admin';
        return view('Admin/Profile/change_password', $data);
    }

    /**
     * Memproses perubahan password admin.
     */
    public function changePasswordProcess()
    {
        $session = session();
        $adminModel = new AdminModel();
        $adminId = $session->get('adminId');

        // Aturan validasi untuk ubah password
        if (! $this->validate([
            'current_password' => 'required',
            'new_password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[new_password]',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $currentPassword = $this->request->getPost('current_password');
        $newPassword = $this->request->getPost('new_password');

        $adminData = $adminModel->find($adminId);

        if ($adminData) {
            // PERINGATAN KEAMANAN: Membandingkan password tanpa hashing.
            // Dalam aplikasi nyata, gunakan password_verify($currentPassword, $adminData['password'])
            if ($currentPassword === $adminData['password']) {
                // PERINGATAN KEAMANAN: Menyimpan password tanpa hashing.
                // Dalam aplikasi nyata, gunakan password_hash($newPassword, PASSWORD_DEFAULT)
                $adminModel->update($adminId, ['password' => $newPassword]);
                return redirect()->to(base_url('admin/profile'))->with('message', 'Password berhasil diubah!');
            } else {
                $session->setFlashdata('error', 'Password lama salah.');
                return redirect()->back()->withInput();
            }
        } else {
            $session->setFlashdata('error', 'Data admin tidak ditemukan.');
            return redirect()->back();
        }
    }
}