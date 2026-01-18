<?= $this->extend('Admin/layout/main') ?>

<?= $this->section('content') ?>

<h1 class="text-3xl font-bold mb-6 text-gray-800">Edit Dokumentasi</h1>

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
<?php if (session()->getFlashdata('error')): ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
        <span class="block sm:inline"><?= session()->getFlashdata('error') ?></span>
    </div>
<?php endif; ?>

<div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
    <!-- Form akan mengirimkan data ke metode update di controller -->
    <form action="<?= base_url('admin/dokumentasi/update/' . esc($dokumentasi['id'] ?? '')) ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <!-- Input hidden untuk spoofing method PUT -->
        <input type="hidden" name="_method" value="PUT"> 
        
        <div class="mb-4">
            <label for="kegiatan_id" class="block text-gray-700 text-sm font-bold mb-2">Pilih Kegiatan (Opsional):</label>
            <select id="kegiatan_id" name="kegiatan_id" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <option value="">-- Tidak Terkait Kegiatan --</option>
                <?php foreach ($kegiatan_list as $kegiatan): ?>
                    <option value="<?= esc($kegiatan['id']) ?>" 
                        <?= (old('kegiatan_id', $dokumentasi['kegiatan_id'] ?? '') == $kegiatan['id']) ? 'selected' : '' ?>>
                        <?= esc($kegiatan['judul']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (session()->getFlashdata('errors.kegiatan_id')): ?>
                <p class="text-red-500 text-xs italic mt-1"><?= session()->getFlashdata('errors.kegiatan_id') ?></p>
            <?php endif; ?>
        </div>

        <div class="mb-4">
            <label for="jenis" class="block text-gray-700 text-sm font-bold mb-2">Jenis Media:</label>
            <select id="jenis" name="jenis" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                <option value="">Pilih Jenis Media</option>
                <option value="foto" <?= (old('jenis', $dokumentasi['jenis'] ?? '') == 'foto') ? 'selected' : '' ?>>Foto</option>
                <option value="video" <?= (old('jenis', $dokumentasi['jenis'] ?? '') == 'video') ? 'selected' : '' ?>>Video</option>
            </select>
            <?php if (session()->getFlashdata('errors.jenis')): ?>
                <p class="text-red-500 text-xs italic mt-1"><?= session()->getFlashdata('errors.jenis') ?></p>
            <?php endif; ?>
        </div>

        <div class="mb-4">
            <label for="deskripsi" class="block text-gray-700 text-sm font-bold mb-2">Deskripsi Media (Opsional):</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"><?= old('deskripsi', $dokumentasi['deskripsi'] ?? '') ?></textarea>
            <?php if (session()->getFlashdata('errors.deskripsi')): ?>
                <p class="text-red-500 text-xs italic mt-1"><?= session()->getFlashdata('errors.deskripsi') ?></p>
            <?php endif; ?>
        </div>

        <div class="mb-4">
            <label for="file_dokumen" class="block text-gray-700 text-sm font-bold mb-2">Ganti File Media (Opsional):</label>
            <?php if (!empty($dokumentasi['file'])): ?>
                <div class="mb-2">
                    <p class="text-gray-600 text-sm">File saat ini: 
                        <a href="<?= base_url('uploads/dokumentasi/' . esc($dokumentasi['file'])) ?>" target="_blank" class="text-blue-600 hover:underline">
                            <?= esc($dokumentasi['file']) ?>
                        </a>
                    </p>
                    <p class="text-gray-600 text-xs italic mt-1">Unggah file baru untuk mengganti file ini.</p>
                </div>
            <?php endif; ?>
            <input type="file" id="file_dokumen" name="file_dokumen" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            <p class="text-gray-600 text-xs italic mt-1">Ukuran maksimal 40MB. Format: JPG, JPEG, PNG (untuk foto); MP4, MOV, WebM, Ogg (untuk video).</p>
            <?php if (session()->getFlashdata('errors.file_dokumen')): ?>
                <p class="text-red-500 text-xs italic mt-1"><?= session()->getFlashdata('errors.file_dokumen') ?></p>
            <?php endif; ?>
        </div>

        <div class="flex items-center justify-between mt-6">
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded-md transition-colors duration-200">
                <i class="fas fa-save mr-2"></i> Perbarui Dokumentasi
            </button>
            <a href="<?= base_url('admin/dokumentasi') ?>" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-md transition-colors duration-200">
                Batal
            </a>
        </div>
    </form>
</div>

<?= $this->endSection() ?>