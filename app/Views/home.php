<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AksiSukaMaju - Gotong Royong, Aksi Nyata</title>
    <meta name="description" content="Platform AksiSukaMaju memfasilitasi kegiatan gotong royong, kerja bakti, donasi, dan kegiatan sosial untuk Indonesia yang lebih baik.">
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@glidejs/glide/dist/css/glide.core.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@glidejs/glide/dist/css/glide.theme.min.css">
    
    <link rel="stylesheet" href="<?= base_url('css/home.css') ?>">
    
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body>

    <?= $this->include('templates/navbar') ?>

<section class="hero">
    <video autoplay muted loop playsinline class="hero-video">
        <source src="<?= base_url('assets/videos/kerjabakti.mp4') ?>" type="video/mp4">
        Your browser does not support the video tag.
    </video>
    <div class="hero-overlay">
        <div class="container" data-aos="fade-up" data-aos-duration="1000">
            <h1>Bersatu untuk Aksi Nyata</h1>
            <p>Gotong royong modern untuk Indonesia yang lebih baik</p>
            <a href="#kegiatan" class="cta-button">Gabung Sekarang <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<section class="section intro-about bg-light">
    <div class="container" data-aos="fade-up" data-aos-duration="1000">
        <h2>Misi Kami</h2>
        <p class="lead">Kami memfasilitasi kegiatan kerja bakti, donasi logistik, dan kegiatan sosial di daerah Suka Maju. Semua demi kemajuan bersama, menciptakan dampak positif yang nyata di masyarakat.</p>
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fas fa-hands-helping icon-lg"></i>
                <h3>50+</h3>
                <p>Kegiatan Terlaksana</p>
            </div>
            <div class="stat-item">
                <i class="fas fa-users icon-lg"></i>
                <h3>1000+</h3>
                <p>Relawan Bergabung</p>
            </div>
            <div class="stat-item">
                <i class="fas fa-hand-holding-usd icon-lg"></i>
                <h3>200 Jt+</h3>
                <p>Donasi Tersalurkan</p>
            </div>
        </div>
    </div>
</section>

<section class="section kegiatan" id="kegiatan">
    <div class="container">
        <h2 data-aos="fade-right" data-aos-duration="1000">Kegiatan Terbaru</h2>
        <p class="section-subtitle" data-aos="fade-left" data-aos-duration="1000">Lihat berbagai aksi nyata yang telah dan akan kami lakukan.</p>
        
        <div class="cards-grid">
            <?php 
            // Ambil 3 kegiatan terbaru, jika ada
            $activitiesToShow = array_slice($latestActivities, 0, 3, true); 
            $delay = 100; // Untuk efek AOS
            ?>
            <?php foreach ($activitiesToShow as $key => $activity): ?>
            <div class="card" data-aos="zoom-in" data-aos-duration="1000" data-aos-delay="<?= $delay ?>">
                <img src="<?= base_url('uploads/dokumentasi/' . $activity['gambar']) ?>" alt="<?= esc($activity['judul']) ?>">
                <div class="card-content">
                    <h3><?= esc($activity['judul']) ?></h3>
                    <p><?= character_limiter($activity['deskripsi'], 100) ?></p> <a href="<?= base_url('kegiatan/' . $activity['id']) ?>" class="read-more">Lihat Detail <i class="fas fa-chevron-right"></i></a> </div>
            </div>
            <?php 
            $delay += 100; // Tambah delay untuk efek AOS
            endforeach; ?>
        </div>
        
        <div class="text-center mt-5">
            <a href="<?= base_url('kegiatan-lainnya') ?>" class="cta-button-secondary">Lihat Semua Kegiatan <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<section class="section call-to-action bg-primary text-white" id="donasi">
    <div class="container" data-aos="fade-up" data-aos-duration="1000">
        <h2>Ingin Berpartisipasi?</h2>
        <p class="lead">Bergabunglah dengan gerakan kebaikan kami. Setiap kontribusi, sekecil apapun, akan menciptakan perubahan besar.</p>
        <div class="cta-buttons-group">
            <a href="<?= base_url('relawan') ?>" class="cta-button">Daftar Relawan <i class="fas fa-user-plus"></i></a>
            <a href="<?= base_url('donasi') ?>" class="cta-button-outline">Donasi Sekarang <i class="fas fa-heart"></i></a>
        </div>
    </div>
