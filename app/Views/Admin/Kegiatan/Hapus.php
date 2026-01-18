<?= $this->extend('Admin/layout/main') ?>

<?= $this->section('content') ?>
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Hapus Kegiatan</h1>
    
    <div class="bg-red-50 p-6 rounded-lg border border-red-200 text-red-800">
        <p class="mb-4">Anda yakin ingin menghapus kegiatan "<strong><?= $kegiatan['nama_kegiatan'] ?? 'Nama Kegiatan' ?></strong>"? Tindakan ini tidak dapat dibatalkan.</p>
        
        <div class="flex items-center justify-start space-x-4">
            <form action="<?= base_url('admin/kegiatan/delete/' . ($kegiatan['id'] ?? '')) ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="DELETE"> <!-- Untuk metode DELETE di CodeIgniter -->
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-md transition-colors duration-200">
                    <i class="fas fa-trash-alt mr-2"></i> Ya, Hapus
                </button>
            </form>
            <a href="<?= base_url('admin/kegiatan') ?>" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-md transition-colors duration-200">
                Batal
            </a>
        </div>
    </div>
<?= $this->endSection() ?>
