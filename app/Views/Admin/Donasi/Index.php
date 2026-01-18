<?= $this->extend('Admin/layout/main') ?>

<?= $this->section('content') ?>

<h1 class="text-3xl font-bold mb-6 text-gray-800">Daftar Donasi</h1>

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

<div class="overflow-x-auto bg-white rounded-lg shadow-md">
    <table class="min-w-full leading-normal">
        <thead>
            <tr>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    Nama Donatur
                </th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    Kegiatan
                </th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    Jenis Donasi
                </th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    Detail Donasi
                </th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    Keterangan
                </th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    Bukti File
                </th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    Tanggal Donasi
                </th>
                <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider rounded-tr-lg">
                    Status & Aksi
                </th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($donasi_list)): ?>
                <?php foreach ($donasi_list as $donasi): ?>
                    <tr>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap"><?= esc($donasi['nama_donatur'] ?? 'N/A') ?></p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap"><?= esc($donasi['kegiatan_judul'] ?? 'N/A') ?></p> <!-- Menggunakan kegiatan_judul -->
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap"><?= esc(ucfirst($donasi['jenis_donasi'])) ?></p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <?php if ($donasi['jenis_donasi'] == 'Uang'): ?>
                                <p class="text-gray-900 whitespace-no-wrap">Rp <?= number_format(esc($donasi['jumlah']), 0, ',', '.') ?></p>
                            <?php else: // Barang ?>
                                <p class="text-gray-900 whitespace-no-wrap">
                                    <?= esc($donasi['jumlah'] ?? '-') ?> <?= esc($donasi['nama_barang'] ?? '-') ?> (<?= esc(ucfirst($donasi['kondisi'] ?? '-')) ?>)
                                </p>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap"><?= esc($donasi['keterangan'] ?? '-') ?></p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <?php if (!empty($donasi['bukti_transfer'])): ?>
                                <!-- PERBAIKAN URL DI SINI -->
                                <a href="<?= base_url(esc($donasi['bukti_transfer'])) ?>" target="_blank" class="text-blue-600 hover:underline">Lihat Bukti</a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap"><?= esc(date('d M Y H:i', strtotime($donasi['created_at'] ?? ''))) ?></p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center">
                            <span class="relative inline-block px-3 py-1 font-semibold leading-tight rounded-full 
                                <?php 
                                    $status_class = '';
                                    switch ($donasi['status']) {
                                        case 'menunggu':
                                            $status_class = 'bg-yellow-200 text-yellow-900';
                                            break;
                                        case 'diterima':
                                            $status_class = 'bg-green-200 text-green-900';
                                            break;
                                        case 'digunakan':
                                            $status_class = 'bg-blue-200 text-blue-900';
                                            break;
                                        case 'ditolak':
                                            $status_class = 'bg-red-200 text-red-900';
                                            break;
                                        default:
                                            $status_class = 'bg-gray-200 text-gray-900';
                                            break;
                                    }
                                    echo $status_class;
                                ?>">
                                <span class="relative"><?= esc(ucfirst($donasi['status'])) ?></span>
                            </span>
                            <div class="flex flex-col items-center justify-center mt-2 space-y-1">
                                <?php if ($donasi['status'] == 'menunggu'): ?>
                                    <form action="<?= base_url('admin/donasi/update_status/' . esc($donasi['id'])) ?>" method="post" class="w-full">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="_method" value="PUT">
                                        <input type="hidden" name="status" value="diterima">
                                        <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-1 px-2 rounded text-xs w-full">Terima</button>
                                    </form>
                                    <form action="<?= base_url('admin/donasi/update_status/' . esc($donasi['id'])) ?>" method="post" class="w-full">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="_method" value="PUT">
                                        <input type="hidden" name="status" value="ditolak">
                                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-1 px-2 rounded text-xs w-full">Tolak</button>
                                    </form>
                                <?php elseif ($donasi['status'] == 'diterima'): ?>
                                    <form action="<?= base_url('admin/donasi/update_status/' . esc($donasi['id'])) ?>" method="post" class="w-full">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="_method" value="PUT">
                                        <input type="hidden" name="status" value="digunakan">
                                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-1 px-2 rounded text-xs w-full">Gunakan</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-center text-gray-600">Belum ada donasi.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>