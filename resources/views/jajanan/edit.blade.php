@extends('layouts.app')

@section('title', 'Ubah Menu - Aneka Jajanan 629')

@section('content')
    <div class="main-card mx-auto" style="max-width: 720px;">
        <div class="mb-4">
            <div class="tag-pill">
                <i class="bi bi-pencil-square"></i> Edit Data
            </div>
            <h4 class="fw-bold mb-1">Ubah Menu Aneka Jajanan 629</h4>
            <p class="text-muted mb-0" style="font-size: 14px;">Perbarui informasi menu jajanan yang dipilih</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger rounded-3">
                <ul class="mb-0">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('jajanan.update', $jajanan->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-5 mb-3">
                    <label class="form-label fw-semibold">Kode Menu</label>
                    <input type="text" name="kode_menu" class="form-control rounded-3" value="{{ old('kode_menu', $jajanan->kode_menu) }}" required>
                </div>
                <div class="col-md-7 mb-3">
                    <label class="form-label fw-semibold">Nama Jajanan</label>
                    <input type="text" name="nama_jajanan" class="form-control rounded-3" value="{{ old('nama_jajanan', $jajanan->nama_jajanan) }}" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Kategori</label>
                    <select name="kategori" class="form-select rounded-3" required>
                        @foreach(['Jajanan Basah', 'Jajanan Kering', 'Gorengan', 'Minuman', 'Paket Hampers'] as $kat)
                            <option value="{{ $kat }}" {{ $jajanan->kategori == $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Status Produk</label>
                    <select name="status_produk" class="form-select rounded-3" required>
                        @foreach(['Tersedia', 'Pre-Order', 'Habis'] as $st)
                            <option value="{{ $st }}" {{ $jajanan->status_produk == $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control rounded-3" value="{{ old('harga', $jajanan->harga) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Stok (pcs)</label>
                    <input type="number" name="stok" class="form-control rounded-3" value="{{ old('stok', $jajanan->stok) }}" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Keterangan</label>
                <textarea name="keterangan" class="form-control rounded-3" rows="2">{{ old('keterangan', $jajanan->keterangan) }}</textarea>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('jajanan.index') }}" class="btn btn-light border rounded-3 px-4">Kembali</a>
                <button type="submit" class="btn btn-orange px-4">Update Data</button>
            </div>
        </form>
    </div>
@endsection