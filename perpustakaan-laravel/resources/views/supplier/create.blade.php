@extends('layouts.app')

@section('title', 'Tambah Supplier')

@section('content')
<section class="card">
    <div class="page-header">
        <div>
            <h1>Tambah Supplier</h1>
            <p>Tambahkan informasi supplier atau distributor buku.</p>
        </div>

        <a href="{{ route('supplier.index') }}" class="btn btn-secondary">
            ← Kembali
        </a>
    </div>

    <div class="form-layout">
        <aside class="form-intro">
            <div class="form-icon">🏢</div>
            <h2>Data Supplier</h2>
            <p>
                Masukkan informasi pemasok untuk membantu pengelolaan
                kebutuhan buku perpustakaan.
            </p>
        </aside>

        <div class="form-content">
            <h2>Informasi Supplier</h2>
            <p>Lengkapi kolom berikut dengan data yang benar.</p>

            <form action="{{ route('supplier.store') }}" method="POST">
                @csrf

                <div class="input-grid">
                    <div class="form-group">
                        <label>Nama Supplier *</label>
                        <input type="text" name="nama_supplier"
                               class="form-control"
                               value="{{ old('nama_supplier') }}"
                               placeholder="Contoh: PT Sumber Buku"
                               required>
                        @error('nama_supplier')
                            <small class="error-text">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Kontak Sales</label>
                        <input type="text" name="kontak_sales"
                               class="form-control"
                               value="{{ old('kontak_sales') }}"
                               placeholder="Contoh: 081234567890">
                        @error('kontak_sales')
                            <small class="error-text">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Wilayah Asal</label>
                        <input type="text" name="wilayah_asal"
                               class="form-control"
                               value="{{ old('wilayah_asal') }}"
                               placeholder="Contoh: Bandung">
                        @error('wilayah_asal')
                            <small class="error-text">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group full-width">
                        <label>Alamat Supplier</label>
                        <textarea name="alamat" class="form-control"
                                  placeholder="Masukkan alamat lengkap...">{{ old('alamat') }}</textarea>
                        @error('alamat')
                            <small class="error-text">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('supplier.index') }}"
                       class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        Simpan Supplier
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection