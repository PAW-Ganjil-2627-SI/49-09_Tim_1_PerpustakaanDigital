@extends('layouts.app')

@section('title', 'Data Supplier')

@section('content')
<section class="card">
    <div class="header-content">
        <div>
            <h1>Data Supplier</h1>
            <p>Daftar pemasok buku pada sistem perpustakaan.</p>
        </div>

        <a href="{{ route('supplier.create') }}" class="btn btn-primary">
            + Tambah Supplier
        </a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Supplier</th>
                    <th>Kontak Sales</th>
                    <th>Alamat</th>
                    <th>Wilayah Asal</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($suppliers as $supplier)
                    <tr>
                        <td>{{ $supplier->id_supplier }}</td>
                        <td>{{ $supplier->nama_supplier }}</td>
                        <td>{{ $supplier->kontak_sales ?: '-' }}</td>
                        <td>{{ $supplier->alamat ?: '-' }}</td>
                        <td>{{ $supplier->wilayah_asal ?: '-' }}</td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('supplier.edit', $supplier->id_supplier) }}"
                                   class="btn btn-edit">Edit</a>

                                <form action="{{ route('supplier.destroy', $supplier->id_supplier) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-delete">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-data">
                            Belum ada data supplier.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection