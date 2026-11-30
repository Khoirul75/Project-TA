@extends('layouts.app')

@section('title', 'Laporan Inventory')

@section('content')
@php
    $totalProducts = count($reportData);
    $totalInitialStock = array_sum(array_column($reportData, 'initial_stock'));
    $totalStockIn = array_sum(array_column($reportData, 'stock_in'));
    $totalStockOut = array_sum(array_column($reportData, 'stock_out'));
    $totalFinalStock = array_sum(array_column($reportData, 'final_stock'));
@endphp

<!-- Page Header & Breadcrumb -->
<div class="mb-4">
    <h3 class="fw-bold text-dark mb-1"><i class="fa-solid fa-file-lines me-2 text-success"></i>Laporan Inventory</h3>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small text-secondary">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none text-secondary">Dashboard</a></li>
            <li class="breadcrumb-item active text-secondary" aria-current="page">Laporan Inventory</li>
        </ol>
    </nav>
</div>

<!-- Filter Bar Card -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 16px; background: #ffffff;">
    <div class="card-body p-4">
        <form method="GET" action="{{ route('reports.index') }}" class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <!-- Filter Left: Periode, Tipe Periode, Bulan, Tahun, Button Tampilkan -->
            <div class="d-flex flex-wrap align-items-center gap-3">
                <span class="fw-bold text-dark me-1" style="font-size: 0.9rem;">Periode</span>
                
                <!-- Period Type Select -->
                <div class="input-group" style="width: 145px;">
                    <span class="input-group-text bg-white border-end-0 text-secondary ps-3" style="border-radius: 10px 0 0 10px; border-color: #cbd5e1;">
                        <i class="fa-solid fa-filter" style="font-size: 0.85rem;"></i>
                    </span>
                    <select name="period_type" id="periodTypeSelect" class="form-select border-start-0 ps-1" style="border-radius: 0 10px 10px 0; border-color: #cbd5e1; font-size: 0.9rem;">
                        <option value="monthly" {{ $periodType == 'monthly' ? 'selected' : '' }}>Bulanan</option>
                        <option value="yearly" {{ $periodType == 'yearly' ? 'selected' : '' }}>Tahunan</option>
                    </select>
                </div>

                <!-- Month Select Container -->
                <div class="input-group" id="monthSelectContainer" style="width: 160px; {{ $periodType == 'yearly' ? 'display: none !important;' : '' }}">
                    <span class="input-group-text bg-white border-end-0 text-secondary ps-3" style="border-radius: 10px 0 0 10px; border-color: #cbd5e1;">
                        <i class="fa-regular fa-calendar-days" style="font-size: 0.85rem;"></i>
                    </span>
                    <select name="month" class="form-select border-start-0 ps-1" style="border-radius: 0 10px 10px 0; border-color: #cbd5e1; font-size: 0.9rem;">
                        @foreach($monthsList as $num => $name)
                            <option value="{{ $num }}" {{ $month == $num ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Year Select -->
                <div class="input-group" style="width: 130px;">
                    <span class="input-group-text bg-white border-end-0 text-secondary ps-3" style="border-radius: 10px 0 0 10px; border-color: #cbd5e1;">
                        <i class="fa-regular fa-calendar" style="font-size: 0.85rem;"></i>
                    </span>
                    <select name="year" class="form-select border-start-0 ps-1" style="border-radius: 0 10px 10px 0; border-color: #cbd5e1; font-size: 0.9rem;">
                        @foreach($yearsList as $y)
                            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Tampilkan Button -->
                <button type="submit" class="btn btn-primary fw-semibold px-4 py-2" style="background-color: #2563eb; border: none; border-radius: 10px; font-size: 0.9rem;">
                    Tampilkan
                </button>
            </div>

            <!-- Actions Right: Reset & Export PDF -->
            <div class="d-flex align-items-center gap-2">
                <!-- Reset Filter Button -->
                <a href="{{ route('reports.index') }}" class="btn btn-white border bg-white text-secondary px-3 py-2 fw-medium d-flex align-items-center gap-2 text-decoration-none" style="border-radius: 10px; border-color: #cbd5e1 !important; font-size: 0.9rem;">
                    <i class="fa-solid fa-rotate-right" style="font-size: 0.85rem;"></i>
                    <span>Reset Filter</span>
                </a>

                <!-- Export PDF Button -->
                <a href="{{ route('reports.pdf', ['period_type' => $periodType, 'month' => $month, 'year' => $year]) }}" target="_blank" class="btn btn-success fw-semibold px-3 py-2 d-flex align-items-center gap-2 text-decoration-none" style="background-color: #16a34a; border: none; border-radius: 10px; font-size: 0.9rem;">
                    <i class="fa-solid fa-file-export" style="font-size: 0.9rem;"></i>
                    <span>Export PDF</span>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- 4 KPI Summary Cards Grid -->
<div class="row g-3 mb-4">
    <!-- Total Produk Card -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; background: #ffffff;">
            <div class="card-body p-3.5 d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px; background-color: #eff6ff; color: #2563eb;">
                    <i class="fa-solid fa-box-archive fs-4"></i>
                </div>
                <div>
                    <span class="text-secondary small fw-medium d-block mb-1">Total Produk</span>
                    <div class="d-flex align-items-baseline gap-1">
                        <span class="fs-4 fw-bold text-dark">{{ number_format($totalProducts) }}</span>
                        <span class="text-secondary small">Produk</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Stok Masuk Card -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; background: #ffffff;">
            <div class="card-body p-3.5 d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px; background-color: #dcfce7; color: #16a34a;">
                    <i class="fa-solid fa-circle-arrow-down fs-4"></i>
                </div>
                <div>
                    <span class="text-secondary small fw-medium d-block mb-1">Total Stok Masuk</span>
                    <div class="d-flex align-items-baseline gap-1">
                        <span class="fs-4 fw-bold text-dark">{{ number_format($totalStockIn) }}</span>
                        <span class="text-secondary small">Pcs</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Stok Keluar Card -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; background: #ffffff;">
            <div class="card-body p-3.5 d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px; background-color: #fee2e2; color: #dc2626;">
                    <i class="fa-solid fa-circle-arrow-up fs-4"></i>
                </div>
                <div>
                    <span class="text-secondary small fw-medium d-block mb-1">Total Stok Keluar</span>
                    <div class="d-flex align-items-baseline gap-1">
                        <span class="fs-4 fw-bold text-dark">{{ number_format($totalStockOut) }}</span>
                        <span class="text-secondary small">Pcs</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Stok Akhir Card -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; background: #ffffff;">
            <div class="card-body p-3.5 d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px; background-color: #f3e8ff; color: #9333ea;">
                    <i class="fa-solid fa-cubes fs-4"></i>
                </div>
                <div>
                    <span class="text-secondary small fw-medium d-block mb-1">Total Stok Akhir</span>
                    <div class="d-flex align-items-baseline gap-1">
                        <span class="fs-4 fw-bold text-dark">{{ number_format($totalFinalStock) }}</span>
                        <span class="text-secondary small">Pcs</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Table Card -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 16px; overflow: hidden; background: #ffffff;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.875rem;">
                <thead style="background-color: #f8fafc; border-bottom: 2px solid #f1f5f9;">
                    <tr>
                        <th class="py-3 px-3 text-secondary fw-semibold text-center" style="width: 50px;">No</th>
                        <th class="py-3 text-secondary fw-semibold">Kode SKU</th>
                        <th class="py-3 text-secondary fw-semibold">Nama Produk</th>
                        <th class="py-3 text-secondary fw-semibold">Varian</th>
                        <th class="py-3 text-secondary fw-semibold text-center">Stok Awal</th>
                        <th class="py-3 text-secondary fw-semibold text-center">Stok Masuk</th>
                        <th class="py-3 text-secondary fw-semibold text-center">Stok Keluar</th>
                        <th class="py-3 text-secondary fw-semibold text-center">Stok Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reportData as $index => $row)
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td class="py-3 px-3 text-center text-secondary">
                                {{ $index + 1 }}
                            </td>
                            <td class="py-3 font-monospace text-secondary">
                                {{ $row['product']->sku }}
                            </td>
                            <td class="py-3 fw-semibold text-dark">
                                {{ $row['product']->name }}
                            </td>
                            <td class="py-3 text-dark fw-medium">
                                {{ $row['product']->color }}, {{ $row['product']->size }}
                            </td>
                            <td class="py-3 text-center">
                                <span class="badge px-3 py-1.5 fw-semibold" style="background-color: #dbeafe; color: #2563eb; border-radius: 6px; font-size: 0.85rem;">
                                    {{ number_format($row['initial_stock']) }}
                                </span>
                            </td>
                            <td class="py-3 text-center">
                                <span class="badge px-3 py-1.5 fw-semibold" style="background-color: #dcfce7; color: #16a34a; border-radius: 6px; font-size: 0.85rem;">
                                    {{ number_format($row['stock_in']) }}
                                </span>
                            </td>
                            <td class="py-3 text-center">
                                <span class="badge px-3 py-1.5 fw-semibold" style="background-color: #fee2e2; color: #dc2626; border-radius: 6px; font-size: 0.85rem;">
                                    {{ number_format($row['stock_out']) }}
                                </span>
                            </td>
                            <td class="py-3 text-center">
                                <span class="badge px-3 py-1.5 fw-semibold" style="background-color: #dbeafe; color: #2563eb; border-radius: 6px; font-size: 0.85rem;">
                                    {{ number_format($row['final_stock']) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-box-open fs-2 mb-2"></i>
                                <p class="mb-0">Tidak ada data pergerakan stok untuk periode ini.</p>
                            </td>
                        </tr>
                    @endforelse

                    @if(count($reportData) > 0)
                        <!-- Summary TOTAL Row -->
                        <tr style="background-color: #f8fafc; border-top: 2px solid #e2e8f0;" class="fw-bold">
                            <td colspan="4" class="py-3 px-4 text-dark text-uppercase tracking-wider" style="font-size: 0.85rem; font-weight: 700;">TOTAL</td>
                            <td class="py-3 text-center text-dark fw-bold" style="font-size: 0.9rem;">{{ number_format($totalInitialStock) }}</td>
                            <td class="py-3 text-center text-dark fw-bold" style="font-size: 0.9rem;">{{ number_format($totalStockIn) }}</td>
                            <td class="py-3 text-center text-dark fw-bold" style="font-size: 0.9rem;">{{ number_format($totalStockOut) }}</td>
                            <td class="py-3 text-center text-dark fw-bold" style="font-size: 0.9rem;">{{ number_format($totalFinalStock) }}</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <!-- Table Footer Info -->
    <div class="card-footer bg-white border-top-0 py-3 px-4">
        <div class="text-secondary small">
            Menampilkan 1 - {{ count($reportData) }} dari {{ count($reportData) }} data
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const periodTypeSelect = document.getElementById('periodTypeSelect');
    const monthContainer = document.getElementById('monthSelectContainer');

    function toggleMonthSelect() {
        if (periodTypeSelect.value === 'yearly') {
            monthContainer.style.setProperty('display', 'none', 'important');
        } else {
            monthContainer.style.setProperty('display', 'flex', 'important');
        }
    }

    if (periodTypeSelect && monthContainer) {
        periodTypeSelect.addEventListener('change', toggleMonthSelect);
    }
});
</script>
@endpush
