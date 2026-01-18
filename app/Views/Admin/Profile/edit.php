<?= $this->extend('Admin/layout/main') ?>

<?= $this->section('content') ?>
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Edit Profil Admin</h1>

    <?php if (session()->getFlashdata('errors')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Oops!</strong>
            <span class="block sm:inline">Ada beberapa masalah dengan input Anda:</span>
            <ul class="mt-3 list-disc list-inside">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error_upload')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Gagal Unggah!</strong>
            <span class="block sm:inline"><?= session()->getFlashdata('error_upload') ?></span>
        </div>
    <?php endif; ?>

    <div class="bg-white p-6 rounded-lg shadow-md">
        <form action="<?= base_url('admin/profile/update') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            
            <div class="mb-4 text-center">
                <label for="profile_image" class="block text-gray-700 text-sm font-bold mb-2">Gambar Profil:</label>
                <div class="flex justify-center items-center mb-4">
                    <?php 
                        $profileImage = $admin['profile_image'] ?? null;
                        $imagePath = base_url('uploads/profile_images/' . $profileImage);
                        $defaultImage = 'https://placehold.co/96x96/aabbcc/ffffff?text=Admin';
                    ?>
                    <img id="current_profile_image" class="h-24 w-24 rounded-full object-cover border-2 border-blue-400" 
                         src="<?= !empty($profileImage) && file_exists(FCPATH . 'uploads/profile_images/' . $profileImage) ? $imagePath : $defaultImage ?>" 
                         alt="Gambar Profil Admin">
                </div>
                <input type="file" id="profile_image" name="profile_image" class="block w-full text-sm text-gray-500
                    file:mr-4 file:py-2 file:px-4
                    file:rounded-full file:border-0
                    file:text-sm file:font-semibold
                    file:bg-blue-50 file:text-blue-700
                    hover:file:bg-blue-100"
                    onchange="previewImage(event)">
                <p class="text-xs text-gray-500 mt-1">Max 1MB, JPG/PNG.</p>
            </div>

            <div class="mb-4">
                <label for="nama" class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap:</label>
                <input type="text" id="nama" name="nama" value="<?= old('nama', $admin['nama'] ?? '') ?>" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
            </div>
            <div class="mb-4">
                <label for="username" class="block text-gray-700 text-sm font-bold mb-2">Username:</label>
                <input type="text" id="username" name="username" value="<?= old('username', $admin['username'] ?? '') ?>" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
            </div>
            <div class="mb-4">
                <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email:</label>
                <input type="email" id="email" name="email" value="<?= old('email', $admin['email'] ?? '') ?>" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
            </div>

            <div class="flex items-center justify-between mt-6">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-md transition-colors duration-200">
                    <i class="fas fa-save mr-2"></i> Simpan Perubahan
                </button>
                <a href="<?= base_url('admin/profile') ?>" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-md transition-colors duration-200">
                    Batal
                </a>
            </div>
        </form>
    </div>

    <script>
        // Fungsi untuk menampilkan pratinjau gambar yang diunggah
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function() {
                const output = document.getElementById('current_profile_image');
                output.src = reader.result;
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
<?= $this->endSection() ?>
