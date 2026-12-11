@extends('layouts.app')

@section('title', 'Tambah Menu - Aneka Jajanan 629')

@section('content')
    <div class="main-card mx-auto" style="max-width: 720px;">
        <div class="mb-4">
            <div class="tag-pill">
                <i class="bi bi-plus-circle-fill"></i> Form Input
            </div>
            <h4 class="fw-bold mb-1">Tambah Menu Aneka Jajanan 629</h4>
            <p class="text-muted mb-0" style="font-size: 14px;">Lengkapi detail makanan atau jajanan baru di bawah ini</p>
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

        <form action="{{ route('jajanan.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-5 mb-3">
                    <label class="form-label fw-semibold">Kode Menu</label>
                    <input type="text" name="kode_menu" class="form-control rounded-3" placeholder="Contoh: J629-001" value="{{ old('kode_menu') }}" required>
                </div>
                <div class="col-md-7 mb-3">
                    <label class="form-label fw-semibold">Nama Jajanan</label>
                    <input type="text" name="nama_jajanan" class="form-control rounded-3" placeholder="Contoh: Risol Mayo Pedas" value="{{ old('nama_jajanan') }}" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Kategori</label>
                    <select name="kategori" class="form-select rounded-3" required>
                        <option value="Jajanan Basah">Jajanan Basah</option>
                        <option value="Jajanan Kering">Jajanan Kering</option>
                        <option value="Gorengan">Gorengan</option>
                        <option value="Minuman">Minuman</option>
                        <option value="Paket Hampers">Paket Hampers</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Status Produk</label>
                    <select name="status_produk" class="form-select rounded-3" required>
                        <option value="Tersedia">Tersedia</option>
                        <option value="Pre-Order">Pre-Order</option>
                        <option value="Habis">Habis</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control rounded-3" placeholder="Contoh: 15000" value="{{ old('harga') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Stok (pcs)</label>
                    <input type="number" name="stok" class="form-control rounded-3" placeholder="Contoh: 25" value="{{ old('stok') }}" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Keterangan</label>
                <textarea name="keterangan" class="form-control rounded-3" rows="2" placeholder="Opsional (misal: isi 5 pcs/box)">{{ old('keterangan') }}</textarea>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('jajanan.index') }}" class="btn btn-light border rounded-3 px-4">Kembali</a>
                <button type="submit" class="btn btn-orange px-4">Simpan Data</button>
            </div>
        </form>
    </div>
@endsection