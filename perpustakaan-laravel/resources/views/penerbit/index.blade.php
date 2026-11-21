@extends('layouts.app')

@section('title', 'Data Penerbit')

@section('content')
<section class="card">
    <div class="header-content">
        <div>
            <h1>Data Penerbit</h1>
            <p>Daftar penerbit buku pada sistem perpustakaan.</p>
        </div>

        <a href="{{ route('penerbit.create') }}" class="btn btn-primary">
            + Tambah Penerbit
        </a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Penerbit</th>
                    <th>Kontak Sales</th>
                    <th>Alamat</th>
                    <th>Wilayah Asal</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($penerbits as $penerbit)
                    <tr>
                        <td>{{ $penerbit->id_penerbit }}</td>
                        <td>{{ $penerbit->nama_penerbit }}</td>
                        <td>{{ $penerbit->kontak_sales ?: '-' }}</td>
                        <td>{{ $penerbit->alamat ?: '-' }}</td>
                        <td>{{ $penerbit->wilayah_asal ?: '-' }}</td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('penerbit.edit', $penerbit->id_penerbit) }}"
                                   class="btn btn-edit">Edit</a>

                                <form action="{{ route('penerbit.destroy', $penerbit->id_penerbit) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus penerbit ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-delete" type="submit">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-data">
                            Belum ada data penerbit.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection