<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard Admin' ?></title>
    <!-- Memuat Tailwind CSS dari CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Memuat Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Memuat file CSS kustom Anda -->
    <link rel="stylesheet" href="<?= base_url('css/DashboardAdmin.css') ?>">
    <style>
        /* Mengatur font Inter secara global */
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    <!-- Header -->
    <header class="bg-white shadow-md p-4 flex justify-between items-center rounded-b-lg">
        <div class="text-2xl font-bold text-gray-800">
            Dashboard Admin
        </div>
        <nav class="flex items-center space-x-4">
            <!-- Ikon Pengguna dan Dropdown -->
            <div class="relative group">
                <button class="flex items-center space-x-2 text-gray-700 hover:text-blue-600 focus:outline-none">
                    <?php 
                        $session = session();
                        $adminProfileImage = $session->get('adminProfileImage');
                        $imagePath = base_url('uploads/profile_images/' . $adminProfileImage);
                        $defaultIcon = '<i class="fas fa-user-circle text-3xl"></i>'; // Ikon default jika tidak ada gambar
                    ?>
                    <?php if (!empty($adminProfileImage) && file_exists(FCPATH . 'uploads/profile_images/' . $adminProfileImage)): ?>
                        <img class="h-8 w-8 rounded-full object-cover border border-gray-300" 
                             src="<?= $imagePath ?>" 
                             alt="Profil Admin">
                    <?php else: ?>
                        <?= $defaultIcon ?>
                    <?php endif; ?>
                    <span class="hidden md:inline"><?= esc($session->get('adminNama') ?? 'Admin') ?></span>
                    <i class="fas fa-chevron-down text-sm"></i>
                </button>
                <!-- Dropdown Menu -->
                <div class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10">
                    <a href="<?= base_url('admin/profile') ?>" class="block px-4 py-2 text-gray-800 hover:bg-gray-100 rounded-t-md">Profil</a>
                    <a href="<?= base_url('admin/logout') ?>" class="block px-4 py-2 text-red-600 hover:bg-gray-100 rounded-b-md">Logout</a>
                </div>
            </div>
        </nav>
    </header>

    <!-- Konten Utama (dengan Sidebar dan Area Konten) -->
    <main class="flex-1 p-4 grid grid-cols-1 md:grid-cols-4 gap-4">
        <!-- Sidebar (Hanya terlihat di layar besar) -->
        <aside class="hidden md:block md:col-span-1 bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-semibold mb-4 text-gray-800">Navigasi</h2>
            <nav>
                <ul class="space-y-2">
                    <li>
                        <a href="<?= base_url('admin/dashboard') ?>" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-500 hover:text-white rounded-md transition-colors duration-200">
                            <i class="fas fa-tachometer-alt mr-3"></i> Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('admin/kegiatan') ?>" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-500 hover:text-white rounded-md transition-colors duration-200">
                            <i class="fas fa-calendar-alt mr-3"></i> Kegiatan
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('admin/dokumentasi') ?>" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-500 hover:text-white rounded-md transition-colors duration-200">
                            <i class="fas fa-images mr-3"></i> Dokumentasi
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('admin/donasi') ?>" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-500 hover:text-white rounded-md transition-colors duration-200">
                            <i class="fas fa-hand-holding-usd mr-3"></i> Donasi
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('admin/users') ?>" class="flex items-center px-4 py-2 text-gray-700 hover:bg-blue-500 hover:text-white rounded-md transition-colors duration-200">
                            <i class="fas fa-users mr-3"></i> Pengguna
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Area Konten Dinamis -->
        <section class="md:col-span-3 bg-white p-6 rounded-lg shadow-md">
            <?= $this->renderSection('content') ?>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white p-4 text-center mt-4 rounded-t-lg">
        <p>&copy; 2024 Admin Panel. Hak Cipta Dilindungi.</p>
    </footer>

</body>
</html>
