@extends('layouts.app')

@section('title', 'Dashboard - Aneka Jajanan 629')

@section('content')
    <div class="main-card mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <div class="tag-pill">
                    <i class="bi bi-speedometer2"></i> Ringkasan Sistem
                </div>
                <h3 class="fw-bold mb-1" style="color: #1F2937;">Dashboard Aneka Jajanan 629</h3>
                <p class="text-muted mb-0" style="font-size: 14px;">Pantau statistik stok dan ketersediaan menu secara cepat</p>
            </div>
            <a href="{{ route('jajanan.create') }}" class="btn btn-orange">
                <i class="bi bi-plus-lg me-1"></i> Tambah Jajanan
            </a>
        </div>

        <!-- 4 Kartu Ringkasan KPI -->
        <div class="row g-3 mb-4">
            <div class="col-md-3 col-6">
                <div class="p-3 rounded-4 border" style="background: #FFF7ED; border-color: #FED7AA !important;">
                    <div class="text-muted small fw-semibold mb-1">Total Varian Menu</div>
                    <div class="fs-3 fw-bold" style="color: #EA580C;">{{ $totalMenu }} <span class="fs-6 fw-normal">menu</span></div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3 rounded-4 border" style="background: #FFFBEB; border-color: #FDE68A !important;">
                    <div class="text-muted small fw-semibold mb-1">Total Stok Keseluruhan</div>
                    <div class="fs-3 fw-bold" style="color: #D97706;">{{ $totalStok }} <span class="fs-6 fw-normal">pcs</span></div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3 rounded-4 border" style="background: #ECFDF5; border-color: #A7F3D0 !important;">
                    <div class="text-muted small fw-semibold mb-1">Menu Tersedia</div>
                    <div class="fs-3 fw-bold text-success">{{ $menuTersedia }} <span class="fs-6 fw-normal">menu</span></div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="p-3 rounded-4 border" style="background: #FEF2F2; border-color: #FECACA !important;">
                    <div class="text-muted small fw-semibold mb-1">Menu Habis</div>
                    <div class="fs-3 fw-bold text-danger">{{ $menuHabis }} <span class="fs-6 fw-normal">menu</span></div>
                </div>
            </div>
        </div>

        <!-- Tabel 5 Menu Terbaru -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0">5 Menu Terbaru Ditambahkan</h6>
            <a href="{{ route('jajanan.index') }}" class="text-decoration-none fw-semibold small" style="color: #EA580C;">
                Lihat Semua Data Entri <i class="bi bi-arrow-right"></i>
            </a>
        </div>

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
                    </tr>
                </thead>
                <tbody>
                    @forelse($menuTerbaru as $item)
                    <tr>
                        <td class="fw-semibold" style="color: #EA580C;">{{ $item->kode_menu }}</td>
                        <td class="fw-bold">{{ $item->nama_jajanan }}</td>
                        <td>{{ $item->kategori }}</td>
                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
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
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data menu.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection