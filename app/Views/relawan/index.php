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
        /* Custom CSS untuk halaman Relawan, bisa dipindahkan ke home.css */
        body {
            background-color: var(--light-color);
        }
        .main-content {
            padding: 8rem 0 4rem;
        }
        .volunteer-container {
            max-width: 700px;
            margin: 0 auto;
            padding: 2.5rem;
            background-color: var(--white-color);
            border-radius: 15px;
            box-shadow: var(--shadow-light);
            animation: fadeIn 1s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .volunteer-header {
            text-align: center;
            margin-bottom: 3rem;
            color: var(--primary-color);
        }
        .volunteer-header h1 {
            font-size: 3rem;
            font-weight: 700;
        }
        .volunteer-header p {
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
        <div class="volunteer-container" data-aos="fade-up" data-aos-duration="1000">
            <header class="volunteer-header">
                <h1>Daftar Sebagai Relawan</h1>
                <p>Pilih kegiatan yang ingin Anda ikuti dan jadilah bagian dari perubahan!</p>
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

            <form action="<?= base_url('relawan/submit') ?>" method="post">
                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="kegiatan_id">Pilih Kegiatan:</label>
                    <select name="kegiatan_id" id="kegiatan_id" class="form-control <?= $validation->hasError('kegiatan_id') ? 'is-invalid' : '' ?>" <?= $selectedActivity ? 'disabled' : '' ?>>
                        <option value="">-- Pilih Kegiatan --</option>
                        <?php foreach ($activities as $activity): // Loop langsung pada $activity dari database ?>
                            <option value="<?= esc($activity['id']) ?>" 
                                <?= old('kegiatan_id') == $activity['id'] ? 'selected' : '' ?>
                                <?= ($selectedActivity && $selectedActivity['id'] == $activity['id']) ? 'selected' : '' ?>>
                                <?= esc($activity['judul']) ?> </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if ($validation->hasError('kegiatan_id')): ?>
                        <span class="text-danger"><?= $validation->getError('kegiatan_id') ?></span>
                    <?php endif; ?>
                    <?php if ($selectedActivity): ?>
                        <input type="hidden" name="kegiatan_id" value="<?= esc($selectedActivity['id']) ?>">
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="pesan_relawan">Pesan untuk Tim Kami (Opsional):</label>
                    <textarea name="pesan_relawan" id="pesan_relawan" class="form-control" placeholder="Contoh: Saya siap membantu di bagian logistik."><?= old('pesan_relawan') ?></textarea>
                    <?php if ($validation->hasError('pesan_relawan')): ?>
                        <span class="text-danger"><?= $validation->getError('pesan_relawan') ?></span>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn-submit">Daftar Relawan</button>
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
        });
    </script>
</body>
</html>