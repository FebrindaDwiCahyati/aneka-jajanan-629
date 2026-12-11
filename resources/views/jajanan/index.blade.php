@extends('layouts.app')

@section('title', 'Data Entri - Aneka Jajanan 629')

@section('content')
    <div class="main-card">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <div class="tag-pill">
                    <i class="bi bi-cup-hot-fill"></i> Data Menu
                </div>
                <h3 class="fw-bold mb-1" style="color: #1F2937;">Data Entri Aneka Jajanan 629</h3>
                <p class="text-muted mb-0" style="font-size: 14px;">Kelola daftar menu makanan & jajanan</p>
            </div>
            <a href="{{ route('jajanan.create') }}" class="btn btn-orange">
                <i class="bi bi-plus-lg me-1"></i> Tambah Jajanan
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 rounded-3 shadow-sm" style="background-color: #ECFDF5; color: #065F46;">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table-orange align-middle">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Jajanan</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jajanans as $item)
                    <tr>
                        <td class="fw-semibold" style="color: #EA580C;">{{ $item->kode_menu }}</td>
                        <td class="fw-bold">{{ $item->nama_jajanan }}</td>
                        <td>
                            <span class="badge rounded-pill" style="background: #FFF7ED; color: #C2410C; border: 1px solid #FED7AA;">
                                {{ $item->kategori }}
                            </span>
                        </td>
                        <td class="fw-semibold">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td>{{ $item->stok }} pcs</td>
                        <td>
                            @if($item->status_produk == 'Tersedia')
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3">Tersedia</span>
                            @elseif($item->status_produk == 'Pre-Order')
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-3">Pre-Order</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3">Habis</span>
                            @endif
                        </td>
                        <td class="text-muted">{{ $item->keterangan ?? '-' }}</td>
                        <td class="text-center text-nowrap">
                            <a href="{{ route('jajanan.edit', $item->id) }}" class="btn btn-sm btn-outline-warning fw-semibold rounded-3">
                                <i class="bi bi-pencil-square"></i> Ubah
                            </a>
                            <form action="{{ route('jajanan.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger fw-semibold rounded-3">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <!-- Ilustrasi Toko saat Data Kosong -->
                            <div class="mb-3">
                                <svg width="88" height="88" viewBox="0 0 96 96" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="20" y="42" width="56" height="36" rx="4" fill="#FFF7ED" stroke="#EA580C" stroke-width="3"/>
                                    <path d="M14 42L22 22H74L82 42H14Z" fill="#FDBA74" stroke="#EA580C" stroke-width="3" stroke-linejoin="round"/>
                                    <path d="M14 42C14 46.4 17.6 50 22 50C26.4 50 30 46.4 30 42C30 46.4 33.6 50 38 50C42.4 50 46 46.4 46 42C46 46.4 49.6 50 54 50C58.4 50 62 46.4 62 42C62 46.4 65.6 50 70 50C74.4 50 78 46.4 78 42" stroke="#EA580C" stroke-width="3" stroke-linecap="round"/>
                                    <rect x="40" y="56" width="16" height="22" rx="2" fill="#FFEDD5" stroke="#EA580C" stroke-width="2.5"/>
                                </svg>
                            </div>
                            <h6 class="fw-bold mb-1" style="color: #1F2937;">Belum ada data menu!</h6>
                            <p class="text-muted mb-0" style="font-size: 13px;">Klik tombol <strong>"Tambah Jajanan"</strong> untuk menambahkan data.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $jajanans->links() }}
        </div>
    </div>
@endsection