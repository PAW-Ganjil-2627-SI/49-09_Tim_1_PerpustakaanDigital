@extends('layouts.app')

@section('title', 'Katalog Buku Perpustakaan')

@section('content')
<div class="card">
    <div class="page-header">
        <div>
            <h1>Katalog & Data Buku</h1>
            <p>Kelola informasi buku dan katalog koleksi perpustakaan.</p>
        </div>

        @if(Auth::user()->role === 'admin')
            <a href="{{ route('books.create') }}" class="btn btn-primary">+ Tambah Buku</a>
        @endif
    </div>

    <div class="table-wrapper">
        <table style="table-layout: auto;">
            <thead>
                <tr>
                    <th style="width: 6%;">No</th>
                    <th style="width: 22%;">Judul</th>
                    <th style="width: 15%;">ISBN</th>
                    <th style="width: 12%;">Tahun Terbit</th>
                    <th style="width: 17%;">Pengarang</th>
                    <th style="width: 14%;">Kategori Literatur</th>
                    @if(Auth::user()->role === 'admin')
                        <th style="width: 14%;">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($books as $index => $book)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $book->judul }}</td>
                        <td>{{ $book->isbn }}</td>
                        <td>{{ $book->tahun_terbit }}</td>
                        <td>{{ $book->pengarang }}</td>
                        <td>{{ $book->kategori_literatur }}</td>
                        @if(Auth::user()->role === 'admin')
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('books.edit', $book->id) }}" class="btn btn-edit">Edit</a>
                                    <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-delete">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ Auth::user()->role === 'admin' ? 7 : 6 }}">Belum ada data buku di katalog.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection