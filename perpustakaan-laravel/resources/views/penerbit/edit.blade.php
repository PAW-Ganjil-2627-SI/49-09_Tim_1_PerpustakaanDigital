@extends('layouts.app')

@section('title', 'Edit Penerbit')

@section('content')
<section class="card">
    <div class="page-header">
        <div>
            <h1>Edit Penerbit</h1>
            <p>Perbarui informasi penerbit buku.</p>
        </div>

        <a href="{{ route('penerbit.index') }}" class="btn btn-secondary">
            ← Kembali
        </a>
    </div>

    <div class="form-layout">
        <aside class="form-intro">
            <div class="form-icon">📚</div>
            <h2>Edit Data Penerbit</h2>
            <p>Periksa kembali data sebelum menyimpan perubahan.</p>
        </aside>

        <div class="form-content">
            <h2>Informasi Penerbit</h2>
            <p>Ubah informasi yang diperlukan.</p>

            <form action="{{ route('penerbit.update', $penerbit->id_penerbit) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="input-grid">
                    <div class="form-group">
                        <label>Nama Penerbit *</label>
                        <input type="text" name="nama_penerbit"
                               class="form-control"
                               value="{{ old('nama_penerbit', $penerbit->nama_penerbit) }}"
                               required>
                        @error('nama_penerbit')
                            <small class="error-text">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Kontak Sales</label>
                        <input type="text" name="kontak_sales"
                               class="form-control"
                               value="{{ old('kontak_sales', $penerbit->kontak_sales) }}">
                        @error('kontak_sales')
                            <small class="error-text">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Wilayah Asal</label>
                        <input type="text" name="wilayah_asal"
                               class="form-control"
                               value="{{ old('wilayah_asal', $penerbit->wilayah_asal) }}">
                        @error('wilayah_asal')
                            <small class="error-text">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group full-width">
                        <label>Alamat Penerbit</label>
                        <textarea name="alamat" class="form-control">{{ old('alamat', $penerbit->alamat) }}</textarea>
                        @error('alamat')
                            <small class="error-text">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('penerbit.index') }}"
                       class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection