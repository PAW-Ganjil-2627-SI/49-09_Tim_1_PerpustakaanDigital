@extends('layouts.app')

@section('title', 'Beranda - Perpustakaan')

@section('content')
<section class="card">

    <h1 class="page-title">Selamat Datang di Perpustakaan</h1>

    <p class="page-description">
        Sistem Manajemen Perpustakaan Digital
    </p>

    <p style="line-height: 1.8; margin-bottom: 25px;">
        Sistem ini digunakan untuk membantu pengelolaan data
        perpustakaan, termasuk data buku, anggota, penerbit,
        dan supplier buku.
    </p>

    <h2 style="font-size: 20px; color: #24466b; margin-bottom: 15px;">
        Modul Individu C
    </h2>

    <p style="line-height: 1.8; margin-bottom: 25px;">
        Modul Penerbit dan Supplier digunakan untuk mengelola
        informasi penerbit dan distributor buku, kontak sales,
        alamat, serta wilayah asal.
    </p>

    <div style="display: flex; flex-wrap: wrap; gap: 12px;">
        <a href="{{ route('penerbit.index') }}" class="btn btn-primary">
            Kelola Penerbit
        </a>

        <a href="{{ route('supplier.index') }}" class="btn btn-primary">
            Kelola Supplier
        </a>
    </div>

</section>
@endsection