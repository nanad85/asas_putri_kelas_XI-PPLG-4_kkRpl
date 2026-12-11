<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'PPLG - SMKN 4 Tasikmalaya')</title>
  <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
  <div class="app-container">
    <aside class="sidebar">
      <div>
        <div class="sidebar-header">
          <div style="display: flex; align-items: center; gap: 12px;">
            <img src="{{ asset('images/rpl.DLuERAsp.jpeg') }}" alt="Logo PPLG" style="width: 38px; height: 38px; border-radius: 8px; object-fit: cover; background: #FFFFFF; padding: 3px;">
            <div>
              <h2 style="font-size: 18px; line-height: 1.2;">PPLG</h2>
              <p style="font-size: 11px; color: #A7F3D0;">Administrasi Guru</p>
            </div>
          </div>
          <div class="sidebar-school">SMKN 4 TASIKMALAYA</div>
        </div>

        <nav class="sidebar-nav">
          <div class="nav-label">Menu Utama</div>
          <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <span>📊</span> <span>Dashboard</span>
          </a>
          <a href="{{ route('guru.index') }}" class="nav-item {{ request()->routeIs('guru.*') ? 'active' : '' }}">
            <span>👨‍🏫</span> <span>Data guru</span>
          </a>
          <a href="{{ route('about') }}" class="nav-item {{ request()->routeIs('about') ? 'active' : '' }}">
            <span>ℹ️</span> <span>About</span>
          </a>
        </nav>
      </div>

      <div class="sidebar-footer">
        <div style="font-size: 12px; font-weight: 600;">Admin Jurusan</div>
        <div style="font-size: 11px; color: #A7F3D0;">admin@smkn4-tsm.sch.id</div>
        <a href="{{ route('login') }}" class="btn-logout">Keluar / Logout</a>
      </div>
    </aside>

    <div class="main-wrapper">
      <header class="topbar">
        <div>PPLG / SMKN 4 TASIKMALAYA <strong style="color: #111827;">@yield('breadcrumb')</strong></div>
        <div>Semester Ganjil • 2026/2027</div>
      </header>
      <main class="content-area">
        @yield('content')
      </main>
    </div>
  </div>
</body>
</html>
