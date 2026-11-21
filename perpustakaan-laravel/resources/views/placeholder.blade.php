@extends('layouts.app')

@section('title', $judul . ' - Perpustakaan')

@section('content')
<section class="card">

    <h1 class="page-title">{{ $judul }}</h1>

    <p class="page-description">
        {{ $deskripsi }}
    </p>

    <p style="margin-bottom: 25px; line-height: 1.7;">
        Halaman ini merupakan bagian dari sistem Manajemen
        Perpustakaan Digital dan akan diintegrasikan setelah
        modul terkait selesai dikerjakan.
    </p>

    <a href="{{ route('home') }}" class="btn btn-primary">
        Kembali ke Beranda
    </a>

</section>
@endsection