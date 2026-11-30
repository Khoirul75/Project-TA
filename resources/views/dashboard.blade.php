@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<!-- Header Greeting -->
<div class="mb-4">
    <h3 class="fw-bold text-dark mb-1"><i class="fa-solid fa-gauge-high me-2 text-primary"></i>Dashboard</h3>
    <p class="text-secondary small mb-0">Selamat datang kembali, Admin!</p>
</div>

<!-- 4 Stat Cards -->
<div class="row g-4 mb-4">
    <!-- Total Produk -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 p-3" style="border-radius: 14px; background: #ffffff;">
            <div class="d-flex align-items-center">
                <div class="stat-icon-box me-3 d-flex align-items-center justify-content-center" style="width: 54px; height: 54px; border-radius: 12px; background-color: #eff6ff; color: #2563eb;">
                    <i class="fa-solid fa-box fs-4"></i>
                </div>
                <div>
                    <span class="text-secondary small fw-medium d-block">Total Produk</span>
                    <h3 class="fw-bold text-dark mb-0">{{ number_format($totalProducts) }}</h3>
                    <span class="text-muted" style="font-size: 11px;">Produk terdaftar</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Stok -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 p-3" style="border-radius: 14px; background: #ffffff;">
            <div class="d-flex align-items-center">
                <div class="stat-icon-box me-3 d-flex align-items-center justify-content-center" style="width: 54px; height: 54px; border-radius: 12px; background-color: #ecfdf5; color: #10b981;">
                    <i class="fa-solid fa-layer-group fs-4"></i>
                </div>
                <div>
                    <span class="text-secondary small fw-medium d-block">Total Stok</span>
                    <h3 class="fw-bold text-dark mb-0">{{ number_format($totalStock) }}</h3>
                    <span class="text-muted" style="font-size: 11px;">Semua stok tersedia</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Stok Masuk -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 p-3" style="border-radius: 14px; background: #ffffff;">
            <div class="d-flex align-items-center">
                <div class="stat-icon-box me-3 d-flex align-items-center justify-content-center" style="width: 54px; height: 54px; border-radius: 12px; background-color: #fef3c7; color: #f59e0b;">
                    <i class="fa-solid fa-download fs-4"></i>
                </div>
                <div>
                    <span class="text-secondary small fw-medium d-block">Stok Masuk</span>
                    <h3 class="fw-bold text-dark mb-0">{{ number_format($stockInThisMonth) }}</h3>
                    <span class="text-muted" style="font-size: 11px;">Bulan ini</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Stok Keluar -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100 p-3" style="border-radius: 14px; background: #ffffff;">
            <div class="d-flex align-items-center">
                <div class="stat-icon-box me-3 d-flex align-items-center justify-content-center" style="width: 54px; height: 54px; border-radius: 12px; background-color: #fef2f2; color: #ef4444;">
                    <i class="fa-solid fa-upload fs-4"></i>
                </div>
                <div>
                    <span class="text-secondary small fw-medium d-block">Stok Keluar</span>
                    <h3 class="fw-bold text-dark mb-0">{{ number_format($stockOutThisMonth) }}</h3>
                    <span class="text-muted" style="font-size: 11px;">Bulan ini</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Middle Section: Chart & Low Stock -->
<div class="row g-4 mb-4">
    <!-- Chart Column (Left ~7-8 cols) -->
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h6 class="fw-bold text-dark mb-0 fs-6">Riwayat Stok Masuk & Keluar (per bulan)</h6>
                    <div class="d-flex align-items-center small gap-3" style="font-size: 12px;">
                        <div class="d-flex align-items-center">
                            <span class="d-inline-block rounded-circle me-1.5" style="width: 10px; height: 10px; background-color: #2563eb;"></span>
                            <span class="text-secondary">Stok Masuk</span>
                        </div>
                        <div class="d-flex align-items-center ms-2">
                            <span class="d-inline-block rounded-circle me-1.5" style="width: 10px; height: 10px; background-color: #ef4444;"></span>
                            <span class="text-secondary">Stok Keluar</span>
                        </div>
                    </div>
                </div>
                <div style="height: 310px; position: relative;">
                    <canvas id="inventoryMovementChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Low Stock Alert Column (Right ~4 cols) -->
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm h-100 d-flex flex-column" style="border-radius: 14px;">
            <div class="card-body p-4 flex-grow-1 d-flex flex-column">
                <h6 class="fw-bold text-dark mb-4 fs-6">
                    <i class="fa-solid fa-triangle-exclamation text-warning me-2"></i>Produk dengan Stok Minimum
                </h6>

                <div class="flex-grow-1">
                    @forelse($lowStockProducts->take(3) as $item)
                        <div class="d-flex align-items-center justify-content-between py-2.5 border-bottom">
                            <div class="d-flex align-items-center me-2" style="min-width: 0;">
                                <div class="product-thumb me-3 bg-light rounded-3 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; flex-shrink: 0; background-color: #f1f5f9;">
                                    @if($item->photo)
                                        <img src="{{ asset('storage/' . $item->photo) }}" alt="{{ $item->name }}" class="rounded-3" style="width: 44px; height: 44px; object-fit: cover;">
                                    @else
                                        <i class="fa-solid fa-shirt text-dark fs-5"></i>
                                    @endif
                                </div>
                                <div class="text-truncate">
                                    <div class="small text-muted font-monospace" style="font-size: 11px;">{{ $item->sku }}</div>
                                    <div class="fw-semibold text-dark text-truncate small" style="max-width: 160px;">{{ $item->name }} {{ $item->size }}</div>
                                    <div class="text-secondary small" style="font-size: 12px;">Stok : <span class="fw-bold text-dark">{{ $item->stock }}</span></div>
                                </div>
                            </div>
                            <div class="text-end" style="flex-shrink: 0;">
                                @if($item->stock <= 0)
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1" style="font-size: 10px; border-radius: 6px;">Stok Habis</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1" style="font-size: 10px; border-radius: 6px; color: #d97706 !important; background-color: #fffbeb !important;">Stok Menipis</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted">
                            <i class="fa-solid fa-circle-check text-success fs-2 mb-2"></i>
                            <p class="small mb-0">Semua stok produk aman.</p>
                        </div>
                    @endforelse
                </div>

                <div class="text-center mt-3 pt-2">
                    <a href="{{ route('products.index') }}" class="small text-primary fw-semibold text-decoration-none">Lihat semua</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Section: Transaksi Terbaru Card Table -->
