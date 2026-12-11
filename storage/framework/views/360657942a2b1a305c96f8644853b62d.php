<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Jurusan - PPLG SMKN 4 Tasikmalaya</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f8fafc; color: #1e293b; line-height: 1.6; }
        a { text-decoration: none; }

        /* Navbar */
        nav { background-color: #1e3a8a; color: #fff; padding: 14px 24px; position: sticky; top: 0; z-index: 50; box-shadow: 0 2px 8px rgba(0,0,0,0.15); }
        .nav-container { max-width: 1100px; margin: auto; display: flex; justify-content: space-between; align-items: center; }
        .brand { display: flex; align-items: center; gap: 12px; font-weight: bold; font-size: 1.15rem; }
        .brand img { width: 42px; height: 42px; object-fit: contain; background: #fff; border-radius: 50%; padding: 3px; }
        .nav-links { display: flex; align-items: center; gap: 22px; font-size: 0.95rem; }
        .nav-links a { color: #e2e8f0; transition: 0.2s; }
        .nav-links a:hover { color: #ffffff; }
        .btn-login { background-color: #fbbf24; color: #0f172a !important; padding: 8px 18px; border-radius: 8px; font-weight: bold; }

        /* Header */
        header { background: linear-gradient(135deg, #1e3a8a, #312e81); color: #fff; padding: 48px 24px; text-align: center; }
        header h1 { font-size: 2.2rem; margin-bottom: 10px; }
        header p { color: #dbeafe; max-width: 650px; margin: auto; }

        /* Konten */
        .container { max-width: 1000px; margin: auto; padding: 48px 24px; }
        .box { background: #fff; border-radius: 16px; padding: 32px; border: 1px solid #e2e8f0; box-shadow: 0 2px 10px rgba(0,0,0,0.04); margin-bottom: 28px; }
        .box h2 { color: #1e3a8a; font-size: 1.4rem; margin-bottom: 14px; border-bottom: 2px solid #f1f5f9; padding-bottom: 8px; }
        .box p { color: #475569; margin-bottom: 12px; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
        ul { padding-left: 20px; color: #475569; }
        ul li { margin-bottom: 8px; }

        /* Footer */
        footer { background-color: #0f172a; color: #94a3b8; text-align: center; padding: 24px; font-size: 0.85rem; margin-top: 40px; }

        @media (max-width: 768px) { .grid-2 { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

    <nav>
        <div class="nav-container">
            <div class="brand">
                <img src="<?php echo e(asset('images/Logo_SMK_Negeri_4_Tasikmalaya (4).png')); ?>" alt="Logo">
                <span>PPLG SMKN 4 Tasikmalaya</span>
            </div>
            <div class="nav-links">
                <a href="<?php echo e(route('dashboard')); ?>">Beranda</a>
                <a href="<?php echo e(route('about')); ?>" style="color: #fbbf24; font-weight: bold;">Tentang Jurusan</a>
                <a href="<?php echo e(route('login')); ?>" class="btn-login">Login Admin</a>
            </div>
        </div>
    </nav>

    <header>
        <h1>Profil Kompetensi Keahlian PPLG</h1>
        <p>Pengembangan Perangkat Lunak dan Gim — SMK Negeri 4 Tasikmalaya</p>
    </header>

    <div class="container">
        <div class="box">
            <h2>Sejarah & Gambaran Umum</h2>
            <p>Kompetensi Keahlian Pengembangan Perangkat Lunak dan Gim (PPLG), yang sebelumnya dikenal sebagai Rekayasa Perangkat Lunak (RPL), merupakan salah satu jurusan unggulan di SMK Negeri 4 Tasikmalaya yang berfokus pada penguasaan teknologi informasi dan pemrograman komputer.</p>
            <p>Lulusan PPLG dipersiapkan untuk menjadi tenaga kerja profesional di bidang rekayasa perangkat lunak, wirausahawan digital (*technopreneur*), maupun melanjutkan pendidikan ke jenjang perguruan tinggi.</p>
        </div>

        <div class="grid-2">
            <div class="box">
                <h2>Visi Jurusan</h2>
                <p>Menghasilkan lulusan di bidang pengembangan perangkat lunak dan gim yang unggul, berkarakter, inovatif, serta mampu bersaing di tingkat nasional maupun global.</p>
            </div>
            <div class="box">
                <h2>Prospek Karier Lulusan</h2>
                <ul>
                    <li>Full-Stack Web Developer</li>
                    <li>Mobile Application Developer (Android/iOS)</li>
                    <li>Game Developer & UI/UX Designer</li>
                    <li>Database Administrator & System Analyst</li>
                </ul>
            </div>
        </div>
    </div>

    <footer>
        &copy; <?php echo e(date('Y')); ?> Jurusan PPLG - SMKN 4 Tasikmalaya. Hak Cipta Dilindungi.
    </footer>

</body>
</html>
<?php /**PATH C:\laragon\www\projek-Putri-laravel13\resources\views/about.blade.php ENDPATH**/ ?>