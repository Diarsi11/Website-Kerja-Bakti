<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Kegiatan - AksiSukaMaju</title>
    <meta name="description" content="Daftar lengkap kegiatan gotong royong, kerja bakti, dan sosial AksiSukaMaju yang sudah terlaksana dan akan datang.">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <link rel="stylesheet" href="<?= base_url('css/home.css') ?>">
    
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body>

    <?= $this->include('templates/navbar') ?>

<section class="hero hero-kegiatan" style="background-image: url('<?= base_url('assets/images/hero_kegiatan.jpg') ?>'); background-size: cover; background-position: center;">
    <div class="hero-overlay">
        <div class="container" data-aos="fade-up" data-aos-duration="1000">
            <h1>Jelajahi Semua Aksi Nyata Kami</h1>
            <p>Lihat kegiatan yang sudah kami laksanakan dan bergabunglah dengan yang akan datang!</p>
            <div class="cta-buttons-group">
                <a href="#kegiatan-mendatang" class="cta-button">Kegiatan Mendatang <i class="fas fa-calendar-alt"></i></a>
                <a href="#kegiatan-terlaksana" class="cta-button-outline">Kegiatan Terlaksana <i class="fas fa-history"></i></a>
            </div>
        </div>
    </div>
</section>

<section class="section kegiatan-list bg-light" id="kegiatan-mendatang">
    <div class="container">
        <h2 data-aos="fade-right" data-aos-duration="1000">Kegiatan Mendatang</h2>
        <p class="section-subtitle" data-aos="fade-left" data-aos-duration="1000">Persiapkan dirimu untuk aksi kebaikan selanjutnya!</p>
        
        <div class="cards-grid">
            <?php if (!empty($upcoming_activities)): ?>
                <?php foreach ($upcoming_activities as $activity): ?>
                <div class="card event-card" data-aos="zoom-in" data-aos-duration="1000" data-aos-delay="100">
                    <img src="<?= base_url('uploads/dokumentasi/' . $activity['gambar']) ?>" alt="<?= esc($activity['judul']) ?>">
                    <div class="card-content">
                        <h3><?= esc($activity['judul']) ?></h3>
                        <p class="event-meta"><i class="fas fa-calendar-alt"></i> <?= esc($activity['tanggal']) ?></p>
                        <p class="event-meta"><i class="fas fa-map-marker-alt"></i> <?= esc($activity['lokasi']) ?></p>
                        <p><?= character_limiter($activity['deskripsi'], 100) ?></p>
                        <a href="<?= base_url('kegiatan/' . $activity['id']) ?>" class="read-more">
                            Daftar Sekarang <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Belum ada kegiatan mendatang. Tetap pantau terus!</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section kegiatan-list" id="kegiatan-terlaksana">
    <div class="container">
        <h2 data-aos="fade-right" data-aos-duration="1000">Kegiatan Terlaksana</h2>
        <p class="section-subtitle" data-aos="fade-left" data-aos-duration="1000">Lihat jejak kebaikan yang telah kami ukir bersama.</p>
        
        <div class="cards-grid">
            <?php if (!empty($completed_activities)): ?>
                <?php foreach ($completed_activities as $activity): ?>
                <div class="card event-card" data-aos="zoom-in" data-aos-duration="1000" data-aos-delay="100">
                    <img src="<?= base_url('uploads/dokumentasi/' . $activity['gambar']) ?>" alt="<?= esc($activity['judul']) ?>">
                    <div class="card-content">
                        <h3><?= esc($activity['judul']) ?></h3>
                        <p class="event-meta"><i class="fas fa-calendar-alt"></i> <?= esc($activity['tanggal']) ?></p>
                        <p class="event-meta"><i class="fas fa-map-marker-alt"></i> <?= esc($activity['lokasi']) ?></p>
                        <p><?= character_limiter($activity['deskripsi'], 100) ?></p>
                        <a href="<?= base_url('kegiatan/' . $activity['id']) ?>" class="read-more">
                            Lihat Dokumentasi <i class="fas fa-camera"></i>
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Belum ada kegiatan yang terlaksana.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section call-to-action bg-primary text-white">
    <div class="container" data-aos="fade-up" data-aos-duration="1000">
        <h2>Yuk, Bergabunglah dengan AksiSukaMaju!</h2>
        <p class="lead">Jangan lewatkan kesempatan untuk memberikan dampak positif. Setiap tangan yang membantu sangat berarti.</p>
        <div class="cta-buttons-group">
            <a href="<?= base_url('relawan') ?>" class="cta-button">Daftar Relawan <i class="fas fa-user-plus"></i></a>
            <a href="<?= base_url('donasi') ?>" class="cta-button-outline">Berikan Donasi <i class="fas fa-heart"></i></a>
        </div>
    </div>
</section>

    <?= $this->include('templates/footer') ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');

    if (hamburger && navLinks) { // Tambahkan pengecekan null
        hamburger.addEventListener('click', function() {
            navLinks.classList.toggle('active');
        });

        navLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
            });
        });
    }
});
</script>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({
    once: true,
    duration: 800,
  });
</script>

</body>
</html>