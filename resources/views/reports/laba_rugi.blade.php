@extends('layouts.app')

@section('title', 'Laporan Laba Rugi')

@section('content')
<!-- Page Header & Breadcrumb -->
<div class="mb-4">
    <h3 class="fw-bold text-dark mb-1"><i class="fa-solid fa-chart-line me-2 text-primary"></i>Laporan Laba Rugi</h3>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small text-secondary">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none text-secondary">Dashboard</a></li>
            <li class="breadcrumb-item active text-secondary" aria-current="page">Laporan Laba Rugi</li>
        </ol>
    </nav>
</div>

<!-- Filter Bar Card -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 16px; background: #ffffff;">
    <div class="card-body p-4">
        <form method="GET" action="{{ route('reports.laba_rugi') }}" class="d-flex flex-wrap align-items-center justify-content-between gap-3">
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
                <a href="{{ route('reports.laba_rugi') }}" class="btn btn-white border bg-white text-secondary px-3 py-2 fw-medium d-flex align-items-center gap-2 text-decoration-none" style="border-radius: 10px; border-color: #cbd5e1 !important; font-size: 0.9rem;">
                    <i class="fa-solid fa-rotate-right" style="font-size: 0.85rem;"></i>
                    <span>Reset Filter</span>
                </a>

                <!-- Export PDF Button -->
                <a href="{{ route('reports.laba_rugi_pdf', ['period_type' => $periodType, 'month' => $month, 'year' => $year]) }}" target="_blank" class="btn btn-success fw-semibold px-3 py-2 d-flex align-items-center gap-2 text-decoration-none" style="background-color: #16a34a; border: none; border-radius: 10px; font-size: 0.9rem;">
                    <i class="fa-solid fa-file-export" style="font-size: 0.9rem;"></i>
                    <span>Export PDF</span>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- 4 KPI Summary Cards Grid -->
<div class="row g-3 mb-4">
    <!-- Card 1: Total Penjualan -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; background: #ffffff;">
            <div class="card-body p-3.5 d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px; background-color: #2563eb; color: #ffffff; box-shadow: 0 4px 10px rgba(37,99,235,0.3);">
                    <i class="fa-solid fa-cart-shopping fs-5"></i>
                </div>
                <div>
                    <span class="text-secondary small fw-medium d-block mb-1">Total Penjualan</span>
                    <h5 class="fw-bold text-dark mb-1" style="font-size: 1.2rem;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h5>
                    <span class="small fw-semibold {{ $revenueGrowth >= 0 ? 'text-success' : 'text-danger' }}">
                        <i class="fa-solid {{ $revenueGrowth >= 0 ? 'fa-caret-up' : 'fa-caret-down' }} me-1"></i>{{ abs(round($revenueGrowth, 1)) }}% <span class="text-muted fw-normal" style="font-size: 0.75rem;">dari {{ $prevPeriodName }}</span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 2: Total Modal (HPP) -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; background: #ffffff;">
            <div class="card-body p-3.5 d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px; background-color: #10b981; color: #ffffff; box-shadow: 0 4px 10px rgba(16,185,129,0.3);">
                    <i class="fa-solid fa-sack-dollar fs-5"></i>
                </div>
                <div>
                    <span class="text-secondary small fw-medium d-block mb-1">Total Modal (HPP)</span>
                    <h5 class="fw-bold text-dark mb-1" style="font-size: 1.2rem;">Rp {{ number_format($totalCogs, 0, ',', '.') }}</h5>
                    <span class="small fw-semibold {{ $cogsGrowth >= 0 ? 'text-success' : 'text-danger' }}">
                        <i class="fa-solid {{ $cogsGrowth >= 0 ? 'fa-caret-up' : 'fa-caret-down' }} me-1"></i>{{ abs(round($cogsGrowth, 1)) }}% <span class="text-muted fw-normal" style="font-size: 0.75rem;">dari {{ $prevPeriodName }}</span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 3: Laba Bersih -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; background: #ffffff;">
            <div class="card-body p-3.5 d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px; background-color: #8b5cf6; color: #ffffff; box-shadow: 0 4px 10px rgba(139,92,246,0.3);">
                    <i class="fa-solid fa-chart-line fs-5"></i>
                </div>
                <div>
                    <span class="text-secondary small fw-medium d-block mb-1">Laba Bersih</span>
                    <h5 class="fw-bold text-dark mb-1" style="font-size: 1.2rem;">Rp {{ number_format($totalProfit, 0, ',', '.') }}</h5>
                    <span class="small fw-semibold {{ $profitGrowth >= 0 ? 'text-success' : 'text-danger' }}">
                        <i class="fa-solid {{ $profitGrowth >= 0 ? 'fa-caret-up' : 'fa-caret-down' }} me-1"></i>{{ abs(round($profitGrowth, 1)) }}% <span class="text-muted fw-normal" style="font-size: 0.75rem;">dari {{ $prevPeriodName }}</span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 4: Total Produk Terjual -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; background: #ffffff;">
            <div class="card-body p-3.5 d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px; background-color: #f97316; color: #ffffff; box-shadow: 0 4px 10px rgba(249,115,22,0.3);">
                    <i class="fa-solid fa-shirt fs-5"></i>
                </div>
                <div>
                    <span class="text-secondary small fw-medium d-block mb-1">Total Produk Terjual</span>
                    <h5 class="fw-bold text-dark mb-1" style="font-size: 1.2rem;">{{ number_format($totalQtySold) }} pcs</h5>
                    <span class="small fw-semibold {{ $qtyGrowth >= 0 ? 'text-success' : 'text-danger' }}">
                        <i class="fa-solid {{ $qtyGrowth >= 0 ? 'fa-caret-up' : 'fa-caret-down' }} me-1"></i>{{ abs(round($qtyGrowth, 1)) }}% <span class="text-muted fw-normal" style="font-size: 0.75rem;">dari {{ $prevPeriodName }}</span>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Middle Row: Grafik Penjualan & Produk Terlaris -->
