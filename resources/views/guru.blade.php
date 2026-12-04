@extends('app')
@section('title', 'Data Guru')

@section('content')
    <div class="page-header-icon">
        <svg width="32" height="32" fill="#0b7a3e" viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
        <h2>DATA GURU</h2>
    </div>
    <p class="sub-title">Data Guru Pengajar di Jurusan PPLG</p>

    <form method="GET" action="{{ route('guru') }}" class="search-box">
        <span>🔍</span>
        <input type="text" name="cari" placeholder="Cari nama guru..." value="{{ $keyword ?? '' }}">
    </form>

    @forelse ($gurus as $guru)
        @php
            $avatar = ($guru->jenis_kelamin == 'P') ? 'img/avatar_cewek.png' : 'img/avatar_cowok.png';
        @endphp
        <div class="guru-card">
            <img src="{{ asset($avatar) }}" alt="Avatar" class="guru-avatar">
            <div class="guru-info">
                <h3>{{ $guru->nama_guru }}</h3>
                @if($guru->mapels->isNotEmpty())
                    <div class="mapel-badge">
                        @foreach($guru->mapels as $mapel)
                            <div>{{ $mapel->nama_mapel }}</div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @empty
        <p style="text-align:center; font-size:13px;">Data guru tidak ditemukan.</p>
    @endforelse
@endsection