</section>

<section class="section tentang" id="tentang">
    <div class="container">
        <h2 data-aos="fade-right" data-aos-duration="1000">Tentang AksiSukaMaju</h2>
        <div class="about-content">
            <div class="about-text" data-aos="fade-up" data-aos-duration="1000">
                <p><strong>AksiSukaMaju</strong> lahir dari semangat warga untuk terus berbagi dan membantu sesama. Kami percaya bahwa kekuatan kolaborasi dapat membawa perubahan positif yang signifikan.</p>
                <p>Platform ini menjadi jembatan aksi nyata melalui kolaborasi digital yang berdampak langsung ke masyarakat. Kami mengundang individu, komunitas, dan organisasi untuk bergabung dalam misi mulia ini.</p>
                <p>Bersama, kita bisa membangun Indonesia yang lebih mandiri, peduli, dan sejahtera.</p>
            </div>
            <div class="about-image" data-aos="fade-left" data-aos-duration="1000">
                <img src="<?= base_url('assets/images/team.jpg') ?>" alt="Tim AksiSukaMaju">
            </div>
        </div>
    </div>
</section>

    <?= $this->include('templates/footer') ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');
    
    // Hamburger menu toggle
    hamburger.addEventListener('click', function(e) {
        e.stopPropagation();
        navLinks.classList.toggle('active');
        hamburger.classList.toggle('active');
    });
    
    // Close nav links when a regular link is clicked (for mobile)
    navLinks.querySelectorAll('a:not(.dropdown-toggle)').forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth <= 768) {
                navLinks.classList.remove('active');
                hamburger.classList.remove('active');
            }
        });
    });
    
    // Dropdown menu toggle untuk mobile
    const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
    
    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            if (window.innerWidth <= 768) {
                e.preventDefault();
                e.stopPropagation();
                
                // Find the dropdown menu (next sibling UL)
                let dropdownMenu = this.nextElementSibling;
                
                // If next sibling is not UL, try to find it
                if (!dropdownMenu || dropdownMenu.tagName !== 'UL') {
                    dropdownMenu = this.parentElement.querySelector('.dropdown-menu');
                }
                
                if (!dropdownMenu) return;
                
                // Close all other dropdowns
                document.querySelectorAll('.dropdown-menu.active').forEach(menu => {
                    if (menu !== dropdownMenu) {
                        menu.classList.remove('active');
                        menu.previousElementSibling?.classList.remove('active');
                    }
                });
                
                // Toggle current dropdown
                this.classList.toggle('active');
                dropdownMenu.classList.toggle('active');
                
                // Prevent closing when clicking inside dropdown
                dropdownMenu.addEventListener('click', function(e) {
                    e.stopPropagation();
                });
            }
        });
    });
    
    // Close dropdowns when clicking outside
    document.addEventListener('click', function(e) {
        if (window.innerWidth <= 768) {
            // Check if click is outside navbar or on hamburger
            if (!e.target.closest('.navbar')) {
                navLinks.classList.remove('active');
                hamburger.classList.remove('active');
            }
            
            // Close dropdowns if click is outside
            if (!e.target.closest('.nav-links li:has(.dropdown-menu)')) {
                document.querySelectorAll('.dropdown-menu.active').forEach(menu => {
                    menu.classList.remove('active');
                    menu.previousElementSibling?.classList.remove('active');
                });
            }
        }
    });
    
    // Close dropdowns on window resize to desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            document.querySelectorAll('.dropdown-menu.active').forEach(menu => {
                menu.classList.remove('active');
                menu.previousElementSibling?.classList.remove('active');
            });
        }
    });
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