<div class="row g-4 mb-4">
    <!-- Left Column: Grafik Penjualan -->
    <div class="col-12 col-lg-7">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; background: #ffffff;">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
                <h5 class="fw-bold text-dark mb-0">{{ $chartTitle }}</h5>
            </div>
            <div class="card-body px-4 py-3">
                <div style="height: 280px; position: relative;">
                    <canvas id="monthlySalesChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Produk Terlaris -->
    <div class="col-12 col-lg-5">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 16px; background: #ffffff;">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-2 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold text-dark mb-0">Produk Terlaris</h5>
                <button type="button" class="btn btn-link p-0 text-decoration-none small text-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#allTopProductsModal">Lihat Semua</button>
            </div>
            <div class="card-body px-4 py-2">
                @forelse($topProducts as $idx => $tp)
                    @php
                        $badges = [
                            0 => ['bg' => '#fef08a', 'color' => '#854d0e', 'icon' => '1'],
                            1 => ['bg' => '#e2e8f0', 'color' => '#475569', 'icon' => '2'],
                            2 => ['bg' => '#ffedd5', 'color' => '#9a3412', 'icon' => '3'],
                            3 => ['bg' => '#f1f5f9', 'color' => '#64748b', 'icon' => '4'],
                            4 => ['bg' => '#f1f5f9', 'color' => '#64748b', 'icon' => '5'],
                        ];
                        $badge = $badges[$idx] ?? ['bg' => '#f1f5f9', 'color' => '#64748b', 'icon' => ($idx + 1)];
                    @endphp
                    <div class="d-flex align-items-center justify-content-between py-2.5 border-bottom border-light">
                        <div class="d-flex align-items-center gap-3" style="min-width: 0;">
                            <!-- Rank Badge -->
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width: 28px; height: 28px; background-color: {{ $badge['bg'] }}; color: {{ $badge['color'] }}; font-size: 0.8rem;">
                                {{ $badge['icon'] }}
                            </div>

                            <!-- Product Thumbnail -->
                            <div class="rounded-3 overflow-hidden bg-light flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; border: 1px solid #e2e8f0;">
                                @if($tp['product']->photo)
                                    <img src="{{ asset('storage/' . $tp['product']->photo) }}" alt="{{ $tp['product']->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <i class="fa-solid fa-shirt text-secondary fs-5"></i>
                                @endif
                            </div>

                            <!-- Product Details -->
                            <div class="text-truncate">
                                <h6 class="fw-semibold text-dark mb-0 text-truncate" style="font-size: 0.875rem;">{{ $tp['product']->name }}</h6>
                                <span class="text-secondary small d-block" style="font-size: 0.775rem;">{{ $tp['variant'] }}</span>
                            </div>
                        </div>

                        <!-- Stats & Progress Bar -->
                        <div class="text-end flex-shrink-0 ms-2" style="width: 110px;">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold text-dark small" style="font-size: 0.8rem;">{{ $tp['qty_sold'] }} pcs</span>
                                <span class="text-secondary small fw-semibold" style="font-size: 0.75rem;">{{ $tp['percentage'] }}%</span>
                            </div>
                            <div class="progress" style="height: 6px; border-radius: 4px; background-color: #e2e8f0;">
                                <div class="progress-bar bg-primary rounded-pill" role="progressbar" style="width: {{ $tp['percentage'] }}%;" aria-valuenow="{{ $tp['percentage'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted small">
                        Belum ada data produk terlaris di periode ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Main Table Card: Laporan Laba Rugi Per Produk -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 16px; overflow: hidden; background: #ffffff;">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
        <h5 class="fw-bold text-dark mb-0">Rincian Laporan Laba Rugi</h5>
    </div>
    <div class="card-body p-0 pt-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.875rem;">
                <thead style="background-color: #f8fafc; border-bottom: 2px solid #f1f5f9;">
                    <tr>
                        <th class="py-3 px-3 text-secondary fw-semibold text-center" style="width: 50px;">No</th>
                        <th class="py-3 text-secondary fw-semibold">SKU</th>
                        <th class="py-3 text-secondary fw-semibold">Nama Produk</th>
                        <th class="py-3 text-secondary fw-semibold">Varian</th>
                        <th class="py-3 text-secondary fw-semibold text-center">Qty Terjual (pcs)</th>
                        <th class="py-3 text-secondary fw-semibold">Harga Modal</th>
                        <th class="py-3 text-secondary fw-semibold">Harga Jual</th>
                        <th class="py-3 text-secondary fw-semibold">Pendapatan</th>
                        <th class="py-3 text-secondary fw-semibold">Modal (HPP)</th>
                        <th class="py-3 text-secondary fw-semibold">Laba</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productSales as $index => $row)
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
                            <td class="py-3 text-center fw-semibold text-dark">
                                {{ number_format($row['qty_sold']) }}
                            </td>
                            <td class="py-3 text-secondary">
                                Rp {{ number_format($row['cost_price'], 0, ',', '.') }}
                            </td>
                            <td class="py-3 text-secondary">
                                Rp {{ number_format($row['price'], 0, ',', '.') }}
                            </td>
                            <td class="py-3 text-dark fw-medium">
                                Rp {{ number_format($row['revenue'], 0, ',', '.') }}
                            </td>
                            <td class="py-3 text-dark fw-medium">
                                Rp {{ number_format($row['cogs'], 0, ',', '.') }}
                            </td>
                            <td class="py-3 fw-bold text-success">
                                Rp {{ number_format($row['profit'], 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-file-invoice-dollar fs-2 mb-2"></i>
                                <p class="mb-0">Tidak ada data penjualan untuk periode {{ $periodText }}.</p>
                            </td>
                        </tr>
                    @endforelse

                    @if(count($productSales) > 0)
                        <!-- Summary TOTAL Row -->
                        <tr style="background-color: #ffffff; border-top: 2px solid #e2e8f0;" class="fw-bold">
                            <td colspan="4" class="py-3 px-4 text-dark text-uppercase tracking-wider" style="font-size: 0.85rem; font-weight: 700;">TOTAL</td>
                            <td class="py-3 text-center text-dark fw-bold" style="font-size: 0.9rem;">{{ number_format($totalQtySold) }}</td>
                            <td class="py-3 text-secondary">-</td>
                            <td class="py-3 text-secondary">-</td>
                            <td class="py-3 text-dark fw-bold" style="font-size: 0.9rem;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                            <td class="py-3 text-dark fw-bold" style="font-size: 0.9rem;">Rp {{ number_format($totalCogs, 0, ',', '.') }}</td>
                            <td class="py-3 text-success fw-bold" style="font-size: 0.95rem;">Rp {{ number_format($totalProfit, 0, ',', '.') }}</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Info Alert Note Footer -->
<div class="alert alert-primary border-0 rounded-4 p-3.5 d-flex align-items-center gap-3 shadow-sm mb-2" style="background-color: #eff6ff; color: #1e40af;">
    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px; background-color: #dbeafe; color: #2563eb;">
        <i class="fa-solid fa-circle-info fs-6"></i>
    </div>
    <span class="small fw-medium" style="font-size: 0.875rem;">
        Laporan laba rugi dihitung berdasarkan data penjualan (harga jual) dan harga modal produk pada saat transaksi.
    </span>
</div>

<!-- Modal Popup: Semua Produk Terlaris -->
<div class="modal fade" id="allTopProductsModal" tabindex="-1" aria-labelledby="allTopProductsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width: 850px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden; background: #ffffff;">
            <!-- Modal Header -->
            <div class="modal-header border-0 pb-0 pt-4 px-4 align-items-start">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="allTopProductsModalLabel">
                        <i class="fa-solid fa-trophy text-warning me-2"></i>Peringkat Produk Terlaris
                    </h5>
                    <p class="text-secondary small mb-0">Periode: <strong>{{ $periodText }}</strong></p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.875rem;">
                        <thead style="background-color: #f8fafc; border-bottom: 2px solid #f1f5f9;">
                            <tr>
                                <th class="py-3 px-3 text-center" style="width: 60px;">Rank</th>
                                <th class="py-3">Produk</th>
                                <th class="py-3">Varian</th>
                                <th class="py-3 text-center">Terjual (pcs)</th>
                                <th class="py-3 text-center" style="width: 130px;">Kontribusi %</th>
                                <th class="py-3 text-end">Total Pendapatan</th>
                                <th class="py-3 text-end">Total Laba</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($allTopProducts as $rank => $tp)
                                @php
                                    $rankNum = $rank + 1;
                                    $badgeBg = '#f1f5f9';
                                    $badgeColor = '#64748b';
                                    if ($rankNum === 1) { $badgeBg = '#fef08a'; $badgeColor = '#854d0e'; }
                                    elseif ($rankNum === 2) { $badgeBg = '#e2e8f0'; $badgeColor = '#475569'; }
                                    elseif ($rankNum === 3) { $badgeBg = '#ffedd5'; $badgeColor = '#9a3412'; }
                                @endphp
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td class="py-3 px-3 text-center">
                                        <span class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold" style="width: 30px; height: 30px; background-color: {{ $badgeBg }}; color: {{ $badgeColor }}; font-size: 0.825rem;">
                                            {{ $rankNum }}
                                        </span>
                                    </td>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="rounded-3 overflow-hidden bg-light flex-shrink-0 d-flex align-items-center justify-content-center border" style="width: 40px; height: 40px; border-color: #e2e8f0 !important;">
                                                @if($tp['product']->photo)
                                                    <img src="{{ asset('storage/' . $tp['product']->photo) }}" alt="{{ $tp['product']->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                                @else
                                                    <i class="fa-solid fa-shirt text-secondary"></i>
                                                @endif
                                            </div>
                                            <div>
                                                <h6 class="fw-semibold text-dark mb-0" style="font-size: 0.875rem;">{{ $tp['product']->name }}</h6>
                                                <span class="font-monospace text-secondary" style="font-size: 0.775rem;">{{ $tp['product']->sku }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 text-dark fw-medium">
                                        {{ $tp['variant'] }}
                                    </td>
                                    <td class="py-3 text-center fw-bold text-dark">
                                        {{ number_format($tp['qty_sold']) }}
                                    </td>
                                    <td class="py-3 text-center">
                                        <div class="d-flex align-items-center gap-2 justify-content-center">
                                            <span class="small fw-semibold text-secondary" style="width: 40px; font-size: 0.775rem;">{{ $tp['percentage'] }}%</span>
                                            <div class="progress flex-grow-1" style="height: 6px; border-radius: 4px; background-color: #e2e8f0; max-width: 70px;">
                                                <div class="progress-bar bg-primary rounded-pill" role="progressbar" style="width: {{ $tp['percentage'] }}%;"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 text-end fw-medium text-dark">
                                        Rp {{ number_format($tp['revenue'], 0, ',', '.') }}
                                    </td>
                                    <td class="py-3 text-end fw-bold text-success">
                                        Rp {{ number_format($tp['profit'], 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted small">
                                        Belum ada data penjualan pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer border-0 pt-0 pb-4 px-4 d-flex justify-content-end">
                <button type="button" class="btn btn-light text-secondary px-4 py-2 fw-medium" data-bs-dismiss="modal" style="border-radius: 8px; background-color: #f1f5f9; border: none; font-size: 0.9rem;">
                    Tutup
                </button>
            </div>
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
        if (periodTypeSelect && monthContainer) {
            if (periodTypeSelect.value === 'yearly') {
                monthContainer.style.setProperty('display', 'none', 'important');
            } else {
                monthContainer.style.setProperty('display', 'flex', 'important');
            }
        }
    }

    if (periodTypeSelect) {
        periodTypeSelect.addEventListener('change', toggleMonthSelect);
    }

    const ctx = document.getElementById('monthlySalesChart').getContext('2d');
    
    // Gradient fill for area under line
    const gradient = ctx.createLinearGradient(0, 0, 0, 260);
    gradient.addColorStop(0, 'rgba(37, 99, 235, 0.25)');
    gradient.addColorStop(1, 'rgba(37, 99, 235, 0.0)');

    const chartData = @json($chartSalesData);
    const labels = @json($chartLabels);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Penjualan (Rp)',
                data: chartData,
                borderColor: '#2563eb',
                borderWidth: 2.5,
                backgroundColor: gradient,
                fill: true,
                tension: 0.35,
                pointBackgroundColor: '#2563eb',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle',
                        boxWidth: 8,
                        font: {
                            family: 'Inter',
                            size: 12,
                            weight: '500'
                        }
                    }
                },
                tooltip: {
                    backgroundColor: '#0f172a',
                    titleFont: { family: 'Inter', size: 12, weight: 'bold' },
                    bodyFont: { family: 'Inter', size: 12 },
                    padding: 10,
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            let value = context.raw || 0;
                            return ' Penjualan: Rp ' + new Intl.NumberFormat('id-ID').format(value);
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: {
                        font: { family: 'Inter', size: 11 },
                        color: '#64748b'
                    }
                },
                y: {
                    grid: {
                        color: '#f1f5f9',
                        drawBorder: false
                    },
                    ticks: {
                        font: { family: 'Inter', size: 11 },
                        color: '#64748b',
                        callback: function(value) {
                            if (value >= 1000000) {
                                return (value / 1000000).toFixed(1).replace('.0', '') + 'M';
                            } else if (value >= 1000) {
                                return (value / 1000).toFixed(0) + 'K';
                            }
                            return value;
                        }
                    }
                }
            }
        }
    });
});
</script>
@endpush
