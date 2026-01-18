<?= $this->extend('Admin/layout/main') ?>

<?= $this->section('content') ?>
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Tambah Kegiatan Baru</h1>
    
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
        <form action="<?= base_url('admin/kegiatan/save') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="mb-4">
                <label for="judul" class="block text-gray-700 text-sm font-bold mb-2">Judul Kegiatan:</label>
                <input type="text" id="judul" name="judul" value="<?= old('judul') ?>" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline <?= session('errors.judul') ? 'border-red-500' : '' ?>" required>
                <?php if (session('errors.judul')): ?>
                    <p class="text-red-500 text-xs italic mt-1"><?= session('errors.judul') ?></p>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label for="gambar" class="block text-gray-700 text-sm font-bold mb-2">Gambar Utama Kegiatan:</label>
                <input type="file" id="gambar" name="gambar" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline <?= session('errors.gambar') ? 'border-red-500' : '' ?>">
                <p class="text-gray-600 text-xs italic mt-1">Unggah gambar utama untuk kegiatan (JPG, JPEG, PNG, maks 2MB).</p>
                <?php if (session('errors.gambar')): ?>
                    <p class="text-red-500 text-xs italic mt-1"><?= session('errors.gambar') ?></p>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label for="deskripsi" class="block text-gray-700 text-sm font-bold mb-2">Deskripsi Kegiatan:</label>
                <textarea id="deskripsi" name="deskripsi" rows="4" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline <?= session('errors.deskripsi') ? 'border-red-500' : '' ?>"><?= old('deskripsi') ?></textarea>
                <?php if (session('errors.deskripsi')): ?>
                    <p class="text-red-500 text-xs italic mt-1"><?= session('errors.deskripsi') ?></p>
                <?php endif; ?>
            </div>
            
            <div class="mb-4">
                <label for="tanggal" class="block text-gray-700 text-sm font-bold mb-2">Tanggal:</label>
                <input type="date" id="tanggal" name="tanggal" value="<?= old('tanggal') ?>" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline <?= session('errors.tanggal') ? 'border-red-500' : '' ?>" required>
                <?php if (session('errors.tanggal')): ?>
                    <p class="text-red-500 text-xs italic mt-1"><?= session('errors.tanggal') ?></p>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label for="waktu" class="block text-gray-700 text-sm font-bold mb-2">Waktu Kegiatan (Contoh: 09:00 - 12:00 WIB):</label>
                <input type="text" id="waktu" name="waktu" value="<?= old('waktu') ?>" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline <?= session('errors.waktu') ? 'border-red-500' : '' ?>">
                <?php if (session('errors.waktu')): ?>
                    <p class="text-red-500 text-xs italic mt-1"><?= session('errors.waktu') ?></p>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label for="lokasi" class="block text-gray-700 text-sm font-bold mb-2">Lokasi:</label>
                <input type="text" id="lokasi" name="lokasi" value="<?= old('lokasi') ?>" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline <?= session('errors.lokasi') ? 'border-red-500' : '' ?>">
                <?php if (session('errors.lokasi')): ?>
                    <p class="text-red-500 text-xs italic mt-1"><?= session('errors.lokasi') ?></p>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label for="map_link" class="block text-gray-700 text-sm font-bold mb-2">Link Google Maps (Opsional):</label>
                <input type="text" id="map_link" name="map_link" value="<?= old('map_link') ?>" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline <?= session('errors.map_link') ? 'border-red-500' : '' ?>">
                <p class="text-gray-600 text-xs italic mt-1">Sertakan URL lengkap link Google Maps lokasi kegiatan.</p>
                <?php if (session('errors.map_link')): ?>
                    <p class="text-red-500 text-xs italic mt-1"><?= session('errors.map_link') ?></p>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label for="manfaat" class="block text-gray-700 text-sm font-bold mb-2">Manfaat Kegiatan (Pisahkan dengan baris baru):</label>
                <textarea id="manfaat" name="manfaat" rows="4" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline <?= session('errors.manfaat') ? 'border-red-500' : '' ?>"><?= old('manfaat') ?></textarea>
                <p class="text-gray-600 text-xs italic mt-1">Masukkan setiap manfaat dalam baris baru.</p>
                <?php if (session('errors.manfaat')): ?>
                    <p class="text-red-500 text-xs italic mt-1"><?= session('errors.manfaat') ?></p>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label for="persyaratan" class="block text-gray-700 text-sm font-bold mb-2">Persyaratan Relawan (Pisahkan dengan baris baru):</label>
                <textarea id="persyaratan" name="persyaratan" rows="4" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline <?= session('errors.persyaratan') ? 'border-red-500' : '' ?>"><?= old('persyaratan') ?></textarea>
                <p class="text-gray-600 text-xs italic mt-1">Masukkan setiap persyaratan dalam baris baru.</p>
                <?php if (session('errors.persyaratan')): ?>
                    <p class="text-red-500 text-xs italic mt-1"><?= session('errors.persyaratan') ?></p>
                <?php endif; ?>
            </div>

            <div class="mb-4">
                <label for="jumlah_relawan" class="block text-gray-700 text-sm font-bold mb-2">Jumlah Relawan Dibutuhkan:</label>
                <input type="number" id="jumlah_relawan" name="jumlah_relawan" value="<?= old('jumlah_relawan') ?>" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline <?= session('errors.jumlah_relawan') ? 'border-red-500' : '' ?>">
                <?php if (session('errors.jumlah_relawan')): ?>
                    <p class="text-red-500 text-xs italic mt-1"><?= session('errors.jumlah_relawan') ?></p>
                <?php endif; ?>
            </div>
            <div class="mb-4">
                <label for="kebutuhan_logistik" class="block text-gray-700 text-sm font-bold mb-2">Kebutuhan Logistik:</label>
                <textarea id="kebutuhan_logistik" name="kebutuhan_logistik" rows="3" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline <?= session('errors.kebutuhan_logistik') ? 'border-red-500' : '' ?>"><?= old('kebutuhan_logistik') ?></textarea>
                <?php if (session('errors.kebutuhan_logistik')): ?>
                    <p class="text-red-500 text-xs italic mt-1"><?= session('errors.kebutuhan_logistik') ?></p>
                <?php endif; ?>
            </div>
            <div class="mb-4">
                <label for="status" class="block text-gray-700 text-sm font-bold mb-2">Status:</label>
                <select id="status" name="status" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline <?= session('errors.status') ? 'border-red-500' : '' ?>">
                    <option value="terjadwal" <?= (old('status') == 'terjadwal') ? 'selected' : '' ?>>Terjadwal</option>
                    <option value="berlangsung" <?= (old('status') == 'berlangsung') ? 'selected' : '' ?>>Berlangsung</option>
                    <option value="selesai" <?= (old('status') == 'selesai') ? 'selected' : '' ?>>Selesai</option>
                </select>
                <?php if (session('errors.status')): ?>
                    <p class="text-red-500 text-xs italic mt-1"><?= session('errors.status') ?></p>
                <?php endif; ?>
            </div>

            <hr class="my-6 border-gray-300">
            <h2 class="text-xl font-semibold mb-4 text-gray-800">Unggah Media Tambahan (Foto/Video) untuk Dokumentasi</h2>
            <div class="mb-4">
                <label for="media_file" class="block text-gray-700 text-sm font-bold mb-2">Pilih File Media:</label>
                <input type="file" id="media_file" name="media_file" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline <?= session('errors.media_file') ? 'border-red-500' : '' ?>">
                <p class="text-gray-600 text-xs italic mt-1">Ukuran maksimal 10MB. Format: JPG, JPEG, PNG (untuk foto); MP4, MOV (untuk video).</p>
                <?php if (session('errors.media_file')): ?>
                    <p class="text-red-500 text-xs italic mt-1"><?= session('errors.media_file') ?></p>
                <?php endif; ?>
            </div>
            <div class="mb-4">
                <label for="media_jenis" class="block text-gray-700 text-sm font-bold mb-2">Jenis Media:</label>
                <select id="media_jenis" name="media_jenis" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline <?= session('errors.media_jenis') ? 'border-red-500' : '' ?>">
                    <option value="">Pilih Jenis Media</option>
                    <option value="foto" <?= (old('media_jenis') == 'foto') ? 'selected' : '' ?>>Foto</option>
                    <option value="video" <?= (old('media_jenis') == 'video') ? 'selected' : '' ?>>Video</option>
                </select>
                <?php if (session('errors.media_jenis')): ?>
                    <p class="text-red-500 text-xs italic mt-1"><?= session('errors.media_jenis') ?></p>
                <?php endif; ?>
            </div>
            <div class="mb-4">
                <label for="media_deskripsi" class="block text-gray-700 text-sm font-bold mb-2">Deskripsi Media (Opsional):</label>
                <textarea id="media_deskripsi" name="media_deskripsi" rows="2" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline <?= session('errors.media_deskripsi') ? 'border-red-500' : '' ?>"><?= old('media_deskripsi') ?></textarea>
                <?php if (session('errors.media_deskripsi')): ?>
                    <p class="text-red-500 text-xs italic mt-1"><?= session('errors.media_deskripsi') ?></p>
                <?php endif; ?>
            </div>

            <div class="flex items-center justify-between mt-6">
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded-md transition-colors duration-200">
                    <i class="fas fa-save mr-2"></i> Simpan Kegiatan
                </button>
                <a href="<?= base_url('admin/kegiatan') ?>" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-md transition-colors duration-200">
                    Batal
                </a>
            </div>
        </form>
    </div>
<?= $this->endSection() ?>