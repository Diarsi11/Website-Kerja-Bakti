<?= $this->extend('Admin/layout/main') ?>

<?= $this->section('content') ?>
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Manajemen Pengguna</h1>
    
    <?php if (session()->getFlashdata('message')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline"><?= session()->getFlashdata('message') ?></span>
        </div>
    <?php endif; ?>

    <div class="mb-4">
        <a href="<?= base_url('admin/users/create') ?>" class="inline-block bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-md transition-colors duration-200">
            <i class="fas fa-user-plus mr-2"></i> Tambah Pengguna Baru
        </a>
    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow-md">
        <table class="min-w-full leading-normal">
            <thead>
                <tr>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider rounded-tl-lg">
                        Nama
                    </th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Email
                    </th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        No. HP
                    </th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Alamat
                    </th>
                    <!-- Kolom Aksi dihapus jika tidak ada tindakan -->
                    <!-- <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider rounded-tr-lg">
                        Aksi
                    </th> -->
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($users_list)): ?>
                    <?php foreach ($users_list as $user): ?>
                        <tr>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <p class="text-gray-900 whitespace-no-wrap"><?= esc($user['nama'] ?? '-') ?></p>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <p class="text-gray-900 whitespace-no-wrap"><?= esc($user['email'] ?? '-') ?></p>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <p class="text-gray-900 whitespace-no-wrap"><?= esc($user['no_hp'] ?? '-') ?></p>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <p class="text-gray-900 whitespace-no-wrap"><?= esc($user['alamat'] ?? '-') ?></p>
                            </td>
                            <!-- Kolom Aksi dihapus jika tidak ada tindakan -->
                            <!-- <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <a href="<?= base_url('admin/users/edit/' . ($user['id'] ?? '')) ?>" class="text-blue-600 hover:text-blue-900 mr-3">Edit</a>
                                <a href="<?= base_url('admin/users/delete/' . ($user['id'] ?? '')) ?>" class="text-red-600 hover:text-red-900">Hapus</a>
                            </td> -->
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center text-gray-600">Belum ada pengguna.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?= $this->endSection() ?>
