@extends('app')

@section('content')
<style>
    .dash-wrapper {
        animation: fadeInDash 0.45s ease-out;
    }

    @keyframes fadeInDash {
        from { opacity: 0; transform: translateY(8px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .dash-header {
        margin-bottom: 24px;
    }

    .dash-header h1 {
        font-size: 26px;
        font-weight: 700;
        color: #111827;
        margin-bottom: 4px;
    }

    .dash-header p {
        font-size: 14px;
        color: #6b7280;
    }

    /* GRID 3 KARTU STATISTIK (TATA LETAK TETAP) */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 24px;
    }

    .stat-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 22px 24px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 22px rgba(13, 74, 58, 0.08);
    }

    /* Garis Warna Atas Kartu */
    .stat-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
    }

    .stat-card.teal::before { background: linear-gradient(90deg, #0d4a3a, #10b981); }
    .stat-card.blue::before { background: linear-gradient(90deg, #1d4ed8, #3b82f6); }
    .stat-card.amber::before { background: linear-gradient(90deg, #d97706, #f59e0b); }

    .stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .stat-title {
        font-size: 13px;
        font-weight: 600;
        color: #6b7280;
    }

    .stat-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .stat-card.teal .stat-icon { background: #ecfdf5; color: #0d4a3a; }
    .stat-card.blue .stat-icon { background: #eff6ff; color: #1d4ed8; }
    .stat-card.amber .stat-icon { background: #fffbeb; color: #d97706; }

    .stat-number {
        font-size: 32px;
        font-weight: 700;
        color: #111827;
        line-height: 1.1;
        margin-bottom: 8px;
    }

    .stat-desc {
        font-size: 12.5px;
        color: #6b7280;
    }

    .stat-card.blue .stat-desc {
        color: #0284c7;
        font-weight: 500;
    }

    /* KARTU INFORMASI BAWAH (TATA LETAK TETAP) */
    .info-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 24px 26px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
        transition: border-color 0.2s ease;
    }

    .info-card:hover {
        border-color: #cbd5e1;
    }

    .info-card-left {
        display: flex;
        gap: 16px;
        align-items: flex-start;
    }

    .info-badge-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: #ecfdf5;
        color: #0d4a3a;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .info-card h3 {
        font-size: 16px;
        font-weight: 700;
        color: #111827;
        margin-bottom: 4px;
    }

    .info-subtitle-teal {
        font-size: 13.5px;
        font-weight: 600;
        color: #0d4a3a;
        margin-bottom: 8px;
    }

    .info-text {
        font-size: 13.5px;
        color: #4b5563;
        line-height: 1.6;
    }

    .btn-quick {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background-color: #0d4a3a;
        color: #ffffff;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        padding: 10px 16px;
        border-radius: 8px;
        white-space: nowrap;
        align-self: center;
        transition: background-color 0.2s, transform 0.15s;
    }

    .btn-quick:hover {
        background-color: #09362a;
        transform: translateY(-1px);
    }

    .auth-status {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 13.5px;
        color: #374151;
        margin-bottom: 6px;
    }

    .auth-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #ecfdf5;
        color: #0d4a3a;
        font-weight: 600;
        font-size: 12.5px;
        padding: 3px 10px;
        border-radius: 999px;
        border: 1px solid #a7f3d0;
    }

    .dot-live {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background-color: #10b981;
        animation: pulseLive 1.8s infinite;
    }

    @keyframes pulseLive {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.4; transform: scale(0.85); }
    }

    @media (max-width: 900px) {
        .stats-grid { grid-template-columns: 1fr; }
        .info-card { flex-direction: column; }
        .btn-quick { align-self: flex-start; }
    }
</style>

<div class="dash-wrapper">

    <!-- HEADER DASHBOARD -->
    <div class="dash-header">
        <h1>Dashboard</h1>
        <p>Ringkasan data pendidik jurusan PPLG SMKN 4 Tasikmalaya</p>
    </div>

    <!-- 3 KARTU RINGKASAN -->
    <div class="stats-grid">
        
        <!-- Total Guru -->
        <div class="stat-card teal">
            <div class="stat-top">
                <span class="stat-title">Total Guru</span>
                <div class="stat-icon">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
            </div>
            <div class="stat-number">48</div>
            <div class="stat-desc">Seluruh pengajar jurusan PPLG</div>
        </div>

        <!-- Guru Aktif -->
        <div class="stat-card blue">
            <div class="stat-top">
                <span class="stat-title">Guru Aktif</span>
                <div class="stat-icon">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <div class="stat-number">46</div>
            <div class="stat-desc">Aktif mengajar semester ini</div>
        </div>

        <!-- Non Aktif -->
        <div class="stat-card amber">
            <div class="stat-top">
                <span class="stat-title">Non Aktif</span>
                <div class="stat-icon">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <div class="stat-number">2</div>
            <div class="stat-desc">Cuti / tugas belajar</div>
        </div>

    </div>

    <!-- KARTU INFO JURUSAN -->
    <div class="info-card">
        <div class="info-card-left">
            <div class="info-badge-icon">
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <div>
                <h3>SMKN 4 Tasikmalaya</h3>
                <div class="info-subtitle-teal">Jurusan PPLG &mdash; Pengembangan Perangkat Lunak dan Gim</div>
                <p class="info-text">
                    Gunakan menu <strong>Data guru</strong> untuk melihat dan mengelola daftar pendidik beserta mata pelajaran yang diampu pada tahun ajaran berjalan.
                </p>
            </div>
        </div>
        <a href="{{ route('guru.index') }}" class="btn-quick">
            Kelola Data Guru &rarr;
        </a>
    </div>

    <!-- KARTU AKUN AKTIF -->
    <div class="info-card">
        <div class="info-card-left">
            <div class="info-badge-icon">
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <div>
                <h3>Akun aktif</h3>
                <div class="auth-status">
                    <span>Status Masuk:</span>
                    <span class="auth-pill">
                        <span class="dot-live"></span> Terautentikasi (Admin PPLG)
                    </span>
                </div>
                <p class="info-text">
                    Klik tombol <strong>Logout</strong> di bagian bawah sidebar untuk mengakhiri sesi Anda.
                </p>
            </div>
        </div>
    </div>

</div>
@endsection
