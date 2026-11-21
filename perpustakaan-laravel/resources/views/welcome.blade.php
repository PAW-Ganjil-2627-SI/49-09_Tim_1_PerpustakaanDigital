@extends('layouts.app')

@section('content')
<style>
    .home { max-width: 1250px; margin: auto; }
    .hero {
        padding: 45px;
        border-radius: 18px;
        color: white;
        background: linear-gradient(120deg, #1e3a5f, #315b87);
        margin-bottom: 28px;
    }
    .hero h1 { font-size: 32px; margin: 0 0 12px; }
    .hero p { color: #dce8f5; margin: 0; }
    .hero small { display: inline-block; margin-bottom: 15px; color: #bcd4f0; }
    .section-title { margin: 30px 0 18px; }
    .modules {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
    }
    .module {
        background: white;
        padding: 25px;
        border-radius: 14px;
        box-shadow: 0 4px 15px #1e293b0c;
        border: 1px solid #e8edf3;
        transition: .2s;
    }
    .module:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 22px #1e293b15;
    }
    .module .icon { font-size: 30px; margin-bottom: 15px; }
    .module h3 { margin: 0 0 8px; color: #1e3a5f; }
    .module p { color: #64748b; font-size: 14px; min-height: 42px; }
    .module a {
        display: inline-block;
        margin-top: 10px;
        padding: 10px 16px;
        border-radius: 8px;
        background: #1e3a5f;
        color: white;
        text-decoration: none;
        font-size: 14px;
    }
    .module a:hover { background: #315b87; }
    .info {
        margin-top: 25px;
        padding: 22px;
        border-radius: 14px;
        background: #eaf2fc;
        color: #31516f;
    }
    @media(max-width: 850px) {
        .modules { grid-template-columns: repeat(2, 1fr); }
    }
    @media(max-width: 550px) {
        .modules { grid-template-columns: 1fr; }
        .hero { padding: 28px; }
        .hero h1 { font-size: 25px; }
    }
</style>

<div class="home">
    <section class="hero">
        <small>SISTEM INFORMASI PERPUSTAKAAN</small>
        <h1>Selamat Datang di Perpustakaan Digital</h1>
        <p>
            Kelola informasi buku, anggota, penerbit, dan supplier
            dalam satu sistem yang terintegrasi.
        </p>
    </section>

    <h2 class="section-title">Menu Pengelolaan Data</h2>

    <div class="modules">
        <div class="module">
            <div class="icon">📚</div>
            <h3>Data Buku</h3>
            <p>Kelola informasi dan katalog koleksi buku.</p>
            <a href="{{ route('buku.placeholder') }}">Kelola Buku →</a>
        </div>

        <div class="module">
            <div class="icon">👥</div>
            <h3>Data Anggota</h3>
            <p>Kelola informasi anggota dan kartu perpustakaan.</p>
            <a href="{{ route('anggota.placeholder') }}">Kelola Anggota →</a>
        </div>

        <div class="module">
            <div class="icon">🏢</div>
            <h3>Data Penerbit</h3>
            <p>Kelola informasi penerbit dan asal penerbitan buku.</p>
            <a href="{{ route('penerbit.index') }}">Kelola Penerbit →</a>
        </div>

        <div class="module">
            <div class="icon">🚚</div>
            <h3>Data Supplier</h3>
            <p>Kelola informasi pemasok dan distributor buku.</p>
            <a href="{{ route('supplier.index') }}">Kelola Supplier →</a>
        </div>
    </div>

    <div class="info">
        <strong>Informasi Sistem</strong>
        <p style="margin: 8px 0 0;">
            Perpustakaan Digital merupakan sistem untuk membantu
            pengelolaan data dan administrasi perpustakaan secara terstruktur.
        </p>
    </div>
</div>
@endsection