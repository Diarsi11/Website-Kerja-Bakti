<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/home.css') ?>">
    <style>
        /* Custom CSS untuk halaman Donasi, bisa dipindahkan ke home.css */
        body {
            background-color: var(--light-color);
        }
        .main-content {
            padding: 8rem 0 4rem;
        }
        .donation-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 2rem;
            background-color: var(--white-color);
            border-radius: 15px;
            box-shadow: var(--shadow-light);
            animation: fadeIn 1s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .donation-header {
            text-align: center;
            margin-bottom: 3rem;
            color: var(--primary-color);
        }
        .donation-header h1 {
            font-size: 3rem;
            font-weight: 700;
        }
        .donation-header p {
            font-size: 1.1rem;
            color: var(--text-color);
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.7rem;
            font-weight: 600;
            color: var(--heading-color);
            font-size: 1.05rem;
        }
        .form-control {
            width: 100%;
            padding: 1rem 1.2rem;
            border: 1px solid var(--border-color);
            border-radius: 10px;
            font-size: 1rem;
            font-family: 'Open Sans', sans-serif;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.25);
            outline: none;
        }
        textarea.form-control {
            resize: vertical;
            min-height: 120px;
        }
        .radio-group {
            display: flex;
            gap: 2rem;
        }
        .radio-group input[type="radio"] {
            margin-right: 8px;
        }
        .radio-group label {
            font-weight: 400;
            cursor: pointer;
            display: flex;
            align-items: center;
            margin-bottom: 0;
        }
        .btn-submit {
            display: block;
            width: 100%;
            padding: 1.2rem;
            background-color: var(--secondary-color);
            color: var(--white-color);
            border: none;
            border-radius: 10px;
            font-size: 1.2rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }
        .btn-submit:hover {
            background-color: #218838;
            transform: translateY(-3px);
        }
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            font-size: 1rem;
            font-weight: 600;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .text-danger {
            color: #dc3545;
            font-size: 0.9rem;
            margin-top: 5px;
            display: block;
        }
    </style>
