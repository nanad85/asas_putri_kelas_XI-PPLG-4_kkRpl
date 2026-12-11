<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\GuruController;
use App\Models\Guru;

$defaultMapels = [
    ['kelas' => 'Fase E — Kelas X', 'nama' => 'Algoritma & Pemrograman Dasar'],
    ['kelas' => 'Fase E — Kelas X', 'nama' => 'Pengenalan HTML, CSS, & Dasar Web'],
    ['kelas' => 'Fase F — Kelas XI', 'nama' => 'Pemrograman Web Dinamis (PHP & Laravel)'],
    ['kelas' => 'Fase F — Kelas XI', 'nama' => 'Basis Data (MySQL & SQLite)'],
    ['kelas' => 'Fase F — Kelas XII', 'nama' => 'Pemrograman Perangkat Bergerak (Android)'],
    ['kelas' => 'Fase F — Kelas XII', 'nama' => 'Pengembangan Gim (Game Development)'],
];

// Halaman Utama & Dashboard Pengunjung
Route::get('/', function () use ($defaultMapels) {
    $gurus = Guru::all();
    $mapels = session('mapels', $defaultMapels);
    return view('dashboard', compact('gurus', 'mapels'));
})->name('home');

Route::get('/dashboard', function () use ($defaultMapels) {
    $gurus = Guru::all();
    $mapels = session('mapels', $defaultMapels);
    return view('dashboard', compact('gurus', 'mapels'));
})->name('dashboard');

// Rute Tentang Jurusan
Route::get('/about', function () {
    return view('about');
})->name('about');

// Rute Login Admin
Route::get('/login', function () {
    if (session('is_admin')) {
        return redirect()->route('guru.index');
    }
    return view('login');
})->name('login');

Route::post('/login', function (Request $request) {
    if ($request->username === 'admin@smkn4tsm.id' && $request->password === 'pplg123') {
        session(['is_admin' => true]);
        return redirect()->route('guru.index');
    }

    return back()->with('error', 'Email atau Password salah!');
})->name('login.proses');

// Rute Data Guru (Admin)
Route::get('/data-guru', [GuruController::class, 'index'])->name('guru.index');
Route::post('/guru', [GuruController::class, 'store'])->name('guru.store');
Route::get('/guru/{id}/edit', [GuruController::class, 'edit'])->name('guru.edit');
Route::put('/guru/{id}', [GuruController::class, 'update'])->name('guru.update');
Route::delete('/guru/{id}', [GuruController::class, 'destroy'])->name('guru.destroy');

// Rute Tambah, Edit, Update & Hapus Mata Pelajaran (Admin)
Route::post('/mapel', function (Request $request) use ($defaultMapels) {
    $mapels = session('mapels', $defaultMapels);
    $mapels[] = [
        'kelas' => $request->kelas,
        'nama'  => $request->nama,
    ];
    session(['mapels' => $mapels]);
    return redirect()->route('guru.index');
})->name('mapel.store');

Route::get('/mapel/{index}/edit', function ($index) use ($defaultMapels) {
    $mapels = session('mapels', $defaultMapels);
    $mapel = $mapels[$index];
    return view('edit-mapel', compact('mapel', 'index'));
})->name('mapel.edit');

Route::put('/mapel/{index}', function (Request $request, $index) use ($defaultMapels) {
    $mapels = session('mapels', $defaultMapels);
    $mapels[$index] = [
        'kelas' => $request->kelas,
        'nama'  => $request->nama,
    ];
    session(['mapels' => $mapels]);
    return redirect()->route('guru.index');
})->name('mapel.update');

Route::delete('/mapel/{index}', function ($index) use ($defaultMapels) {
    $mapels = session('mapels', $defaultMapels);
    unset($mapels[$index]);
    session(['mapels' => array_values($mapels)]);
    return redirect()->route('guru.index');
})->name('mapel.destroy');

// Rute Logout
Route::post('/logout', function () {
    session()->forget('is_admin');
    return redirect()->route('dashboard');
})->name('logout');