<div class="card border-0 shadow-sm" style="border-radius: 14px;">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h6 class="fw-bold text-dark mb-0 fs-6">Transaksi Terbaru</h6>
            <a href="{{ route('reports.index') }}" class="small text-primary fw-semibold text-decoration-none">
                Lihat Semua <i class="fa-solid fa-arrow-right ms-1" style="font-size: 11px;"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="border-color: #f1f5f9;">
                <thead>
                    <tr class="text-secondary small border-bottom" style="font-size: 12px; background-color: #f8fafc;">
                        <th class="py-3 ps-3" style="font-weight: 600;">Tanggal</th>
                        <th class="py-3" style="font-weight: 600;">Jenis</th>
                        <th class="py-3" style="font-weight: 600;">Produk</th>
                        <th class="py-3" style="font-weight: 600;">SKU</th>
                        <th class="py-3" style="font-weight: 600;">Jumlah</th>
                        <th class="py-3 pe-3" style="font-weight: 600;">Keterangan</th>
                    </tr>
                </thead>
                <tbody style="font-size: 13px;">
                    @forelse($recentTransactions as $tx)
                        <tr>
                            <td class="py-3 ps-3 text-secondary">
                                {{ \Carbon\Carbon::parse($tx->date)->translatedFormat('d M Y') }} {{ \Carbon\Carbon::parse($tx->created_at)->format('H:i') }}
                            </td>
                            <td class="py-3">
                                @if(($tx->tx_type ?? '') === 'Stok Masuk')
                                    <span class="badge px-2.5 py-1.5 fw-medium" style="background-color: #dcfce7; color: #15803d; border-radius: 6px; font-size: 11px;">Stok Masuk</span>
                                @else
                                    <span class="badge px-2.5 py-1.5 fw-medium" style="background-color: #fee2e2; color: #b91c1c; border-radius: 6px; font-size: 11px;">Stok Keluar</span>
                                @endif
                            </td>
                            <td class="py-3 fw-semibold text-dark">
                                {{ $tx->product->name ?? 'Produk' }} {{ $tx->product->size ?? '' }}
                            </td>
                            <td class="py-3 text-secondary font-monospace">
                                {{ $tx->product->sku ?? '-' }}
                            </td>
                            <td class="py-3 fw-semibold text-dark">
                                {{ $tx->quantity }}
                            </td>
                            <td class="py-3 pe-3 text-secondary">
                                {{ $tx->notes ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada transaksi stok terbaru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('inventoryMovementChart').getContext('2d');
        
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [
                    {
                        label: 'Stok Masuk',
                        data: {!! json_encode($chartStockIn) !!},
                        backgroundColor: '#2563eb',
                        borderRadius: 4,
                        barPercentage: 0.6,
                        categoryPercentage: 0.5
                    },
                    {
                        label: 'Stok Keluar',
                        data: {!! json_encode($chartStockOut) !!},
                        backgroundColor: '#ef4444',
                        borderRadius: 4,
                        barPercentage: 0.6,
                        categoryPercentage: 0.5
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#64748b',
                            font: {
                                size: 11,
                                family: 'Inter'
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#f1f5f9'
                        },
                        ticks: {
                            color: '#64748b',
                            font: {
                                size: 11,
                                family: 'Inter'
                            }
                        }
                    }
                }
            }
        });
    });
</script>
@endpush
