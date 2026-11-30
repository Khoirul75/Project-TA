@extends('layouts.app')

@section('title', 'Stok Masuk')

@section('content')
@php
    if (!function_exists('getColorDot')) {
        function getColorDot($colorName) {
            if (!$colorName) return '';
            $color = strtolower(trim($colorName));

            $hex = match(true) {
                // Hitam / Gelap
                str_contains($color, 'hitam') || str_contains($color, 'black') || str_contains($color, 'charcoal') || str_contains($color, 'dark') => '#1e293b',

                // Putih / Light
                str_contains($color, 'putih') || str_contains($color, 'white') || str_contains($color, 'bw') || str_contains($color, 'broken white') => '#ffffff',

                // Navy / Dongker
                str_contains($color, 'navy') || str_contains($color, 'dongker') => '#1e3a8a',

                // Tosca / Wardah / Teal / Cyan
                str_contains($color, 'wardah') || str_contains($color, 'tosca') || str_contains($color, 'cyan') || str_contains($color, 'teal') || str_contains($color, 'turqoise') => '#0d9488',

                // Biru / Blue / Denim / Benhur
                str_contains($color, 'biru') || str_contains($color, 'blue') || str_contains($color, 'denim') || str_contains($color, 'benhur') => '#2563eb',

                // Abu / Grey / Silver
                str_contains($color, 'abu') || str_contains($color, 'grey') || str_contains($color, 'gray') || str_contains($color, 'silver') => '#64748b',

                // Maroon / Burgundy / Merah Tua
                str_contains($color, 'maroon') || str_contains($color, 'marun') || str_contains($color, 'burgundy') => '#800000',

                // Merah / Red / Crimson
                str_contains($color, 'merah') || str_contains($color, 'red') || str_contains($color, 'crimson') || str_contains($color, 'ruby') => '#dc2626',

                // Peach / Coral
                str_contains($color, 'peach') || str_contains($color, 'coral') => '#fb923c',

                // Pink / Rose / Magenta / Fushia
                str_contains($color, 'pink') || str_contains($color, 'rose') || str_contains($color, 'magenta') || str_contains($color, 'fushia') || str_contains($color, 'fuschia') => '#ec4899',

                // Sage / Mint / Soft Green
                str_contains($color, 'sage') || str_contains($color, 'mint') => '#86efac',

                // Olive / Army / Lumut
                str_contains($color, 'olive') || str_contains($color, 'army') || str_contains($color, 'lumut') => '#4d7c0f',

                // Hijau / Green
                str_contains($color, 'hijau') || str_contains($color, 'green') => '#16a34a',

                // Mustard / Kunyit
                str_contains($color, 'mustard') || str_contains($color, 'kunyit') => '#d97706',

                // Kuning / Yellow / Gold
                str_contains($color, 'kuning') || str_contains($color, 'yellow') || str_contains($color, 'gold') => '#eab308',

                // Terracotta / Bata / Rust
                str_contains($color, 'terracotta') || str_contains($color, 'terakota') || str_contains($color, 'bata') || str_contains($color, 'rust') => '#c2410c',

                // Orange / Oranye
                str_contains($color, 'orange') || str_contains($color, 'oranye') || str_contains($color, 'jeruk') => '#f97316',

                // Mocca / Latte / Kopi
                str_contains($color, 'mocca') || str_contains($color, 'moka') || str_contains($color, 'latte') || str_contains($color, 'coffee') || str_contains($color, 'kopi') => '#a16207',

                // Cream / Krem / Nude / Khaki / Tan / Camel
                str_contains($color, 'cream') || str_contains($color, 'krem') || str_contains($color, 'ivory') || str_contains($color, 'nude') || str_contains($color, 'khaki') || str_contains($color, 'tan') || str_contains($color, 'camel') => '#fde047',

                // Cokelat / Brown
                str_contains($color, 'cokelat') || str_contains($color, 'coklat') || str_contains($color, 'brown') => '#78350f',

                // Lilac / Lavender
                str_contains($color, 'lilac') || str_contains($color, 'lavender') => '#c084fc',

                // Ungu / Purple / Violet / Plum
                str_contains($color, 'ungu') || str_contains($color, 'purple') || str_contains($color, 'violet') || str_contains($color, 'plum') => '#9333ea',

                default => null
            };

            if (!$hex) {
                $hash = sprintf('%06x', crc32($color) & 0xFFFFFF);
                $hex = '#' . $hash;
            }

            $border = ($hex === '#ffffff' || $hex === '#fde047') ? 'border: 1px solid #cbd5e1;' : '';
            return '<span class="d-inline-block rounded-circle me-1.5" style="width: 10px; height: 10px; background-color: '.$hex.'; '.$border.' vertical-align: middle;"></span>';
        }
    }
