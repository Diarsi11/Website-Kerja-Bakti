# AksiSukaMaju – Website Kerja Bakti & Donasi Masyarakat

AksiSukaMaju adalah aplikasi web berbasis **CodeIgniter 4** yang bertujuan memfasilitasi kegiatan **kerja bakti**, **donasi uang/barang**, serta kolaborasi sosial antara masyarakat dan relawan secara digital.

Project ini dibuat sebagai **portofolio individu** dan masih terbuka untuk pengembangan lebih lanjut.

---

## 🚀 Fitur Utama

### 👤 User / Pengunjung
- Registrasi & Login user
- Melihat daftar kegiatan kerja bakti:
  - Kegiatan yang akan datang
  - Kegiatan yang sudah terlaksana
- Melihat detail kegiatan kerja bakti
- Donasi:
  - Donasi uang
  - Donasi barang
- Upload bukti donasi
- Melihat status donasi:
  - Menunggu
  - Diterima
  - Ditolak
- Halaman kontak (masih dummy / placeholder)

---

### 🛠️ Admin Dashboard
- Login admin (terpisah dari user)
- CRUD kegiatan kerja bakti
- Upload dokumentasi kegiatan
- Approve / Reject donasi
- Melihat daftar user terdaftar
- Laporan donasi
- Statistik:
  - Total donasi
  - Jumlah kegiatan
  - Jumlah user
- Hard delete data (langsung terhapus dari database)

---

## 🧱 Teknologi yang Digunakan

- **Framework**: CodeIgniter 4
- **Bahasa**: PHP
- **Database**: MySQL
- **Frontend**: HTML, CSS, JavaScript
- **Authentication**: Session-based authentication
- **File Upload**: Disimpan di `public/uploads`
- **Responsive Design**: Mobile, Tablet, Desktop

---

## 🔐 Keamanan Dasar
- Session authentication
- Validasi input menggunakan CI4 Validation
- CSRF Protection bawaan CodeIgniter 4
- Escaping output pada view
- Validasi file upload (tipe & ukuran)

---

## ⚙️ Cara Instalasi (Local Development)

1. Clone repository
```bash
git clone https://github.com/Diarsi11/CI4-Website-Kerja-Bakti.git
```

2. Masuk ke folder project
```bash
cd CI4-Website-Kerja-Bakti
```

3. Copy file environment
```bash
cp .env.example .env
```

4. Sesuaikan konfigurasi `.env`
```env
app.baseURL = 'http://localhost/aksiSukaMaju/public/'

database.default.hostname = localhost
database.default.database = aksi_suka_maju
database.default.username = root
database.default.password =
```

5. Jalankan project menggunakan **XAMPP / Laragon**


## 🗄️ Struktur Database

Struktur database tersedia pada folder `database/schema.sql`.

Tabel utama:
- users (admin & user)
- kegiatan
- donasi
- dokumentasi_kegiatan
- relawan_kegiatan

Database menggunakan **MySQL** dan relasi foreign key.


## 📌 Status Proyek

🚧 Masih bisa dikembangkan
- Beberapa ide pengembangan:
- Notifikasi status donasi
- Export laporan donasi (PDF/Excel)
- Integrasi payment gateway
- Role relawan terpisah
- Halaman admin lebih 

## 👨‍💻 Tentang Developer

Project ini dikembangkan secara individu sebagai bagian dari portofolio Web Developer / Fullstack Developer.

## 📄 Lisensi
Proyek ini dilisensikan di bawah MIT License - lihat file LICENSE untuk detail selengkapnya. Dibuat sebagai dokumentasi pembelajaran dan portofolio pengembangan web.
