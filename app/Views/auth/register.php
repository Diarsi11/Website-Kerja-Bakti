<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <link rel="stylesheet" href="<?= base_url('css/home.css') ?>">
    
    <style>
        /* Gaya spesifik untuk halaman login/register - COPY DARI FILE LOGIN.PHP */
        body {
            background-color: var(--light-color); /* Latar belakang abu-abu muda */
        }
        .auth-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 2rem 1rem;
            box-sizing: border-box;
        }
        .auth-card {
            background-color: var(--white-color);
            padding: 3rem;
            border-radius: 15px;
            box-shadow: var(--shadow-medium);
            width: 100%;
            max-width: 500px; /* Lebih lebar sedikit dari login */
            text-align: center;
        }
        .auth-card h2 {
            font-size: 2.2rem;
            color: var(--primary-color);
            margin-bottom: 2rem;
            font-weight: 700;
        }
        .form-group {
            margin-bottom: 1.5rem;
            text-align: left;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #333;
        }
        .form-control {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
            box-sizing: border-box;
        }
        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(var(--primary-rgb), 0.25);
        }
        .btn-submit {
            background-color: var(--primary-color);
            color: var(--white-color);
            padding: 0.9rem 2rem;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            width: 100%;
            margin-top: 1rem;
        }
        .btn-submit:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
        }
        .text-center {
            text-align: center;
        }
        .mt-3 { margin-top: 1rem; }
        .mt-4 { margin-top: 1.5rem; }
        .mb-3 { margin-bottom: 1rem; }

        .alert {
            padding: 0.75rem 1.25rem;
            margin-bottom: 1rem;
            border: 1px solid transparent;
            border-radius: 0.25rem;
            font-size: 0.95rem;
        }
        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }
        .alert-danger {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }
        .alert-error { /* Alias for alert-danger */
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }
        .text-danger {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.25rem;
            display: block;
        }
        .link-text {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
        }
        .link-text:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="auth-container">
    <div class="auth-card">
        <h2>Daftar Akun AksiSukaMaju</h2>
        
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>
        
        <?= form_open('register') ?>
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" class="form-control" value="<?= old('nama') ?>" required>
                <?php if ($validation->hasError('nama')): ?>
                    <span class="text-danger"><?= $validation->getError('nama') ?></span>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="<?= old('email') ?>" required>
                <?php if ($validation->hasError('email')): ?>
                    <span class="text-danger"><?= $validation->getError('email') ?></span>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="no_hp">No. HP (Opsional)</label>
                <input type="text" name="no_hp" id="no_hp" class="form-control" value="<?= old('no_hp') ?>">
                <?php if ($validation->hasError('no_hp')): ?>
                    <span class="text-danger"><?= $validation->getError('no_hp') ?></span>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="alamat">Alamat (Opsional)</label>
                <textarea name="alamat" id="alamat" class="form-control" rows="3"><?= old('alamat') ?></textarea>
                <?php if ($validation->hasError('alamat')): ?>
                    <span class="text-danger"><?= $validation->getError('alamat') ?></span>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
                <?php if ($validation->hasError('password')): ?>
                    <span class="text-danger"><?= $validation->getError('password') ?></span>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="pass_confirm">Konfirmasi Password</label>
                <input type="password" name="pass_confirm" id="pass_confirm" class="form-control" required>
                <?php if ($validation->hasError('pass_confirm')): ?>
                    <span class="text-danger"><?= $validation->getError('pass_confirm') ?></span>
                <?php endif; ?>
            </div>
            <button type="submit" class="btn-submit">Daftar</button>
        <?= form_close() ?>

        <p class="mt-4">Sudah punya akun? <a href="<?= base_url('login') ?>" class="link-text">Login di sini</a></p>
    </div>
</div>

</body>
</html>