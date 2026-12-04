@extends('app')
@section('title', 'Beranda')

@section('content')
    <div class="hero-title">
        <p>SELAMAT DATANG di</p>
        <h1>JURUSAN<br>PPLG</h1>
        <span>Program Keahlian Pengembangan Perangkat Lunak dan Gim</span>
    </div>

    <span class="badge-info">Jelajahi Sekarang</span>

    <div class="card-green">
        <span class="badge-info" style="background:#59b366; margin-bottom:10px;">Informasi Jurusan</span>
        <div class="card-info-flex">
            <img src="{{ asset('img/logo_pplg.png') }}" alt="Logo Jurusan">
            <p>PPLG adalah jurusan yang fokus pada pengembangan perangkat lunak aplikasi dan gim dengan kurikulum yang up-to-date dan fasilitas laboratorium yang lengkap.</p>
        </div>
    </div>

    <div class="card-green">
        <p>Jurusan PPLG (Pengembangan Perangkat Lunak dan Gim) merupakan salah satu program keahlian di Sekolah Menengah Kejuruan (SMK) yang berfokus pada penguasaan teknologi informasi, khususnya dalam merancang, membangun, menguji, dan memelihara aplikasi maupun permainan (game). Jurusan ini adalah pengembangan dan pembaruan dari jurusan RPL (Rekayasa Perangkat Lunak) yang disesuaikan dengan kebutuhan industri digital saat ini.</p>
    </div>
@endsection