@endphp

<!-- Page Header & Breadcrumb -->
<div class="mb-4">
    <h3 class="fw-bold text-dark mb-1"><i class="fa-solid fa-download me-2 text-warning"></i>Stok Masuk</h3>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small text-secondary">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none text-secondary">Dashboard</a></li>
            <li class="breadcrumb-item active text-secondary" aria-current="page">Stok Masuk</li>
        </ol>
    </nav>
</div>

<!-- Main Container Card -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 16px; overflow: hidden; background: #ffffff;">
    <div class="card-body p-4">
        <!-- Toolbar: Add Button & Search/Filter -->
        <form method="GET" action="{{ route('stock_ins.index') }}" class="mb-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <!-- Search & Filter Controls (Left) -->
                <div class="d-flex align-items-center gap-2 flex-grow-1 flex-sm-grow-0" style="max-width: 540px;">
                    <!-- Search Input -->
                    <div class="input-group flex-grow-1" style="max-width: 320px;">
                        <span class="input-group-text bg-white border-end-0 text-secondary ps-3" style="border-radius: 10px 0 0 10px; border-color: #e2e8f0;">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0 ps-2" placeholder="Cari kode atau nama produk..." value="{{ $search }}" style="border-radius: 0 10px 10px 0; border-color: #e2e8f0; font-size: 0.9rem;">
                    </div>

                    <!-- Filter Dropdown Button -->
                    <div class="dropdown">
                        <button type="button" class="btn btn-white border bg-white text-secondary px-3 py-2 fw-medium d-flex align-items-center gap-2 {{ ($productId || $startDate || $endDate) ? 'border-primary text-primary fw-bold' : '' }}" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" style="border-radius: 10px; border-color: #e2e8f0 !important; font-size: 0.9rem;">
                            <i class="fa-solid fa-filter" style="font-size: 0.85rem;"></i>
                            <span>Filter</span>
                            @if($productId || $startDate || $endDate)
                                <span class="badge bg-primary rounded-circle p-1" style="width: 8px; height: 8px;"></span>
                            @endif
                            <i class="fa-solid fa-chevron-down" style="font-size: 0.75rem;"></i>
                        </button>

                        <!-- Filter Dropdown Menu -->
                        <div class="dropdown-menu dropdown-menu-start p-3 shadow-lg border-0" style="width: 310px; border-radius: 12px; font-size: 0.875rem;">
                            <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                                <span class="fw-bold text-dark"><i class="fa-solid fa-sliders me-1 text-primary"></i> Filter Stok Masuk</span>
                                @if($search || $productId || $startDate || $endDate)
                                    <a href="{{ route('stock_ins.index') }}" class="text-decoration-none text-danger small fw-semibold" style="font-size: 0.8rem;">Reset All</a>
                                @endif
                            </div>

                            <!-- Filter Produk -->
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-secondary mb-1">Produk Spesifik</label>
                                <select name="product_id" class="form-select form-select-sm" style="border-radius: 8px; border-color: #cbd5e1;">
                                    <option value="">Semua Produk</option>
                                    @foreach($products as $p)
                                        <option value="{{ $p->id }}" {{ $productId == $p->id ? 'selected' : '' }}>
                                            {{ $p->name }} ({{ $p->sku }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Filter Tanggal Mulai -->
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-secondary mb-1">Dari Tanggal</label>
                                <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate }}" style="border-radius: 8px; border-color: #cbd5e1;">
                            </div>

                            <!-- Filter Tanggal Selesai -->
                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-secondary mb-1">Sampai Tanggal</label>
                                <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate }}" style="border-radius: 8px; border-color: #cbd5e1;">
                            </div>

                            <div class="pt-1">
                                <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold py-2" style="border-radius: 8px; background-color: #2563eb; border: none;">
                                    Terapkan Filter
                                </button>
                            </div>
                        </div>
                    </div>

                    @if($search || $productId || $startDate || $endDate)
                        <a href="{{ route('stock_ins.index') }}" class="btn btn-link text-secondary text-decoration-none small ms-1">Reset</a>
                    @endif
                </div>

                <!-- Tambah Stok Masuk Button (Right) -->
                <div>
                    <button type="button" class="btn btn-primary fw-semibold px-3 py-2 shadow-sm d-flex align-items-center gap-2" style="background-color: #2563eb; border: none; border-radius: 10px; font-size: 0.9rem;" data-bs-toggle="modal" data-bs-target="#createStockInModal">
                        <i class="fa-solid fa-plus"></i>
                        <span>Tambah Stok Masuk</span>
                    </button>
                </div>
            </div>
        </form>

        <!-- Data Table -->
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.875rem;">
                <thead style="background-color: #f8fafc; border-bottom: 2px solid #f1f5f9;">
                    <tr>
                        <th class="py-3 px-3 text-secondary fw-semibold text-center" style="width: 50px;">No</th>
                        <th class="py-3 text-secondary fw-semibold">Tanggal</th>
                        <th class="py-3 text-secondary fw-semibold">Kode (SKU)</th>
                        <th class="py-3 text-secondary fw-semibold">Nama Produk</th>
                        <th class="py-3 text-secondary fw-semibold">Varian</th>
                        <th class="py-3 text-secondary fw-semibold text-center">Jumlah</th>
                        <th class="py-3 text-secondary fw-semibold">Keterangan</th>
                        <th class="py-3 pe-3 text-secondary fw-semibold text-center" style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stockIns as $item)
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td class="py-3 px-3 text-center text-secondary">
                                {{ $loop->iteration + ($stockIns->currentPage() - 1) * $stockIns->perPage() }}
                            </td>
                            <td class="py-3 fw-medium text-dark">
                                {{ \Carbon\Carbon::parse($item->date)->translatedFormat('d M Y') }}
                            </td>
                            <td class="py-3 font-monospace text-secondary">
                                {{ $item->product->sku ?? '-' }}
                            </td>
                            <td class="py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="border d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; border-radius: 3px; background-color: #f8fafc; overflow: hidden; border-color: #e2e8f0 !important;">
                                        @if($item->product && $item->product->photo)
                                            <img src="{{ asset('storage/' . $item->product->photo) }}" alt="{{ $item->product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <i class="fa-solid fa-shirt text-secondary" style="font-size: 1.1rem;"></i>
                                        @endif
                                    </div>
                                    <span class="fw-semibold text-dark">{{ $item->product->name ?? 'Produk Dihapus' }}</span>
                                </div>
                            </td>
                            <td class="py-3 text-dark fw-medium">
                                @if($item->product)
                                    {{ $item->product->color }}, {{ $item->product->size }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="py-3 text-center">
                                <span class="badge px-3 py-1.5 fw-semibold" style="background-color: #dcfce7; color: #15803d; border-radius: 6px; font-size: 0.85rem;">
                                    {{ $item->quantity }}
                                </span>
                            </td>
                            <td class="py-3 text-secondary">
                                {{ $item->notes ?: '-' }}
                            </td>
                            <td class="py-3 pe-3 text-center">
                                <div class="d-flex align-items-center justify-content-center gap-1">
                                    <!-- Edit Button -->
                                    <button type="button" class="btn btn-primary btn-sm d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px; border-radius: 8px; background-color: #2563eb; border: none;" data-bs-toggle="modal" data-bs-target="#editStockInModal{{ $item->id }}" title="Edit Catatan Stok Masuk">
                                        <i class="fa-solid fa-pen" style="font-size: 11px;"></i>
                                    </button>
                                    <!-- Delete Button -->
                                    <button type="button" class="btn btn-danger btn-sm d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px; border-radius: 8px; background-color: #ef4444; border: none;" data-bs-toggle="modal" data-bs-target="#deleteStockInModal{{ $item->id }}" title="Hapus Catatan Stok Masuk">
                                        <i class="fa-solid fa-trash" style="font-size: 11px;"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-box-open fs-2 mb-2"></i>
                                <p class="mb-0">Belum ada catatan stok masuk.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Table Footer Info -->
    <div class="card-footer bg-white border-top-0 py-3 px-4">
        <div class="text-secondary small">
            Menampilkan {{ $stockIns->firstItem() ?? 0 }} - {{ $stockIns->lastItem() ?? 0 }} dari {{ $stockIns->total() }} data
        </div>
    </div>
</div>

<!-- Modal Tambah Stok Masuk (Matching Reference Image 2) -->
<div class="modal fade" id="createStockInModal" tabindex="-1" aria-labelledby="createStockInModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 520px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden; background: #ffffff;">
            <!-- Modal Header -->
            <div class="modal-header border-0 pb-0 pt-4 px-4 align-items-start">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="createStockInModalLabel">Tambah Stok Masuk</h5>
                    <p class="text-secondary small mb-0" style="font-size: 0.85rem;">Isi informasi barang yang masuk ke inventory.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('stock_ins.store') }}" method="POST">
                @csrf
                <!-- Modal Body -->
                <div class="modal-body p-4 text-start">
                    <!-- Tanggal Masuk -->
                    <div class="mb-3">
                        <label for="create_date" class="form-label small fw-medium text-secondary mb-1">Tanggal Masuk <span class="text-danger">*</span></label>
                        <input type="date" name="date" id="create_date" class="form-control" value="{{ old('date', date('Y-m-d')) }}" required style="border-radius: 8px; border-color: #e2e8f0; font-size: 0.9rem;">
                    </div>

                    <!-- Produk -->
                    <div class="mb-3">
                        <label for="create_product_id" class="form-label small fw-medium text-secondary mb-1">Produk <span class="text-danger">*</span></label>
                        <select name="product_id" id="create_product_id" class="form-select" required onchange="handleProductSelect(this, 'create_variant_val', 'create_info_box')" style="border-radius: 8px; border-color: #e2e8f0; font-size: 0.9rem;">
                            <option value="">Pilih produk...</option>
                            @foreach($products as $p)
                                <option value="{{ $p->id }}" data-variant="{{ $p->color }}, {{ $p->size }}" {{ old('product_id') == $p->id ? 'selected' : '' }}>
                                    {{ $p->name }} ({{ $p->sku }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Alert Info -->
                    <div id="create_info_box" class="alert alert-info py-2 px-3 small border-0 d-flex align-items-center gap-2 mb-3" style="background-color: #eff6ff; color: #1d4ed8; border-radius: 8px; font-size: 0.825rem;">
                        <i class="fa-solid fa-circle-info"></i>
                        <span>Pilih produk terlebih dahulu untuk menampilkan informasi varian.</span>
                    </div>

                    <!-- Varian -->
                    <div class="mb-3">
                        <label class="form-label small fw-medium text-secondary mb-1">Varian <span class="text-danger">*</span></label>
                        <input type="text" id="create_variant_val" class="form-control bg-light" readonly placeholder="Pilih varian produk..." style="border-radius: 8px; border-color: #e2e8f0; font-size: 0.9rem;">
                    </div>

                    <!-- Jumlah -->
                    <div class="mb-3">
                        <label for="create_quantity" class="form-label small fw-medium text-secondary mb-1">Jumlah <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="quantity" id="create_quantity" class="form-control border-end-0" value="{{ old('quantity') }}" placeholder="Masukkan jumlah barang masuk" min="1" required style="border-radius: 8px 0 0 8px; border-color: #e2e8f0; font-size: 0.9rem;">
                            <span class="input-group-text bg-white text-secondary pe-3 border-start-0" style="border-radius: 0 8px 8px 0; border-color: #e2e8f0; font-size: 0.85rem;">pcs</span>
                        </div>
                        <small class="text-secondary d-block mt-1" style="font-size: 11px;">Jumlah harus berupa angka lebih dari 0.</small>
                    </div>

                    <!-- Keterangan -->
                    <div class="mb-2">
                        <label for="create_notes" class="form-label small fw-medium text-secondary mb-1">Keterangan</label>
                        <textarea name="notes" id="create_notes" rows="3" class="form-control" placeholder="Masukkan keterangan (opsional)" maxlength="255" oninput="document.getElementById('create_char_count').innerText = this.value.length" style="border-radius: 8px; border-color: #e2e8f0; font-size: 0.9rem;">{{ old('notes') }}</textarea>
                        <div class="text-end text-secondary small mt-1" style="font-size: 11px;">
                            <span id="create_char_count">0</span> / 255
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer border-0 pt-0 pb-4 px-4 d-flex align-items-center justify-content-between gap-2">
                    <button type="button" class="btn btn-white bg-white border text-dark px-4 py-2 fw-medium" data-bs-dismiss="modal" style="border-radius: 8px; border-color: #e2e8f0 !important; font-size: 0.9rem;">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold d-flex align-items-center gap-2" style="border-radius: 8px; background-color: #2563eb; border: none; font-size: 0.9rem;">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan Data</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit & Delete for each StockIn item -->
@foreach($stockIns as $item)
    <!-- Modal Edit Stok Masuk -->
    <div class="modal fade" id="editStockInModal{{ $item->id }}" tabindex="-1" aria-labelledby="editStockInModalLabel{{ $item->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 520px;">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden; background: #ffffff;">
                <!-- Modal Header -->
                <div class="modal-header border-0 pb-0 pt-4 px-4 align-items-start">
                    <div>
                        <h5 class="modal-title fw-bold text-dark" id="editStockInModalLabel{{ $item->id }}">Edit Stok Masuk</h5>
                        <p class="text-secondary small mb-0" style="font-size: 0.85rem;">Ubah informasi barang yang masuk ke inventory.</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="{{ route('stock_ins.update', $item->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <!-- Modal Body -->
                    <div class="modal-body p-4 text-start">
                        <!-- Server-side Error Alert -->
                        @if($errors->any() && (session('open_modal') === 'edit_' . $item->id || old('_form_type') === 'edit_' . $item->id))
                            <div class="alert alert-danger py-2.5 px-3 mb-3 border-0 rounded-3 d-flex align-items-start gap-2 small shadow-sm" style="background-color: #fef2f2; color: #dc2626; border-left: 4px solid #ef4444 !important;">
                                <i class="fa-solid fa-triangle-exclamation fs-5 flex-shrink-0 mt-0.5"></i>
                                <div>
                                    @foreach($errors->all() as $error)
                                        <div>{{ $error }}</div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        <!-- Tanggal Masuk -->
                        <div class="mb-3">
                            <label for="edit_date_{{ $item->id }}" class="form-label small fw-medium text-secondary mb-1">Tanggal Masuk <span class="text-danger">*</span></label>
                            <input type="date" name="date" id="edit_date_{{ $item->id }}" class="form-control" value="{{ old('date', \Carbon\Carbon::parse($item->date)->format('Y-m-d')) }}" required style="border-radius: 8px; border-color: #e2e8f0; font-size: 0.9rem;">
                        </div>

                        <!-- Produk -->
                        <div class="mb-3">
                            <label for="edit_product_id_{{ $item->id }}" class="form-label small fw-medium text-secondary mb-1">Produk <span class="text-danger">*</span></label>
                            <select name="product_id" id="edit_product_id_{{ $item->id }}" class="form-select" required onchange="handleProductSelect(this, 'edit_variant_val_{{ $item->id }}', null)" style="border-radius: 8px; border-color: #e2e8f0; font-size: 0.9rem;">
                                @foreach($products as $p)
                                    <option value="{{ $p->id }}" data-variant="{{ $p->color }}, {{ $p->size }}" {{ old('product_id', $item->product_id) == $p->id ? 'selected' : '' }}>
                                        {{ $p->name }} ({{ $p->sku }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Varian -->
                        <div class="mb-3">
                            <label class="form-label small fw-medium text-secondary mb-1">Varian <span class="text-danger">*</span></label>
                            <input type="text" id="edit_variant_val_{{ $item->id }}" class="form-control bg-light" readonly value="{{ $item->product ? $item->product->color . ', ' . $item->product->size : '-' }}" style="border-radius: 8px; border-color: #e2e8f0; font-size: 0.9rem;">
                        </div>

                        <!-- Jumlah -->
                        <div class="mb-3">
                            <label for="edit_quantity_{{ $item->id }}" class="form-label small fw-medium text-secondary mb-1">Jumlah <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="quantity" id="edit_quantity_{{ $item->id }}" class="form-control border-end-0" value="{{ old('quantity', $item->quantity) }}" placeholder="Masukkan jumlah barang masuk" min="1" required style="border-radius: 8px 0 0 8px; border-color: #e2e8f0; font-size: 0.9rem;">
                                <span class="input-group-text bg-white text-secondary pe-3 border-start-0" style="border-radius: 0 8px 8px 0; border-color: #e2e8f0; font-size: 0.85rem;">pcs</span>
                            </div>
                            <small class="text-secondary d-block mt-1" style="font-size: 11px;">Jumlah harus berupa angka lebih dari 0.</small>
                        </div>

                        <!-- Keterangan -->
                        <div class="mb-2">
                            <label for="edit_notes_{{ $item->id }}" class="form-label small fw-medium text-secondary mb-1">Keterangan</label>
                            <textarea name="notes" id="edit_notes_{{ $item->id }}" rows="3" class="form-control" placeholder="Masukkan keterangan (opsional)" maxlength="255" oninput="document.getElementById('edit_char_count_{{ $item->id }}').innerText = this.value.length" style="border-radius: 8px; border-color: #e2e8f0; font-size: 0.9rem;">{{ old('notes', $item->notes) }}</textarea>
                            <div class="text-end text-secondary small mt-1" style="font-size: 11px;">
                                <span id="edit_char_count_{{ $item->id }}">{{ strlen($item->notes ?? '') }}</span> / 255
                            </div>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="modal-footer border-0 pt-0 pb-4 px-4 d-flex align-items-center justify-content-between gap-2">
                        <button type="button" class="btn btn-white bg-white border text-dark px-4 py-2 fw-medium" data-bs-dismiss="modal" style="border-radius: 8px; border-color: #e2e8f0 !important; font-size: 0.9rem;">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold d-flex align-items-center gap-2" style="border-radius: 8px; background-color: #2563eb; border: none; font-size: 0.9rem;">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>Update Data</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Delete Stok Masuk -->
    <div class="modal fade" id="deleteStockInModal{{ $item->id }}" tabindex="-1" aria-labelledby="deleteStockInModalLabel{{ $item->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden; background: #ffffff;">
                <div class="p-3 text-end pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup" style="font-size: 0.8rem;"></button>
                </div>
                <div class="px-4 pb-4 pt-1 text-center">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 64px; height: 64px; background-color: #fee2e2; border-radius: 50%;">
                        <i class="fa-solid fa-trash-can" style="font-size: 1.75rem; color: #ef4444;"></i>
                    </div>
                    <h4 class="fw-bold text-dark mb-3" style="font-size: 1.35rem;" id="deleteStockInModalLabel{{ $item->id }}">Hapus Catatan Stok Masuk?</h4>
                    <p class="text-secondary small mb-1" style="font-size: 0.9rem;">
                        Apakah Anda yakin ingin menghapus catatan stok masuk untuk
                    </p>
                    <p class="fw-bold text-dark mb-3" style="font-size: 0.95rem;">
                        "{{ $item->product->name ?? 'Produk' }}" (+{{ $item->quantity }} pcs)?
                    </p>
                    <p class="text-danger small mb-0 fw-medium" style="font-size: 0.85rem; color: #ef4444 !important;">
                        Stok produk akan berkurang otomatis sesuai jumlah yang dihapus.
                    </p>
                </div>
                <div class="p-3 px-4 bg-light border-top d-flex align-items-center justify-content-between gap-2" style="background-color: #f8fafc !important; border-color: #f1f5f9 !important;">
                    <button type="button" class="btn btn-white bg-white border text-dark w-50 py-2 fw-semibold" data-bs-dismiss="modal" style="border-radius: 8px; border-color: #e2e8f0 !important; font-size: 0.9rem;">
                        Batal
                    </button>
                    <form action="{{ route('stock_ins.destroy', $item->id) }}" method="POST" class="w-50 m-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100 py-2 fw-semibold d-flex align-items-center justify-content-center gap-2" style="border-radius: 8px; background-color: #ef4444; border: none; font-size: 0.9rem;">
                            <i class="fa-solid fa-trash-can" style="font-size: 0.85rem;"></i>
                            <span>Ya, Hapus</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach

<script>
    function handleProductSelect(selectElem, variantTargetId, infoBoxId) {
        const selectedOpt = selectElem.options[selectElem.selectedIndex];
        const variantVal = selectedOpt ? selectedOpt.getAttribute('data-variant') : '';
        const variantInput = document.getElementById(variantTargetId);
        
        if (variantInput) {
            variantInput.value = variantVal || '-';
        }

        if (infoBoxId) {
            const infoBox = document.getElementById(infoBoxId);
            if (infoBox) {
                if (selectElem.value) {
                    infoBox.classList.add('d-none');
                } else {
                    infoBox.classList.remove('d-none');
                }
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        @if(session('open_modal') && str_starts_with(session('open_modal'), 'edit_'))
            var modalId = "editStockInModal" + "{{ str_replace('edit_', '', session('open_modal')) }}";
            var editModalElem = document.getElementById(modalId);
            if (editModalElem) {
                var editModal = new bootstrap.Modal(editModalElem);
                editModal.show();
            }
        @endif
    });
</script>
@endsection
