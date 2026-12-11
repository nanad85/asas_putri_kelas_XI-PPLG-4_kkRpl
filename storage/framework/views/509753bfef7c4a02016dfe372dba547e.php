<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - PPLG SMKN 4 Tasikmalaya</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e3a8a, #312e81);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            background: #ffffff;
            width: 100%;
            max-width: 400px;
            border-radius: 16px;
            padding: 36px 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
        }
        .logo-box {
            text-align: center;
            margin-bottom: 24px;
        }
        .logo-box img {
            width: 72px;
            height: 72px;
            object-fit: contain;
            margin-bottom: 12px;
        }
        .logo-box h2 {
            font-size: 1.4rem;
            color: #0f172a;
        }
        .logo-box p {
            font-size: 0.85rem;
            color: #64748b;
            margin-top: 4px;
        }
        .form-group {
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }
        .form-group input {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.95rem;
            outline: none;
            transition: 0.2s;
        }
        .form-group input:focus {
            border-color: #1e3a8a;
            box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.15);
        }
        .btn-submit {
            width: 100%;
            background-color: #1e3a8a;
            color: #ffffff;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
            margin-top: 6px;
        }
        .btn-submit:hover {
            background-color: #172554;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            font-size: 0.85rem;
            color: #475569;
            text-decoration: none;
        }
        .back-link:hover {
            color: #1e3a8a;
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="logo-box">
            <img src="<?php echo e(asset('images/Logo_SMK_Negeri_4_Tasikmalaya (4).png')); ?>" alt="Logo SMKN 4 TASIKMALAYA">
            <h2>Login Administrator</h2>
            <p>Sistem Informasi PPLG SMKN 4 TASIKMALAYA</p>
        </div>
        <?php if(session('error')): ?>
            <div style="background: #fee2e2; color: #b91c1c; padding: 10px; border-radius: 8px; margin-bottom: 16px; font-size: 0.85rem; text-align: center;">
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('login.proses')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label for="username">Username / Email</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username admin" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn-submit">Masuk ke Data Guru</button>
        </form>

        <a href="<?php echo e(route('dashboard')); ?>" class="back-link">&larr; Kembali ke Halaman Pengunjung</a>
    </div>

</body>
</html>
<?php /**PATH C:\laragon\www\projek-Putri-laravel13\resources\views/login.blade.php ENDPATH**/ ?>