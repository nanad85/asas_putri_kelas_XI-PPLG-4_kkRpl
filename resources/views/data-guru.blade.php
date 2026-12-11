<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Guru & Mapel - Admin PPLG</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f1f5f9; color: #1e293b; }
        a { text-decoration: none; }

        nav { background-color: #1e3a8a; color: #fff; padding: 14px 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.15); }
        .nav-container { max-width: 1100px; margin: auto; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .brand { display: flex; align-items: center; gap: 12px; font-weight: bold; font-size: 1.1rem; }
        .brand img { width: 38px; height: 38px; object-fit: contain; background: #fff; border-radius: 50%; padding: 2px; }
        .nav-actions { display: flex; align-items: center; gap: 12px; }
        .btn-visitor { background-color: #fbbf24; color: #0f172a; padding: 8px 16px; border-radius: 8px; font-weight: bold; font-size: 0.9rem; }
        .btn-visitor:hover { background-color: #f59e0b; }
        .btn-logout { background-color: #ef4444; color: #fff; border: none; padding: 8px 16px; border-radius: 8px; font-weight: bold; cursor: pointer; font-size: 0.9rem; }
        .btn-logout:hover { background-color: #dc2626; }

        .container { max-width: 1100px; margin: 32px auto; padding: 0 20px; }
        .card { background: #fff; border-radius: 14px; padding: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; margin-bottom: 24px; }
        .card h2 { font-size: 1.25rem; color: #0f172a; margin-bottom: 16px; }

        .form-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; align-items: end; }
        .form-grid-mapel { display: grid; grid-template-columns: 1fr 2fr auto; gap: 14px; align-items: end; }
        .form-group label { display: block; font-size: 0.85rem; font-weight: 600; color: #475569; margin-bottom: 6px; }
        .form-group input, .form-group select { width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; background: #fff; }
        .btn-add { background-color: #1e3a8a; color: #fff; border: none; padding: 11px 20px; border-radius: 8px; font-weight: bold; cursor: pointer; }
        .btn-add:hover { background-color: #172554; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { text-align: left; padding: 12px 14px; border-bottom: 1px solid #e2e8f0; font-size: 0.95rem; }
        th { background-color: #f8fafc; color: #334155; font-weight: 700; }
        tr:hover { background-color: #f8fafc; }
        .aksi-group { display: flex; gap: 8px; align-items: center; }
        .btn-edit { background-color: #fef3c7; color: #b45309; padding: 6px 12px; border-radius: 6px; font-weight: 600; font-size: 0.85rem; }
        .btn-edit:hover { background-color: #fde68a; }
        .btn-del { background-color: #fee2e2; color: #b91c1c; border: none; padding: 6px 12px; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 0.85rem; }
        .btn-del:hover { background-color: #fecaca; }

        @media (max-width: 768px) { .form-grid, .form-grid-mapel { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

    <nav>
        <div class="nav-container">
            <div class="brand">
                <img src="{{ asset('images/Logo_SMK_Negeri_4_Tasikmalaya (4).png') }}" alt="Logo">
                <span>Data Guru & Mapel PPLG</span>
            </div>
            <div class="nav-actions">
                <a href="{{ route('dashboard') }}" class="btn-visitor">&larr; Halaman Pengunjung</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Form Tambah Guru -->
        <div class="card">
            <h2>+ Tambah Data Guru Baru</h2>
            <form action="{{ route('guru.store') }}" method="POST" class="form-grid">
                @csrf
                <div class="form-group">
                    <label>NIP</label>
                    <input type="text" name="nip" placeholder="Masukkan NIP" required>
                </div>
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" placeholder="Masukkan nama guru" required>
                </div>
                <div class="form-group">
                    <label>Mata Pelajaran</label>
                    <input type="text" name="mapel" placeholder="Contoh: Pemrograman Web" required>
                </div>
                <div class="form-group">
                    <label>No. Telepon</label>
                    <input type="text" name="telepon" placeholder="Contoh: 08123456789" required>
                </div>
                <div>
                    <button type="submit" class="btn-add">Simpan Data</button>
                </div>
            </form>
        </div>

        <!-- Tabel Daftar Guru -->
        <div class="card">
            <h2>Daftar Tenaga Pendidik PPLG</h2>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIP</th>
                        <th>Nama Guru</th>
                        <th>Mata Pelajaran</th>
                        <th>No. Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($gurus ?? [] as $index => $guru)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $guru->nip }}</td>
                            <td>{{ $guru->nama }}</td>
                            <td>{{ $guru->mapel }}</td>
                            <td>{{ $guru->telepon }}</td>
                            <td>
                                <div class="aksi-group">
                                    <a href="{{ route('guru.edit', $guru->id) }}" class="btn-edit">Edit</a>
                                    <form action="{{ route('guru.destroy', $guru->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-del">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; color: #64748b; padding: 24px;">Belum ada data guru yang tersimpan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Bagian Kelola Mata Pelajaran -->
        <div class="card">
            <h2>+ Tambah Mata Pelajaran Produktif</h2>
            <form action="{{ route('mapel.store') }}" method="POST" class="form-grid-mapel">
                @csrf
                <div class="form-group">
                    <label>Tingkat / Fase</label>
                    <select name="kelas" required>
                        <option value="Fase E — Kelas X">Fase E — Kelas X</option>
                        <option value="Fase F — Kelas XI">Fase F — Kelas XI</option>
                        <option value="Fase F — Kelas XII">Fase F — Kelas XII</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Nama Mata Pelajaran</label>
                    <input type="text" name="nama" placeholder="Contoh: Pemrograman Framework Laravel" required>
                </div>
                <div>
                    <button type="submit" class="btn-add">Tambah Mapel</button>
                </div>
            </form>

            @php
                $listMapels = session('mapels', [
                    ['kelas' => 'Fase E — Kelas X', 'nama' => 'Algoritma & Pemrograman Dasar'],
                    ['kelas' => 'Fase E — Kelas X', 'nama' => 'Pengenalan HTML, CSS, & Dasar Web'],
                    ['kelas' => 'Fase F — Kelas XI', 'nama' => 'Pemrograman Web Dinamis (PHP & Laravel)'],
                    ['kelas' => 'Fase F — Kelas XI', 'nama' => 'Basis Data (MySQL & SQLite)'],
                    ['kelas' => 'Fase F — Kelas XII', 'nama' => 'Pemrograman Perangkat Bergerak (Android)'],
                    ['kelas' => 'Fase F — Kelas XII', 'nama' => 'Pengembangan Gim (Game Development)'],
                ]);
            @endphp

            <table style="margin-top: 24px;">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Tingkat / Fase</th>
                        <th>Nama Mata Pelajaran</th>
                       <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($listMapels as $idx => $m)
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td>{{ $m['kelas'] }}</td>
                            <td>{{ $m['nama'] }}</td>
                            <td>
    <div class="aksi-group">
        <a href="{{ route('mapel.edit', $idx) }}" class="btn-edit">Edit</a>
        <form action="{{ route('mapel.destroy', $idx) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus mata pelajaran ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-del">Hapus</button>
        </form>
    </div>
</td>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
