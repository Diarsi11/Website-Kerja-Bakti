<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $activity['judul'] ?> - AksiSukaMaju</title>
    <meta name="description" content="Detail kegiatan gotong royong <?= $activity['judul'] ?> dari AksiSukaMaju.">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <link rel="stylesheet" href="<?= base_url('css/home.css') ?>">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@glidejs/glide/dist/css/glide.core.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@glidejs/glide/dist/css/glide.theme.min.css">
    
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body>

    <?= $this->include('templates/navbar') ?>

<section class="hero hero-detail-kegiatan">
    <div class="hero-image" style="background-image: url('<?= base_url('uploads/dokumentasi/' . $activity['gambar']) ?>');"></div> <div class="hero-overlay">
        <div class="container" data-aos="fade-up" data-aos-duration="1000">
            <?php if ($activity['status'] == 'terjadwal' || $activity['status'] == 'berlangsung'): ?> <span class="badge badge-upcoming"><i class="fas fa-calendar-alt"></i> Akan Datang</span>
            <?php elseif ($activity['status'] == 'selesai'): ?>
                <span class="badge badge-completed"><i class="fas fa-check-circle"></i> Telah Terlaksana</span>
            <?php endif; ?>
            <h1><?= $activity['judul'] ?></h1>
            <p class="hero-meta">
                <i class="fas fa-calendar-alt"></i> <?= $activity['tanggal'] ?> &middot;
                <i class="fas fa-clock"></i> <?= $activity['waktu'] ?> &middot;
                <i class="fas fa-map-marker-alt"></i> <?= $activity['lokasi'] ?>
            </p>
            <?php if ($activity['status'] == 'terjadwal' || $activity['status'] == 'berlangsung'): ?> <a href="<?= base_url('relawan') ?>" class="cta-button">Daftar Sekarang <i class="fas fa-arrow-right"></i></a> <?php else: ?>
                <a href="#galeri-kegiatan" class="cta-button-outline">Lihat Dokumentasi <i class="fas fa-camera"></i></a>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="section activity-content bg-light">
    <div class="container">
        <div class="content-grid">
            <div class="main-content" data-aos="fade-right" data-aos-duration="1000">
                <h2>Deskripsi Kegiatan</h2>
                <p><?= nl2br($activity['deskripsi']) ?></p>

                <?php if (!empty($activity['manfaat'])): ?> <h3>Manfaat Bergabung</h3>
                    <p><?= nl2br($activity['manfaat']) ?></p> <?php endif; ?>

                <?php if (!empty($activity['persyaratan'])): ?> <h3>Persyaratan Relawan</h3>
                    <p><?= nl2br($activity['persyaratan']) ?></p> <?php endif; ?>
            </div>

            <div class="sidebar" data-aos="fade-left" data-aos-duration="1000">
                <div class="sidebar-box">
                    <h3>Informasi Cepat </h3>
                    <p><i class="fas fa-calendar-alt"></i> <strong>Tanggal: </strong> <?= $activity['tanggal'] ?></p>
                    <p><i class="fas fa-clock"></i> <strong>Waktu: </strong> <?= $activity['waktu'] ?></p>
                    <p><i class="fas fa-map-marker-alt"></i> <strong>Lokasi: </strong> <?= $activity['lokasi'] ?></p>
                    <?php if (!empty($activity['map_link'])): ?>
                        <p><a href="<?= $activity['map_link'] ?>" target="_blank" class="map-link"><i class="fas fa-map"></i> Lihat di Peta</a></p>
                    <?php endif; ?>
                     <p><i class="fas fa-users"></i> <strong>Relawan Dibutuhkan: </strong> <?= $activity['jumlah_relawan'] ?></p>
                    <?php if (!empty($activity['kebutuhan_logistik'])): ?>
                    <p><i class="fas fa-box"></i> <strong>Kebutuhan Logistik: </strong> <?= nl2br($activity['kebutuhan_logistik']) ?></p>
                    <?php endif; ?>
                </div>

                <?php if ($activity['status'] == 'terjadwal' || $activity['status'] == 'berlangsung'): ?> <div class="sidebar-box mt-4 call-to-action-sidebar">
                        <h3>Ingin Berpartisipasi?</h3>
                        <p>Ayo bergabung dalam kegiatan positif ini!</p>
                        <a href="<?= base_url('relawan') ?>" class="cta-button cta-button-small w-100">Daftar Sekarang! <i class="fas fa-user-plus"></i></a> </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($dokumentasi_list)): ?> <section class="section gallery-section" id="galeri-kegiatan">
    <div class="container">
        <h2 data-aos="fade-up" data-aos-duration="1000">Dokumentasi Kegiatan</h2>
        <p class="section-subtitle" data-aos="fade-up" data-aos-duration="1000">Lihat momen-momen berharga dari aksi kami.</p>
        
        <div class="glide" data-aos="fade-up" data-aos-duration="1200">
            <div class="glide__track" data-glide-el="track">
                <ul class="glide__slides">
                    <?php foreach ($dokumentasi_list as $doc): ?> <li class="glide__slide">
                            <?php if ($doc['jenis'] == 'foto'): ?>
                                <img src="<?= base_url('uploads/dokumentasi/' . $doc['file']) ?>" alt="<?= $doc['deskripsi'] ?: 'Galeri ' . $activity['judul'] ?>" class="img-fluid rounded shadow-sm">
                            <?php elseif ($doc['jenis'] == 'video'): ?>
                                <div class="video-container">
                                    <video controls class="img-fluid rounded shadow-sm">
                                        <source src="<?= base_url('uploads/dokumentasi/' . $doc['file']) ?>" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="glide__arrows" data-glide-el="controls">
                <button class="glide__arrow glide__arrow--left" data-glide-dir="<"><i class="fas fa-chevron-left"></i></button>
                <button class="glide__arrow glide__arrow--right" data-glide-dir=">"><i class="fas fa-chevron-right"></i></button>
            </div>
            <div class="glide__bullets" data-glide-el="controls[nav]">
                <?php foreach ($dokumentasi_list as $key => $doc): ?> <button class="glide__bullet" data-glide-dir="<?= $key ?>"></button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section call-to-action bg-primary text-white">
    <div class="container" data-aos="fade-up" data-aos-duration="1000">
        <h2>Ingin Terus Berkontribusi?</h2>
        <p class="lead">Dukung kegiatan kami lainnya dengan bergabung sebagai relawan atau berdonasi.</p>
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

            // Close nav links when a link is clicked (for mobile)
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
        once: true, // whether animation should happen only once - default
        duration: 800, // values from 0 to 3000, with step 50ms
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/@glidejs/glide/dist/glide.min.js" defer></script>
<script>
    document.addEventListener('DOMContentLoaded', function(){
        const glideElements = document.querySelectorAll('.glide');
        if (glideElements.length > 0) {
            glideElements.forEach(function(el) {
                new Glide(el, {
                    type: 'carousel',
                    perView: 1,
                    autoplay: 4000,
                    animationDuration: 800,
                    gap: 0 // Tidak ada gap antar slide
                }).mount();
            });
        }
    });
</script>

</body>
</html>