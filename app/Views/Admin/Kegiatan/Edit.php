<?= $this->extend('Admin/layout/main') ?>

<?= $this->section('content') ?>

<h1 class="text-3xl font-bold mb-6 text-gray-800">Edit Kegiatan</h1>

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
        <span class="block sm:inline"><?= session()->getFlashdata('error_upload') ?></span>
    </div>
<?php endif; ?>

<div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
    <form action="<?= base_url('admin/kegiatan/update/' . esc($kegiatan['id'] ?? '')) ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="_method" value="PUT"> 
        
        <div class="mb-4">
            <label for="gambar" class="block text-gray-700 text-sm font-bold mb-2">Gambar Utama Kegiatan:</label>
            <?php if (!empty($kegiatan['gambar'])): ?>
                <div class="mb-2">
                    <p class="text-gray-600 text-sm">Gambar saat ini:</p>
                    <img src="<?= base_url('uploads/dokumentasi/' . esc($kegiatan['gambar'])) ?>" alt="Gambar Kegiatan" class="w-48 h-auto rounded-md shadow-sm border border-gray-300">
                    <p class="text-gray-600 text-xs italic mt-1">Unggah file baru untuk mengganti gambar ini.</p>
                </div>
            <?php endif; ?>
            <input type="file" id="gambar" name="gambar" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            <p class="text-gray-600 text-xs italic mt-1">Ukuran maksimal 5MB. Format: JPG, JPEG, PNG.</p>
        </div>
        <div class="mb-4">
            <label for="judul" class="block text-gray-700 text-sm font-bold mb-2">Judul Kegiatan:</label>
            <input type="text" id="judul" name="judul" value="<?= old('judul', $kegiatan['judul'] ?? '') ?>" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
        </div>
        <div class="mb-4">
            <label for="deskripsi" class="block text-gray-700 text-sm font-bold mb-2">Deskripsi Kegiatan:</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"><?= old('deskripsi', $kegiatan['deskripsi'] ?? '') ?></textarea>
        </div>
        
        <!-- Tambahan field baru sesuai struktur tabel -->
        <div class="mb-4">
            <label for="manfaat" class="block text-gray-700 text-sm font-bold mb-2">Manfaat Kegiatan:</label>
            <textarea id="manfaat" name="manfaat" rows="3" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"><?= old('manfaat', $kegiatan['manfaat'] ?? '') ?></textarea>
        </div>
        <div class="mb-4">
            <label for="persyaratan" class="block text-gray-700 text-sm font-bold mb-2">Persyaratan Relawan:</label>
            <textarea id="persyaratan" name="persyaratan" rows="3" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"><?= old('persyaratan', $kegiatan['persyaratan'] ?? '') ?></textarea>
        </div>
        <!-- Akhir tambahan field baru -->

        <div class="mb-4">
            <label for="tanggal" class="block text-gray-700 text-sm font-bold mb-2">Tanggal:</label>
            <input type="date" id="tanggal" name="tanggal" value="<?= old('tanggal', $kegiatan['tanggal'] ?? '') ?>" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
        </div>

        <!-- Tambahan field waktu -->
        <div class="mb-4">
            <label for="waktu" class="block text-gray-700 text-sm font-bold mb-2">Waktu Kegiatan (contoh: 09:00 - 16:00 WIB):</label>
            <input type="text" id="waktu" name="waktu" value="<?= old('waktu', $kegiatan['waktu'] ?? '') ?>" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
        </div>
        <!-- Akhir tambahan field waktu -->

        <div class="mb-4">
            <label for="lokasi" class="block text-gray-700 text-sm font-bold mb-2">Lokasi:</label>
            <input type="text" id="lokasi" name="lokasi" value="<?= old('lokasi', $kegiatan['lokasi'] ?? '') ?>" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
        </div>

        <!-- Tambahan field map_link -->
        <div class="mb-4">
            <label for="map_link" class="block text-gray-700 text-sm font-bold mb-2">Link Google Maps (Opsional):</label>
            <input type="url" id="map_link" name="map_link" value="<?= old('map_link', $kegiatan['map_link'] ?? '') ?>" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Contoh: https://maps.app.goo.gl/abcdefg">
        </div>
        <!-- Akhir tambahan field map_link -->

        <div class="mb-4">
            <label for="jumlah_relawan" class="block text-gray-700 text-sm font-bold mb-2">Jumlah Relawan Dibutuhkan:</label>
            <input type="number" id="jumlah_relawan" name="jumlah_relawan" value="<?= old('jumlah_relawan', $kegiatan['jumlah_relawan'] ?? '') ?>" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
        </div>
        <div class="mb-4">
            <label for="kebutuhan_logistik" class="block text-gray-700 text-sm font-bold mb-2">Kebutuhan Logistik:</label>
            <textarea id="kebutuhan_logistik" name="kebutuhan_logistik" rows="3" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"><?= old('kebutuhan_logistik', $kegiatan['kebutuhan_logistik'] ?? '') ?></textarea>
        </div>
        <div class="mb-4">
            <label for="status" class="block text-gray-700 text-sm font-bold mb-2">Status:</label>
            <select id="status" name="status" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <option value="terjadwal" <?= (old('status', $kegiatan['status'] ?? '') == 'terjadwal') ? 'selected' : '' ?>>Terjadwal</option>
                <option value="berlangsung" <?= (old('status', $kegiatan['status'] ?? '') == 'berlangsung') ? 'selected' : '' ?>>Berlangsung</option>
                <option value="selesai" <?= (old('status', $kegiatan['status'] ?? '') == 'selesai') ? 'selected' : '' ?>>Selesai</option>
            </select>
        </div>

        <!-- Bagian Unggah Media Baru (Foto/Video) - Ini diasumsikan untuk tabel terpisah, tidak diubah -->
        <hr class="my-6 border-gray-300">
        <h2 class="text-xl font-semibold mb-4 text-gray-800">Unggah Media Baru (Foto/Video) untuk Kegiatan Ini (Opsional)</h2>
        <div class="mb-4">
            <label for="media_file" class="block text-gray-700 text-sm font-bold mb-2">Pilih File Media:</label>
            <input type="file" id="media_file" name="media_file" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            <p class="text-gray-600 text-xs italic mt-1">Ukuran maksimal 10MB. Format: JPG, JPEG, PNG (untuk foto); MP4, MOV (untuk video).</p>
        </div>
        <div class="mb-4">
            <label for="media_jenis" class="block text-gray-700 text-sm font-bold mb-2">Jenis Media:</label>
            <select id="media_jenis" name="media_jenis" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <option value="">Pilih Jenis Media</option>
                <option value="foto" <?= (old('media_jenis') == 'foto') ? 'selected' : '' ?>>Foto</option>
                <option value="video" <?= (old('media_jenis') == 'video') ? 'selected' : '' ?>>Video</option>
            </select>
        </div>
        <div class="mb-4">
            <label for="media_deskripsi" class="block text-gray-700 text-sm font-bold mb-2">Deskripsi Media (Opsional):</label>
            <textarea id="media_deskripsi" name="media_deskripsi" rows="2" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"><?= old('media_deskripsi') ?></textarea>
        </div>

        <?php if (!empty($dokumentasi_list)): ?>
            <hr class="my-6 border-gray-300">
            <h2 class="text-xl font-semibold mb-4 text-gray-800">Media Terkait Kegiatan Ini</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach ($dokumentasi_list as $doc): ?>
                    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200">
                        <p class="font-semibold text-gray-800"><?= esc(ucfirst($doc['jenis'])) ?>: <span class="break-words"><?= esc($doc['file']) ?></span></p>
                        <p class="text-sm text-gray-600"><?= esc($doc['deskripsi']) ?></p>
                        <a href="<?= base_url('uploads/dokumentasi/' . esc($doc['file'])) ?>" target="_blank" class="text-blue-600 hover:underline text-sm mt-2 block">Lihat File</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <hr class="my-6 border-gray-300">
            <p class="text-gray-600 text-center">Belum ada media terkait kegiatan ini.</p>
        <?php endif; ?>

        <div class="flex items-center justify-between mt-6">
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-md transition-colors duration-200">
                <i class="fas fa-edit mr-2"></i> Perbarui Kegiatan
            </button>
            <a href="<?= base_url('admin/kegiatan') ?>" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-md transition-colors duration-200">
                Batal
            </a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>