<nav class="navbar">
    <div class="container">
        <div class="logo">
            <a href="<?= base_url() ?>"><span>AksiSukaMaju</span></a>
        </div>
        <ul class="nav-links">
            <li><a href="<?= base_url() ?>#kegiatan">Kegiatan</a></li>
            <li><a href="<?= base_url() ?>#donasi">Donasi</a></li>
            <li><a href="<?= base_url() ?>#tentang">Tentang</a></li>
            <?php if (session()->get('logged_in')): ?>
                <li style="position: relative;">
                    <a href="#" class="user-icon dropdown-toggle">
                        <i class="fas fa-user-circle"></i> <?= session()->get('user_nama') ?> <i class="fas fa-caret-down"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                        <li><a href="<?= base_url('logout') ?>">Logout</a></li>
                    </ul>
                </li>
            <?php else: ?>
                <li><a href="<?= base_url('login') ?>" class="user-icon"><i class="fas fa-user-circle"></i> Login</a></li>
            <?php endif; ?>
        </ul>
        <div class="hamburger">
            <i class="fas fa-bars"></i>
        </div>
    </div>
</nav>