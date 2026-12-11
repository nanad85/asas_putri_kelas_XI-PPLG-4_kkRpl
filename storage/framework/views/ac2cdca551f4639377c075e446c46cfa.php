<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Pengunjung - PPLG SMKN 4 TASIKMALAYA</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; scroll-behavior: smooth; }
        body { background-color: #f8fafc; color: #1e293b; line-height: 1.6; }
        a { text-decoration: none; }

        /* Navbar */
        nav { background-color: rgb(30, 62, 148); color: #fff; padding: 14px 24px; position: sticky; top: 0; z-index: 50; box-shadow: 0 2px 8px rgba(0,0,0,0.15); }
        .nav-container { max-width: 1120px; margin: auto; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .brand { display: flex; align-items: center; gap: 12px; font-weight: bold; font-size: 1.1rem; }
        .brand img { width: 42px; height: 42px; object-fit: contain; background: #fff; border-radius: 50%; padding: 3px; }
        .nav-links { display: flex; align-items: center; gap: 18px; font-size: 0.9rem; flex-wrap: wrap; }
        .nav-links a { color: #e2e8f0; transition: 0.2s; }
        .nav-links a:hover { color: #fbbf24; }
        .btn-login { background-color: #fbbf24; color: #0f172a !important; padding: 8px 16px; border-radius: 8px; font-weight: bold; }
        .btn-login:hover { background-color: #f59e0b; }

        /* Hero Section */
        header { background: linear-gradient(135deg, #1e3a8a, #312e81); color: #fff; padding: 60px 24px; }
        .hero-container { max-width: 1120px; margin: auto; display: grid; grid-template-columns: 1fr 1fr; gap: 36px; align-items: center; }
        .badge { background-color: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3); padding: 5px 14px; border-radius: 20px; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; }
        header h1 { font-size: 2.3rem; margin: 16px 0; line-height: 1.2; }
        header p { color: #dbeafe; margin-bottom: 28px; }
        .hero-btns { display: flex; gap: 12px; flex-wrap: wrap; }
        .btn-primary { background-color: #fbbf24; color: #0f172a; padding: 12px 22px; border-radius: 8px; font-weight: bold; }
        .btn-outline { border: 1px solid #fff; color: #fff; padding: 12px 22px; border-radius: 8px; font-weight: 600; }
        .hero-img img { width: 100%; height: 280px; object-fit: cover; border-radius: 16px; border: 4px solid rgba(255,255,255,0.2); box-shadow: 0 10px 25px rgba(0,0,0,0.25); }

/* Section Umum */
        .container { max-width: 1120px; margin: auto; padding: 56px 24px 10px; }
        .section-header { text-align: center; margin-bottom: 32px; }
        .section-header h2 { font-size: 1.75rem; color: #0f172a; margin-bottom: 6px; }
        .section-header p { color: #64748b; font-size: 0.95rem; }

        /* Profil Jurusan */
        .profil-card { background: #fff; border-radius: 16px; padding: 28px; display: flex; gap: 28px; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
        .profil-card img { width: 260px; height: 210px; object-fit: contain; background: #f8fafc; padding: 12px; border-radius: 12px; border: 1px solid #e2e8f0; flex-shrink: 0; }

        .profil-card h3 { font-size: 1.45rem; margin-bottom: 10px; color: #1e3a8a; }
        .profil-card p { color: #475569; margin-bottom: 12px; font-size: 0.95rem; }

        /* Kurikulum & Mapel */
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px; }
        .card { background: #fff; padding: 24px; border-radius: 14px; border: 1px solid #e2e8f0; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
        .tag-kelas { display: inline-block; background: #dbeafe; color: #1e3a8a; font-size: 0.75rem; font-weight: bold; padding: 4px 10px; border-radius: 6px; margin-bottom: 12px; }
        .card h3 { margin-bottom: 10px; font-size: 1.15rem; color: #0f172a; }
        .mapel-list { padding-left: 18px; color: #475569; font-size: 0.9rem; }
        .mapel-list li { margin-bottom: 6px; }

        /* Tabel Guru Produktif */
        .table-box { background: #fff; border-radius: 14px; padding: 24px; border: 1px solid #e2e8f0; box-shadow: 0 2px 8px rgba(0,0,0,0.04); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 13px 16px; border-bottom: 1px solid #e2e8f0; font-size: 0.95rem; }
        th { background-color: #1e3a8a; color: #fff; }
        th:first-child { border-top-left-radius: 8px; }
        th:last-child { border-top-right-radius: 8px; }
        tr:hover { background-color: #f8fafc; }
        .badge-mapel { background-color: #fef3c7; color: #92400e; padding: 4px 10px; border-radius: 6px; font-size: 0.85rem; font-weight: 600; }

        /* Profil Saya */
        .creator-card { background: linear-gradient(135deg, #ffffff, #eff6ff); border: 1px solid #bfdbfe; border-radius: 16px; padding: 32px; display: flex; align-items: center; gap: 28px; box-shadow: 0 4px 12px rgba(30, 58, 138, 0.06); }
        .creator-avatar { width: 110px; height: 110px; border-radius: 50%; object-fit: cover; border: 4px solid #1e3a8a; flex-shrink: 0; }
        .creator-info h3 { font-size: 1.35rem; color: #0f172a; margin-bottom: 4px; }
        .creator-role { color: #1d4ed8; font-weight: 600; font-size: 0.9rem; margin-bottom: 12px; }
        .creator-biodata { display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px 24px; font-size: 0.9rem; color: #334155; }

        /* Footer */
        footer { background-color: #0f172a; color: #94a3b8; text-align: center; padding: 24px; font-size: 0.85rem; margin-top: 64px; }

        @media (max-width: 768px) {
            .hero-container, .grid-3, .creator-biodata { grid-template-columns: 1fr; }
            .profil-card, .creator-card { flex-direction: column; text-align: center; }
            .profil-card img { width: 100%; }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav>
        <div class="nav-container">
            <div class="brand">
                <img src="<?php echo e(asset('images/Logo_SMK_Negeri_4_Tasikmalaya (4).png')); ?>" alt="Logo">
                <span>PPLG SMKN 4 TASIKMALAYA</span>
            </div>
            <div class="nav-links">
                <a href="#beranda">Beranda</a>
                <a href="#profil-jurusan">Profil Jurusan</a>
                <a href="#kurikulum">Kurikulum & Mapel</a>
                <a href="#guru-produktif">Guru Produktif</a>
                <a href="#profil-saya">Profil Saya</a>
                               <?php if(session('is_admin')): ?>
                    <a href="<?php echo e(route('guru.index')); ?>" class="btn-login">Kembali ke Admin</a>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="btn-login">Login Admin</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <header id="beranda">
        <div class="hero-container">
            <div>
                <span class="badge">Portal Informasi Publik</span>
                <h1>Pengembangan Perangkat Lunak & Gim</h1>
                <p>Selamat datang di sistem informasi kompetensi keahlian PPLG SMKN 4 TASIKMALAYA. Temukan profil jurusan, struktur kurikulum, dan daftar guru produktif kami.</p>
                <div class="hero-btns">
                    <a href="#profil-jurusan" class="btn-primary">Jelajahi Jurusan</a>
                    <a href="#guru-produktif" class="btn-outline">Lihat Data Guru</a>
                </div>
            </div>
            <div class="hero-img">
               <img src="<?php echo e(asset('images/images (12).jpg')); ?>" alt="Kegiatan PPLG">
            </div>
        </div>
    </header>

    <!-- 1. Profil Jurusan -->
    <section id="profil-jurusan" class="container">
        <div class="section-header">
            <h2>Profil Jurusan PPLG</h2>
            <p>Kompetensi Keahlian Unggulan Bidang Teknologi Informasi & Pemrograman</p>
        </div>
        <div class="profil-card">
            <img src="<?php echo e(asset('images/rpl.DLuERAsp.jpeg')); ?>" alt="Profil PPLG">
            <div>
                <h3>Mengenal Kompetensi Keahlian PPLG</h3>
                <p>Pengembangan Perangkat Lunak dan Gim (PPLG) di SMKN 4 TASIKMALAYA berfokus pada penguasaan teknologi pembuatan aplikasi web, aplikasi mobile, desktop, hingga pengembangan gim interaktif sesuai standar industri.</p>
                <p><strong>Fasilitas Penunjang:</strong> Laboratorium Komputer Berstandar Industri, Jaringan Internet Kecepatan Tinggi, Ruang Praktik Coding, dan Teaching Factory (TeFa).</p>
            </div>
        </div>
    </section>

    <!-- 2. Kurikulum & Mata Pelajaran -->
    <section id="kurikulum" class="container">
        <div class="section-header">
            <h2>Kurikulum & Mata Pelajaran Produktif</h2>
            <p>Struktur pembelajaran berbasis Kurikulum Merdeka yang disesuaikan dengan kebutuhan dunia kerja</p>
        </div>
        <div class="grid-3">
            <div class="card">
                <span class="tag-kelas">Fase E — Kelas X</span>
                <h3>Dasar-Dasar PPLG</h3>
                <ul class="mapel-list">
                    <li>Algoritma & Pemrograman Dasar</li>
                    <li>Proses Bisnis Pengembangan Perangkat Lunak</li>
                    <li>Pengenalan HTML, CSS, & Dasar Web</li>
                    <li>Profesi & Kewirausahaan Bidang IT</li>
                </ul>
            </div>
            <div class="card">
                <span class="tag-kelas">Fase F — Kelas XI</span>
                <h3>Pengembangan Aplikasi</h3>
                <ul class="mapel-list">
                    <li>Pemrograman Web Dinamis (PHP & Laravel)</li>
                    <li>Basis Data (MySQL & SQLite)</li>
                    <li>Pemrograman Berorientasi Objek (PBO / Java)</li>
                    <li>Desain Antarmuka Pengguna (UI/UX)</li>
                </ul>
            </div>
            <div class="card">
                <span class="tag-kelas">Fase F — Kelas XII</span>
                <h3>Proyek & Spesialisasi</h3>
                <ul class="mapel-list">
                    <li>Pemrograman Perangkat Bergerak (Android)</li>
                    <li>Pengembangan Gim (Game Development)</li>
                    <li>Projek Kreatif dan Kewirausahaan (PKK)</li>
                    <li>Praktik Kerja Lapangan (PKL) Industri</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- 3. Data Guru Produktif -->
    <section id="guru-produktif" class="container">
        <div class="section-header">
            <h2>Data Guru Produktif PPLG</h2>
            <p>Tenaga pendidik profesional pengampu mata pelajaran kejuruan PPLG SMKN 4 TASIKMALAYA</p>
        </div>
        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>NIP</th>
                        <th>Nama Guru Produktif</th>
                        <th>Mata Pelajaran yang Diampu</th>
                        <th>No. Telepon</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $gurus ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($index + 1); ?></td>
                            <td><?php echo e($guru->nip); ?></td>
                            <td><strong><?php echo e($guru->nama); ?></strong></td>
                            <td><span class="badge-mapel"><?php echo e($guru->mapel); ?></span></td>
                            <td><?php echo e($guru->telepon); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" style="text-align: center; color: #64748b; padding: 24px;">
                                Belum ada data guru yang ditambahkan oleh Admin.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- 4. Profil Saya -->
    <section id="profil-saya" class="container">
        <div class="section-header">
            <h2>Profil Saya</h2>
            <p>Informasi pengembang website portal informasi PPLG SMKN 4 TASIKMALAYA</p>
        </div>
        <div class="creator-card">
            <img src="<?php echo e(asset('images/poto.jpg')); ?>" alt="Foto Profil Saya" class="creator-avatar">
            <div class="creator-info">
                <h3>Putri</h3>
                <div class="creator-role">Siswi Kompetensi Keahlian PPLG — SMKN 4 TASIKMALAYA</div>
                <div class="creator-biodata">
                    <div><strong>Sekolah:</strong> SMK Negeri 4 TASIKMALAYA</div>
                    <div><strong>Jurusan:</strong> Pengembangan Perangkat Lunak & Gim</div>
                    <div><strong>Projek:</strong> Sistem Informasi Data Guru & Profil PPLG</div>
                    <div><strong>Teknologi:</strong> Laravel 13, PHP, HTML & CSS</div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        &copy; <?php echo e(date('Y')); ?> Jurusan PPLG - SMKN 4 Tasikmalaya | Dikembangkan oleh Putri.
    </footer>

</body>
</html>
<?php /**PATH C:\laragon\www\projek-Putri-laravel13\resources\views/dashboard.blade.php ENDPATH**/ ?>