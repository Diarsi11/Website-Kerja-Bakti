<?= $this->extend('Admin/layout/main') ?>

<?= $this->section('content') ?>
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Unggah Dokumentasi Baru</h1>
    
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
        <form action="<?= base_url('admin/dokumentasi/upload_process') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="mb-4">
                <label for="kegiatan_id" class="block text-gray-700 text-sm font-bold mb-2">Kegiatan :</label>
                <select id="kegiatan_id" name="kegiatan_id" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    <option value="">Pilih Kegiatan (Opsional)</option> <?php if (!empty($kegiatan_list)): ?>
                        <?php foreach ($kegiatan_list as $kegiatan): ?>
                            <option value="<?= $kegiatan['id'] ?>" <?= (old('kegiatan_id') == $kegiatan['id']) ? 'selected' : '' ?>>
                                <?= esc($kegiatan['judul']) ?> </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
                <p class="text-gray-600 text-xs italic mt-1">Isi jika dokumentasi ini terkait dengan kegiatan tertentu.</p>
            </div>
            <div class="mb-4">
                <label for="deskripsi" class="block text-gray-700 text-sm font-bold mb-2">Deskripsi:</label>
                <textarea id="deskripsi" name="deskripsi" rows="3" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"><?= old('deskripsi') ?></textarea>
            </div>
            <div class="mb-4">
                <label for="jenis" class="block text-gray-700 text-sm font-bold mb-2">Jenis Dokumentasi:</label>
                <select id="jenis" name="jenis" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                    <option value="">Pilih Jenis</option>
                    <option value="foto" <?= (old('jenis') == 'foto') ? 'selected' : '' ?>>Foto</option>
                    <option value="video" <?= (old('jenis') == 'video') ? 'selected' : '' ?>>Video</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="file_dokumen" class="block text-gray-700 text-sm font-bold mb-2">Pilih File (Gambar/Video):</label>
                <input type="file" id="file_dokumen" name="file_dokumen" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                <p class="text-gray-600 text-xs italic mt-1">Ukuran maksimal 5MB. Format: JPG, JPEG, PNG (untuk foto); MP4, MOV (untuk video).</p>
            </div>
            <div class="flex items-center justify-between">
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded-md transition-colors duration-200">
                    <i class="fas fa-upload mr-2"></i> Unggah Dokumen
                </button>
                <a href="<?= base_url('admin/dokumentasi') ?>" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-md transition-colors duration-200">
                    Batal
                </a>
            </div>
        </form>
    </div>
<?= $this->endSection() ?>