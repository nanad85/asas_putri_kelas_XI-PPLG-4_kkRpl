<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mata Pelajaran - Admin PPLG</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f1f5f9; color: #1e293b; }

        nav { background-color: #1e3a8a; color: #fff; padding: 14px 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.15); }
        .nav-container { max-width: 700px; margin: auto; display: flex; justify-content: space-between; align-items: center; }
        .brand { display: flex; align-items: center; gap: 12px; font-weight: bold; font-size: 1.1rem; }
        .brand img { width: 38px; height: 38px; object-fit: contain; background: #fff; border-radius: 50%; padding: 2px; }

        .container { max-width: 700px; margin: 40px auto; padding: 0 20px; }
        .card { background: #fff; border-radius: 14px; padding: 28px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
        .card h2 { font-size: 1.3rem; color: #0f172a; margin-bottom: 20px; }

        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 0.85rem; font-weight: 600; color: #475569; margin-bottom: 6px; }
        .form-group input, .form-group select { width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; background: #fff; }

        .btn-group { display: flex; gap: 12px; margin-top: 22px; }
        .btn-save { background-color: #1e3a8a; color: #fff; border: none; padding: 11px 22px; border-radius: 8px; font-weight: bold; cursor: pointer; font-size: 0.95rem; }
        .btn-save:hover { background-color: #172554; }
        .btn-cancel { background-color: #e2e8f0; color: #334155; text-decoration: none; padding: 11px 22px; border-radius: 8px; font-weight: 600; font-size: 0.95rem; }
        .btn-cancel:hover { background-color: #cbd5e1; }
    </style>
</head>
<body>

    <nav>
        <div class="nav-container">
            <div class="brand">
                <img src="<?php echo e(asset('images/Logo_SMK_Negeri_4_Tasikmalaya (4).png')); ?>" alt="Logo">
                <span>Edit Mata Pelajaran PPLG</span>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card">
            <h2>Perbarui Mata Pelajaran</h2>
            <form action="<?php echo e(route('mapel.update', $index)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="form-group">
                    <label>Tingkat / Fase</label>
                    <select name="kelas" required>
                        <option value="Fase E — Kelas X" <?php echo e($mapel['kelas'] == 'Fase E — Kelas X' ? 'selected' : ''); ?>>Fase E — Kelas X</option>
                        <option value="Fase F — Kelas XI" <?php echo e($mapel['kelas'] == 'Fase F — Kelas XI' ? 'selected' : ''); ?>>Fase F — Kelas XI</option>
                        <option value="Fase F — Kelas XII" <?php echo e($mapel['kelas'] == 'Fase F — Kelas XII' ? 'selected' : ''); ?>>Fase F — Kelas XII</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Nama Mata Pelajaran</label>
                    <input type="text" name="nama" value="<?php echo e($mapel['nama']); ?>" required>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn-save">Simpan Perubahan</button>
                    <a href="<?php echo e(route('guru.index')); ?>" class="btn-cancel">Batal</a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
<?php /**PATH C:\laragon\www\projek-Putri-laravel13\resources\views/edit-mapel.blade.php ENDPATH**/ ?>