</head>
<body>

    <?= $this->include('templates/navbar') ?>

    <main class="main-content">
        <div class="donation-container" data-aos="fade-up" data-aos-duration="1000">
            <header class="donation-header">
                <h1>Formulir Donasi</h1>
                <p>Silakan isi detail donasi Anda untuk mendukung kegiatan kami.</p>
            </header>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <ul>
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>


            <form action="<?= base_url('donasi/submit') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="kegiatan_id">Pilih Kegiatan:</label>
                    <select name="kegiatan_id" id="kegiatan_id" class="form-control <?= $validation->hasError('kegiatan_id') ? 'is-invalid' : '' ?>">
                        <option value="">-- Pilih Kegiatan --</option>
                        <?php foreach ($activities as $activity): // Loop langsung pada $activity dari database ?>
                            <option value="<?= esc($activity['id']) ?>" <?= old('kegiatan_id') == $activity['id'] ? 'selected' : '' ?>>
                                <?= esc($activity['judul']) ?> </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($validation->hasError('kegiatan_id')): ?>
                        <span class="text-danger"><?= $validation->getError('kegiatan_id') ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="form-group">
                    <label>Jenis Donasi:</label>
                    <div class="radio-group">
                        <label for="jenis_uang">
                            <input type="radio" name="jenis_donasi" id="jenis_uang" value="Uang" <?= old('jenis_donasi') == 'Uang' ? 'checked' : '' ?> required> Uang
                        </label>
                        <label for="jenis_barang">
                            <input type="radio" name="jenis_donasi" id="jenis_barang" value="Barang" <?= old('jenis_donasi') == 'Barang' ? 'checked' : '' ?> required> Barang
                        </label>
                    </div>
                    <?php if ($validation->hasError('jenis_donasi')): ?>
                        <span class="text-danger"><?= $validation->getError('jenis_donasi') ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group" id="jumlah-group">
                    <label for="jumlah">Jumlah Donasi:</label>
                    <input type="text" name="jumlah" id="jumlah" class="form-control <?= $validation->hasError('jumlah') ? 'is-invalid' : '' ?>" placeholder="Contoh: 50000 atau 10 kardus" value="<?= old('jumlah') ?>">
                    <small class="text-muted">Isi nominal (tanpa titik/koma) jika donasi uang, atau jumlah barang jika donasi barang.</small>
                    <?php if ($validation->hasError('jumlah')): ?>
                        <span class="text-danger"><?= $validation->getError('jumlah') ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group" id="bank-details-group" style="display: none;">
                    <label>Informasi Rekening Bank:</label>
                    <div class="card p-4 border rounded-lg bg-light">
                        <p><strong>Bank:</strong> BCA</p>
                        <p><strong>Nomor Rekening:</strong> 123-4567-890</p>
                        <p><strong>Atas Nama:</strong> AksiSukaMaju Yayasan</p>
                        <hr class="my-3">
                        <p class="text-muted">
                            <i class="fas fa-exclamation-circle text-info"></i> Harap transfer sesuai nominal donasi dan unggah bukti transfer.
                        </p>
                    </div>
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi / Detail Donasi:</label>
                    <textarea name="deskripsi" id="deskripsi" class="form-control <?= $validation->hasError('deskripsi') ? 'is-invalid' : '' ?>" placeholder="Contoh: Donasi 50.000 untuk cat atau Donasi 10 karung beras."><?= old('deskripsi') ?></textarea>
                    <?php if ($validation->hasError('deskripsi')): ?>
                        <span class="text-danger"><?= $validation->getError('deskripsi') ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="bukti_transfer">Bukti Transfer (untuk donasi uang) / Foto Barang (untuk donasi barang):</label>
                    <input type="file" name="bukti_transfer" id="bukti_transfer" class="form-control <?= $validation->hasError('bukti_transfer') ? 'is-invalid' : '' ?>">
                    <small class="text-muted">Ukuran maksimal 1MB. Format: JPG, JPEG, PNG, atau PDF.</small>
                    <?php if ($validation->hasError('bukti_transfer')): ?>
                        <span class="text-danger"><?= $validation->getError('bukti_transfer') ?></span>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn-submit">Kirim Donasi</button>
            </form>
        </div>
    </main>

    <?= $this->include('templates/footer') ?>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
        // Script untuk hamburger menu
        document.addEventListener('DOMContentLoaded', function() {
            const hamburger = document.querySelector('.hamburger');
            const navLinks = document.querySelector('.nav-links');

            if (hamburger) {
                hamburger.addEventListener('click', function() {
                    navLinks.classList.toggle('active');
                });
            }

            // JavaScript untuk menampilkan/menyembunyikan field jumlah & detail bank
            const jenisDonasiRadios = document.querySelectorAll('input[name="jenis_donasi"]');
            const jumlahGroup = document.getElementById('jumlah-group');
            const jumlahInput = document.getElementById('jumlah');
            const jumlahSmall = jumlahGroup.querySelector('small');
            const buktiTransferLabel = document.querySelector('label[for="bukti_transfer"]');
            const bankDetailsGroup = document.getElementById('bank-details-group');

            function toggleDonationFields() {
                const selectedValue = document.querySelector('input[name="jenis_donasi"]:checked');
                
                if (selectedValue) {
                    const value = selectedValue.value;
                    if (value === 'Uang') {
                        // Tampilkan field jumlah dan detail bank
                        jumlahInput.placeholder = 'Contoh: 50000';
                        jumlahSmall.textContent = 'Isi nominal tanpa titik/koma.';
                        buktiTransferLabel.innerHTML = 'Bukti Transfer <small>(Unggah struk/screenshot transfer)</small>';
                        jumlahGroup.style.display = 'block';
                        bankDetailsGroup.style.display = 'block';
                    } else if (value === 'Barang') {
                        // Sembunyikan detail bank
                        jumlahInput.placeholder = 'Contoh: 10 (buah/kardus)';
                        jumlahSmall.textContent = 'Isi jumlah barang (misal: 10). Jika tidak diisi, akan otomatis terhitung 1.';
                        buktiTransferLabel.innerHTML = 'Foto Barang <small>(Unggah foto barang yang didonasikan)</small>';
                        jumlahGroup.style.display = 'block';
                        bankDetailsGroup.style.display = 'none';
                    }
                } else {
                    // Sembunyikan semua jika tidak ada yang dipilih atau atur ke default 'Uang'
                    // Ini penting agar saat form dibuka pertama kali, field tersembunyi dengan benar jika tidak ada default check
                    jumlahGroup.style.display = 'block'; // Default to visible, bisa disembunyikan jika tidak ada radio yang dipilih
                    bankDetailsGroup.style.display = 'none';
                }
            }

            // Panggil saat halaman dimuat
            toggleDonationFields();

            // Panggil saat radio button berubah
            jenisDonasiRadios.forEach(radio => {
                radio.addEventListener('change', toggleDonationFields);
            });
        });
    </script>
</body>
</html>