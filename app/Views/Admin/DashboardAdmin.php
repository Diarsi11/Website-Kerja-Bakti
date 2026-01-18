<?= $this->extend('Admin/layout/main') ?>

<?= $this->section('content') ?>
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Selamat Datang, Admin!</h1>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
        <div class="bg-blue-500 text-white p-5 rounded-lg shadow-md flex items-center justify-between">
            <div>
                <div class="text-3xl font-bold"><?= esc($totalKegiatan) ?></div>
                <div class="text-sm">Total Kegiatan</div>
            </div>
            <i class="fas fa-calendar-alt text-4xl opacity-75"></i>
        </div>
        <div class="bg-green-500 text-white p-5 rounded-lg shadow-md flex items-center justify-between">
            <div>
                <div class="text-3xl font-bold">Rp <?= number_format($totalDonasi, 0, ',', '.') ?></div>
                <div class="text-sm">Total Donasi</div>
            </div>
            <i class="fas fa-hand-holding-usd text-4xl opacity-75"></i>
        </div>
        <div class="bg-purple-500 text-white p-5 rounded-lg shadow-md flex items-center justify-between">
            <div>
                <div class="text-3xl font-bold"><?= esc($totalPengguna) ?></div>
                <div class="text-sm">Total Pengguna</div>
            </div>
            <i class="fas fa-users text-4xl opacity-75"></i>
        </div>
    </div>

    <div class="bg-gray-50 p-6 rounded-lg border border-gray-200 mt-6">
        <h2 class="text-xl font-semibold mb-4 text-gray-800">Pendaftaran Relawan Menunggu Konfirmasi</h2>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline"><?= session()->getFlashdata('success') ?></span>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline"><?= session()->getFlashdata('error') ?></span>
            </div>
        <?php endif; ?>

        <?php if (empty($pendingRelawanRegistrations)): ?>
            <p class="text-gray-600 text-center">Tidak ada pendaftaran relawan yang menunggu konfirmasi saat ini.</p>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-200 rounded-lg shadow-sm">
                    <thead>
                        <tr class="bg-gray-100 text-gray-600 uppercase text-sm leading-normal">
                            <th class="py-3 px-6 text-left">#</th>
                            <th class="py-3 px-6 text-left">Nama Relawan</th>
                            <th class="py-3 px-6 text-left">Kegiatan</th>
                            <th class="py-3 px-6 text-left">Pesan</th>
                            <th class="py-3 px-6 text-center">Status</th>
                            <th class="py-3 px-6 text-center">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700 text-sm font-light">
                        <?php $i = 1; ?>
                        <?php foreach ($pendingRelawanRegistrations as $reg): ?>
                            <tr class="border-b border-gray-200 hover:bg-gray-50">
                                <td class="py-3 px-6 text-left whitespace-nowrap"><?= $i++ ?></td>
                                <td class="py-3 px-6 text-left"><?= esc($reg['user_name'] ?? 'N/A') ?></td> <td class="py-3 px-6 text-left"><?= esc($reg['kegiatan_judul'] ?? 'N/A') ?></td> <td class="py-3 px-6 text-left max-w-xs overflow-hidden text-ellipsis"><?= esc($reg['pesan_relawan']) ?></td>
                                <td class="py-3 px-6 text-center">
                                    <span class="py-1 px-3 rounded-full text-xs font-medium 
                                        <?php 
                                            // Menyesuaikan warna berdasarkan status
                                            if ($reg['status'] == 'menunggu konfirmasi') echo 'bg-yellow-200 text-yellow-800';
                                            elseif ($reg['status'] == 'diterima') echo 'bg-green-200 text-green-800';
                                            elseif ($reg['status'] == 'ditolak') echo 'bg-red-200 text-red-800';
                                            else echo 'bg-gray-200 text-gray-800'; // Untuk status lainnya
                                        ?>">
                                        <?= esc(ucwords(str_replace('_', ' ', $reg['status']))) ?>
                                    </span>
                                </td>
                                <td class="py-3 px-6 text-center">
                                    <div class="flex item-center justify-center space-x-2">
                                        <?php if ($reg['status'] == 'menunggu konfirmasi'): ?>
                                            <form action="<?= base_url('admin/relawan/approve/' . esc($reg['id'])) ?>" method="post" onsubmit="return confirm('Anda yakin ingin MENERIMA pendaftaran ini?');">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="_method" value="PUT"> <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-1 px-3 rounded text-xs">Terima</button>
                                            </form>
                                            <form action="<?= base_url('admin/relawan/reject/' . esc($reg['id'])) ?>" method="post" onsubmit="return confirm('Anda yakin ingin MENOLAK pendaftaran ini?');">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="_method" value="PUT"> <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-1 px-3 rounded text-xs">Tolak</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
    <div class="bg-gray-50 p-6 rounded-lg border border-gray-200 mt-6">
        <h2 class="text-xl font-semibold mb-4 text-gray-800">Informasi Lainnya</h2>
        <p class="text-gray-600">Bagian ini dapat diisi dengan informasi cepat atau ringkasan penting lainnya.</p>
        <ul class="list-disc list-inside mt-4 text-gray-700">
            <li>Item informasi 1</li>
            <li>Item informasi 2</li>
            <li>Item informasi 3</li>
        </ul>
    </div>
<?= $this->endSection() ?>