<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('css/DashboardAdmin.css') ?>">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6; /* Warna latar belakang yang konsisten */
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">Login Admin</h2>
        <form action="<?= base_url('admin/login') ?>" method="post">
            <?= csrf_field() ?> <!-- Penting untuk perlindungan CSRF -->
            <div class="mb-4">
                <label for="username" class="block text-gray-700 text-sm font-bold mb-2">Username:</label>
                <!-- Input untuk username. Nilai lama akan diisi jika ada kesalahan validasi. -->
                <input type="text" id="username" name="username" value="<?= old('username') ?>" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
            </div>
            <div class="mb-6">
                <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Password:</label>
                <!-- Input untuk password. -->
                <input type="password" id="password" name="password" class="shadow appearance-none border rounded-md w-full py-2 px-3 text-gray-700 mb-3 leading-tight focus:outline-none focus:shadow-outline" required>
            </div>
            <div class="flex items-center justify-between">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-md focus:outline-none focus:shadow-outline transition-colors duration-200 w-full">
                    Login
                </button>
            </div>
            <!-- Menampilkan pesan error validasi (jika ada) -->
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="text-red-500 text-xs italic mt-4 text-center">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <p><?= esc($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <!-- Menampilkan pesan error umum (misal: username/password salah) -->
            <?php if (session()->getFlashdata('error')): ?>
                <p class="text-red-500 text-xs italic mt-4 text-center"><?= session()->getFlashdata('error') ?></p>
            <?php endif; ?>
        </form>
    </div>
</body>
</html>
