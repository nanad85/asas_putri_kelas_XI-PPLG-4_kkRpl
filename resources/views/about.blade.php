@extends('app')
@section('title', 'About')

@section('content')
    <div class="page-header-icon">
        <svg width="32" height="32" fill="#0b7a3e" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
        <div>
            <h2>ABOUT</h2>
            <p style="font-size:11px; font-weight:bold;">Profil Pembuat</p>
        </div>
    </div>

    <div class="about-profile">
        <img src="{{ asset('img/avatar_cewek.png') }}" alt="Putri N.M" class="profile-pic">
        <h2>PUTRI N.M</h2>
        <div class="kelas-badge">XI PPLG 4</div>
        <p class="sekolah-text">SMKN 4 TASIKMALAYA</p>
    </div>
@endsection
