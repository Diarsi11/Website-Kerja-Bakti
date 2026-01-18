<?= $this->extend('Admin/layout/main') ?>

<?= $this->section('content') ?>

<h1 class="text-3xl font-bold mb-6 text-gray-800">Manajemen Dokumentasi</h1>

<?php if (session()->getFlashdata('message')): ?>
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
        <span class="block sm:inline"><?= session()->getFlashdata('message') ?></span>
    </div>
<?php endif; ?>
<?php if (session()->getFlashdata('error')): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
        <span class="block sm:inline"><?= session()->getFlashdata('error') ?></span>
    </div>
<?php endif; ?>

<div class="mb-4">
    <a href="<?= base_url('admin/dokumentasi/upload') ?>" class="inline-block bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-md transition-colors duration-200">
        <i class="fas fa-upload mr-2"></i> Unggah Dokumentasi Baru
    </a>
</div>

<h2 class="text-xl font-semibold mb-4 text-gray-800">Daftar Dokumentasi</h2>
<div class="overflow-x-auto bg-white rounded-lg shadow-md">
    <table class="min-w-full leading-normal">
        <thead>
            <tr>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider rounded-tl-lg">
                    Kegiatan
                </th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    File
                </th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    Jenis
                </th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    Deskripsi
                </th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    Tanggal Unggah
                </th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider rounded-tr-lg">
                    Aksi
                </th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($dokumentasi_list)): ?>
                <?php foreach ($dokumentasi_list as $dokumen): ?>
                    <tr>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <!-- Menampilkan judul kegiatan dari join -->
                            <p class="text-gray-900 whitespace-no-wrap"><?= esc($dokumen['kegiatan_judul'] ?? 'Tidak Terkait Kegiatan') ?></p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap">
                                <?php if (!empty($dokumen['file'])): ?>
                                    <a href="<?= base_url('uploads/dokumentasi/' . esc($dokumen['file'])) ?>" target="_blank" class="text-blue-600 hover:underline">
                                        <?= esc($dokumen['file']) ?>
                                    </a>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap"><?= esc(ucfirst($dokumen['jenis'] ?? '-')) ?></p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap"><?= esc($dokumen['deskripsi'] ?? '-') ?></p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <!-- Menggunakan created_at sesuai struktur tabel -->
                            <p class="text-gray-900 whitespace-no-wrap"><?= esc(date('d M Y H:i', strtotime($dokumen['created_at'] ?? ''))) ?></p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center">
                            <div class="flex items-center justify-center space-x-2">
                                <!-- Tombol Edit -->
                                <a href="<?= base_url('admin/dokumentasi/edit/' . esc($dokumen['id'])) ?>" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-1 px-3 rounded text-xs">
                                    Edit
                                </a>
                                <!-- Tombol Hapus -->
                                <form action="<?= base_url('admin/dokumentasi/delete/' . esc($dokumen['id'])) ?>" method="post" onsubmit="return confirm('Anda yakin ingin menghapus dokumentasi ini?');">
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
                    <td colspan="6" class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center text-gray-600">Belum ada dokumentasi.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>