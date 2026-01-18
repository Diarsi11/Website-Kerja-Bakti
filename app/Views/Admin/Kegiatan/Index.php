<?= $this->extend('Admin/layout/main') ?>

<?= $this->section('content') ?>
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Daftar Kegiatan</h1>
    
    <?php if (session()->getFlashdata('message')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline"><?= session()->getFlashdata('message') ?></span>
        </div>
    <?php endif; ?>

    <div class="mb-4">
        <a href="<?= base_url('admin/kegiatan/create') ?>" class="inline-block bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-md transition-colors duration-200">
            <i class="fas fa-plus mr-2"></i> Tambah Kegiatan Baru
        </a>
    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow-md">
        <table class="min-w-full leading-normal">
            <thead>
                <tr>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider rounded-tl-lg">
                        Judul
                    </th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Tanggal
                    </th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Lokasi
                    </th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Status
                    </th>
                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider rounded-tr-lg">
                        Aksi
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($kegiatan_list)): ?>
                    <?php foreach ($kegiatan_list as $kegiatan): ?>
                        <tr>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <p class="text-gray-900 whitespace-no-wrap"><?= esc($kegiatan['judul']) ?></p>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <p class="text-gray-900 whitespace-no-wrap"><?= esc($kegiatan['tanggal']) ?></p>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <p class="text-gray-900 whitespace-no-wrap"><?= esc($kegiatan['lokasi'] ?? '-') ?></p>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                <?php
                                    $status_class = '';
                                    switch ($kegiatan['status']) {
                                        case 'terjadwal':
                                            $status_class = 'bg-blue-200 text-blue-900';
                                            break;
                                        case 'berlangsung':
                                            $status_class = 'bg-green-200 text-green-900';
                                            break;
                                        case 'selesai':
                                            $status_class = 'bg-yellow-200 text-yellow-900';
                                            break;
                                        default:
                                            $status_class = 'bg-gray-200 text-gray-900';
                                            break;
                                    }
                                ?>
                                <span class="relative inline-block px-3 py-1 font-semibold leading-tight <?= $status_class ?> rounded-full">
                                    <span class="relative"><?= esc(ucfirst($kegiatan['status'])) ?></span>
                                </span>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    <!-- Tombol Edit -->
                                    <a href="<?= base_url('admin/kegiatan/edit/' . $kegiatan['id']) ?>" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-1 px-3 rounded text-xs">
                                        Edit
                                    </a>
                                    <!-- Tombol Hapus -->
                                    <form action="<?= base_url('admin/kegiatan/hapus/' . $kegiatan['id']) ?>" method="post" onsubmit="return confirm('Anda yakin ingin menghapus dokumentasi ini?');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-1 px-3 rounded text-xs">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center text-gray-600">Belum ada kegiatan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
<?= $this->endSection() ?>
