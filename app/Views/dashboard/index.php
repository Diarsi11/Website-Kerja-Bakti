<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('css/home.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/dashboard.css') ?>">
</head>
<body>

    <?= $this->include('templates/navbar') ?>

    <main class="dashboard-main-content">
        <div class="dashboard-container">
            <header class="dashboard-header">
                <h1 class="dashboard-title">Selamat Datang, <?= esc($userData['nama']) ?>!</h1>
                <p class="dashboard-subtitle">Kelola aktivitas Anda di AksiSukaMaju di sini.</p>
            </header>

            <div class="dashboard-grid">
                <div class="dashboard-card" data-aos="fade-up">
                    <div class="dashboard-card-header">
                        <i class="fas fa-user-circle dashboard-card-icon"></i>
                        <h3 class="dashboard-card-title">Profil Anda</h3>
                    </div>
                    <div class="profile-info">
                        <div class="profile-info-item">
                            <span class="profile-label">Nama:</span>
                            <span class="profile-value"><?= esc($userData['nama']) ?></span>
                        </div>
                        <div class="profile-info-item">
                            <span class="profile-label">Email:</span>
                            <span class="profile-value"><?= esc($userData['email']) ?></span>
                        </div>
                        <a href="<?= base_url('donasi') ?>" class="dashboard-cta">
                            Ayo Berdonasi! <i class="fas fa-hand-holding-heart"></i>
                        </a>
                    </div>
                </div>

                <!-- RIWAYAT RELAWAN -->
                <div class="dashboard-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="dashboard-card-header">
                        <i class="fas fa-hands-helping dashboard-card-icon"></i>
                        <h3 class="dashboard-card-title">Riwayat Relawan</h3>
                    </div>
                    
                    <?php if (empty($riwayatRelawan)): ?>
                        <div class="empty-state">
                            <i class="fas fa-inbox empty-state-icon"></i>
                            <p class="empty-state-text">Anda belum mendaftar sebagai relawan di kegiatan apa pun.</p>
                        </div>
                    <?php else: ?>
                        <!-- Desktop Table View -->
                        <div class="table-default-view">
                            <div class="dashboard-table-container">
                                <table class="dashboard-table">
                                    <thead>
                                        <tr>
                                            <th>Kegiatan</th>
                                            <th>Tanggal</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($riwayatRelawan as $item): ?>
                                        <tr>
                                            <td><?= esc($item['kegiatan']) ?></td>
                                            <td><?= esc($item['tanggal']) ?></td>
                                            <td>
                                                <span class="status-badge status-<?= strtolower(esc($item['status'])) ?>">
                                                    <?= esc($item['status']) ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        <!-- Mobile Card View -->
                        <div class="table-card-view">
                            <?php foreach ($riwayatRelawan as $item): ?>
                            <div class="table-card">
                                <div class="table-card-item">
                                    <span class="table-card-label">Kegiatan</span>
                                    <span class="table-card-value"><?= esc($item['kegiatan']) ?></span>
                                </div>
                                <div class="table-card-item">
                                    <span class="table-card-label">Tanggal</span>
                                    <span class="table-card-value"><?= esc($item['tanggal']) ?></span>
                                </div>
                                <div class="table-card-item">
                                    <span class="table-card-label">Status</span>
                                    <span class="table-card-value">
                                        <span class="status-badge status-<?= strtolower(esc($item['status'])) ?>">
                                            <?= esc($item['status']) ?>
                                        </span>
                                    </span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- RIWAYAT DONASI -->
                <div class="dashboard-card dashboard-card-full" data-aos="fade-up" data-aos-delay="200">
                    <div class="dashboard-card-header">
                        <i class="fas fa-donate dashboard-card-icon"></i>
                        <h3 class="dashboard-card-title">Riwayat Donasi</h3>
                    </div>
                    
                    <?php if (empty($riwayatDonasi)): ?>
                        <div class="empty-state">
                            <i class="fas fa-inbox empty-state-icon"></i>
                            <p class="empty-state-text">Anda belum melakukan donasi apa pun.</p>
                        </div>
                    <?php else: ?>
                        <!-- Desktop Table View -->
                        <div class="table-default-view">
                            <div class="dashboard-table-container">
                                <table class="dashboard-table">
                                    <thead>
                                        <tr>
                                            <th>Kegiatan</th>
                                            <th>Donasi</th>
                                            <th>Tanggal</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($riwayatDonasi as $item): ?>
                                        <tr>
                                            <td><?= esc($item['kegiatan']) ?></td>
                                            <td><?= esc($item['donasi']) ?></td>
                                            <td><?= esc($item['tanggal']) ?></td>
                                            <td>
                                                <span class="status-badge status-<?= strtolower(esc($item['status'])) ?>">
                                                    <?= esc($item['status']) ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        <!-- Mobile Card View -->
                        <div class="table-card-view">
                            <?php foreach ($riwayatDonasi as $item): ?>
                            <div class="table-card">
                                <div class="table-card-item">
                                    <span class="table-card-label">Kegiatan</span>
                                    <span class="table-card-value"><?= esc($item['kegiatan']) ?></span>
                                </div>
                                <div class="table-card-item">
                                    <span class="table-card-label">Donasi</span>
                                    <span class="table-card-value"><?= esc($item['donasi']) ?></span>
                                </div>
                                <div class="table-card-item">
                                    <span class="table-card-label">Tanggal</span>
                                    <span class="table-card-value"><?= esc($item['tanggal']) ?></span>
                                </div>
                                <div class="table-card-item">
                                    <span class="table-card-label">Status</span>
                                    <span class="table-card-value">
                                        <span class="status-badge status-<?= strtolower(esc($item['status'])) ?>">
                                            <?= esc($item['status']) ?>
                                        </span>
                                    </span>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <?= $this->include('templates/footer') ?>

        <script>
    document.addEventListener('DOMContentLoaded', function() {
        const hamburger = document.querySelector('.hamburger');
        const navLinks = document.querySelector('.nav-links');

        if (hamburger) {
            hamburger.addEventListener('click', function(e) {
                e.stopPropagation();
                navLinks.classList.toggle('active');
                this.classList.toggle('active');
            });

            // Close menu when clicking outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.navbar')) {
                    navLinks.classList.remove('active');
                    hamburger.classList.remove('active');
                }
            });

            // Close menu when clicking a link
            navLinks.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth <= 768) {
                        navLinks.classList.remove('active');
                        hamburger.classList.remove('active');
                    }
                });
            });
        }
    });
    </script>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });
    </script>
</body>
</html>