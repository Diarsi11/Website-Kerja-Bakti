<?= $this->extend('Admin/layout/main') ?>

<?= $this->section('content') ?>
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Profil Admin</h1>

    <?php if (session()->getFlashdata('message')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline"><?= session()->getFlashdata('message') ?></span>
            <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                <svg class="fill-current h-6 w-6 text-green-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" onclick="this.parentElement.parentElement.style.display='none';">
                    <title>Close</title>
                    <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.697l-2.651 2.652a1.2 1.2 0 1 1-1.697-1.697L8.303 10 5.651 7.348a1.2 1.2 0 1 1 1.697-1.697L10 8.303l2.651-2.652a1.2 1.2 0 1 1 1.697 1.697L11.697 10l2.651 2.651a1.2 1.2 0 0 1 0 1.698z"/>
                </svg>
            </span>
        </div>
    <?php endif; ?>

    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex items-center space-x-6 mb-6">
            <div class="flex-shrink-0">
                <?php 
                    // Pastikan $admin['profile_image'] tersedia. Gunakan placeholder jika tidak ada.
                    $profileImage = $admin['profile_image'] ?? null;
                    $imagePath = base_url('uploads/profile_images/' . $profileImage);
                    $defaultImage = 'https://placehold.co/96x96/aabbcc/ffffff?text=Admin';
                ?>
                <img class="h-24 w-24 rounded-full object-cover border-2 border-blue-400" 
                     src="<?= !empty($profileImage) && file_exists(FCPATH . 'uploads/profile_images/' . $profileImage) ? $imagePath : $defaultImage ?>" 
                     alt="Gambar Profil Admin">
            </div>
            <div>
                <!-- Mengakses data dari array $admin yang dikirim dari controller -->
                <h2 class="text-2xl font-semibold text-gray-800"><?= esc($admin['nama'] ?? 'Nama Admin') ?></h2>
                <p class="text-gray-600"><?= esc($admin['email'] ?? 'admin@example.com') ?></p>
                <p class="text-gray-600">Username: <?= esc($admin['username'] ?? 'admin') ?></p>
                <p class="text-gray-600">Peran: Administrator</p>
            </div>
        </div>

        <!-- Bagian "Detail Kontak" telah dihapus sesuai permintaan -->

        <div class="mt-8">
            <a href="<?= base_url('admin/profile/edit') ?>" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-md transition-colors duration-200">
                <i class="fas fa-edit mr-2"></i> Edit Profil
            </a>
            <a href="<?= base_url('admin/profile/change-password') ?>" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded-md transition-colors duration-200 ml-4">
                <i class="fas fa-key mr-2"></i> Ubah Password
            </a>
        </div>
    </div>
<?= $this->endSection() ?>
