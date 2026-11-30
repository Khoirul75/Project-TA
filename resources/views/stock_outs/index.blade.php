@extends('layouts.app')

@section('title', 'Stok Keluar')

@section('content')
<!-- Page Header & Breadcrumb -->
<div class="mb-4">
    <h3 class="fw-bold text-dark mb-1"><i class="fa-solid fa-upload me-2 text-danger"></i>Stok Keluar</h3>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small text-secondary">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none text-secondary">Dashboard</a></li>
            <li class="breadcrumb-item active text-secondary" aria-current="page">Stok Keluar</li>
        </ol>
    </nav>
</div>

<!-- Main Container Card -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 16px; overflow: hidden; background: #ffffff;">
    <div class="card-body p-4">
        <!-- Toolbar: Search/Filter (Left) & Add Button (Right) -->
        <form method="GET" action="{{ route('stock_outs.index') }}" class="mb-4">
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
                                <span class="fw-bold text-dark"><i class="fa-solid fa-sliders me-1 text-primary"></i> Filter Stok Keluar</span>
                                @if($search || $productId || $startDate || $endDate)
                                    <a href="{{ route('stock_outs.index') }}" class="text-decoration-none text-danger small fw-semibold" style="font-size: 0.8rem;">Reset All</a>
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
                        <a href="{{ route('stock_outs.index') }}" class="btn btn-link text-secondary text-decoration-none small ms-1">Reset</a>
                    @endif
                </div>

                <!-- Tambah Stok Keluar Button (Right) -->
                <div>
                    <button type="button" class="btn btn-danger fw-semibold px-3 py-2 shadow-sm d-flex align-items-center gap-2" style="background-color: #dc2626; border: none; border-radius: 10px; font-size: 0.9rem;" data-bs-toggle="modal" data-bs-target="#createStockOutModal">
                        <i class="fa-solid fa-plus"></i>
                        <span>Tambah Stok Keluar</span>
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
                        <th class="py-3 text-secondary fw-semibold">Jenis</th>
                        <th class="py-3 text-secondary fw-semibold text-center">Jumlah</th>
                        <th class="py-3 text-secondary fw-semibold">Keterangan</th>
                        <th class="py-3 pe-3 text-secondary fw-semibold text-center" style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stockOuts as $item)
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td class="py-3 px-3 text-center text-secondary">
                                {{ $loop->iteration + ($stockOuts->currentPage() - 1) * $stockOuts->perPage() }}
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
                            <td class="py-3">
                                @if(($item->type ?? 'sale') === 'sale')
                                    <span class="badge bg-primary px-2.5 py-1 font-sans" style="font-size: 0.775rem; border-radius: 6px;">🛒 Penjualan</span>
                                @elseif($item->type === 'damage')
                                    <span class="badge bg-danger px-2.5 py-1 font-sans" style="font-size: 0.775rem; border-radius: 6px;">⚠️ Rusak</span>
                                @elseif($item->type === 'gift')
                                    <span class="badge bg-warning text-dark px-2.5 py-1 font-sans" style="font-size: 0.775rem; border-radius: 6px;">🎁 Hadiah</span>
                                @elseif($item->type === 'other')
                                    <span class="badge bg-dark px-2.5 py-1 font-sans" style="font-size: 0.775rem; border-radius: 6px;">📦 Lainnya</span>
                                @else
                                    <span class="badge bg-secondary px-2.5 py-1 font-sans" style="font-size: 0.775rem; border-radius: 6px;">🔄 Penyesuaian</span>
                                @endif
                            </td>
                            <td class="py-3 text-center">
                                <span class="badge px-3 py-1.5 fw-semibold" style="background-color: #fee2e2; color: #b91c1c; border-radius: 6px; font-size: 0.85rem;">
                                    {{ $item->quantity }}
                                </span>
                            </td>
                            <td class="py-3 text-secondary">
                                {{ $item->notes ?: '-' }}
                            </td>
                            <td class="py-3 pe-3 text-center">
                                <div class="d-flex align-items-center justify-content-center gap-1">
                                    <!-- Edit Button -->
                                    <button type="button" class="btn btn-primary btn-sm d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px; border-radius: 8px; background-color: #2563eb; border: none;" data-bs-toggle="modal" data-bs-target="#editStockOutModal{{ $item->id }}" title="Edit Catatan Stok Keluar">
                                        <i class="fa-solid fa-pen" style="font-size: 11px;"></i>
                                    </button>
                                    <!-- Delete Button -->
                                    <button type="button" class="btn btn-danger btn-sm d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px; border-radius: 8px; background-color: #ef4444; border: none;" data-bs-toggle="modal" data-bs-target="#deleteStockOutModal{{ $item->id }}" title="Hapus Catatan Stok Keluar">
                                        <i class="fa-solid fa-trash" style="font-size: 11px;"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-box-open fs-2 mb-2"></i>
                                <p class="mb-0">Belum ada catatan stok keluar.</p>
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
            Menampilkan {{ $stockOuts->firstItem() ?? 0 }} - {{ $stockOuts->lastItem() ?? 0 }} dari {{ $stockOuts->total() }} data
        </div>
    </div>
</div>

<!-- Modal Tambah Stok Keluar -->
<div class="modal fade" id="createStockOutModal" tabindex="-1" aria-labelledby="createStockOutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 520px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden; background: #ffffff;">
            <!-- Modal Header -->
            <div class="modal-header border-0 pb-0 pt-4 px-4 align-items-start">
                <div>
                    <h5 class="modal-title fw-bold text-dark" id="createStockOutModalLabel">Tambah Stok Keluar</h5>
                    <p class="text-secondary small mb-0" style="font-size: 0.85rem;">Isi informasi barang yang keluar dari inventory.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('stock_outs.store') }}" method="POST" id="createStockOutForm" onsubmit="return checkCreateStockOutSubmit(event)">
                @csrf
                <input type="hidden" name="_form_type" value="create">

                <!-- Modal Body -->
                <div class="modal-body p-4 text-start">
                    <!-- Server-side Error Alert -->
                    @if($errors->any() && (session('open_modal') === 'create' || old('_form_type') === 'create'))
                        <div class="alert alert-danger py-2.5 px-3 mb-3 border-0 rounded-3 d-flex align-items-start gap-2 small shadow-sm" style="background-color: #fef2f2; color: #dc2626; border-left: 4px solid #ef4444 !important;">
                            <i class="fa-solid fa-triangle-exclamation fs-5 flex-shrink-0 mt-0.5"></i>
                            <div>
                                @foreach($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Client-side Dynamic Stock Warning Alert -->
                    <div id="create_stock_warning_out" class="alert alert-danger py-2.5 px-3 mb-3 border-0 rounded-3 d-none align-items-start gap-2 small shadow-sm" style="background-color: #fef2f2; color: #dc2626; border-left: 4px solid #ef4444 !important;">
                        <i class="fa-solid fa-triangle-exclamation fs-5 flex-shrink-0 mt-0.5" style="color: #dc2626;"></i>
                        <div id="create_stock_warning_text_out">
                            Peringatan: Jumlah stok keluar melebihi stok yang tersedia. Silakan sesuaikan stok yang keluar.
                        </div>
                    </div>

                    <!-- Tanggal Keluar -->
                    <div class="mb-3">
                        <label for="create_date" class="form-label small fw-medium text-secondary mb-1">Tanggal Keluar <span class="text-danger">*</span></label>
                        <input type="date" name="date" id="create_date" class="form-control" value="{{ old('date', date('Y-m-d')) }}" required style="border-radius: 8px; border-color: #e2e8f0; font-size: 0.9rem;">
                    </div>

                    <!-- Produk -->
                    <div class="mb-3">
                        <label for="create_product_id" class="form-label small fw-medium text-secondary mb-1">Produk <span class="text-danger">*</span></label>
                        <select name="product_id" id="create_product_id" class="form-select" required onchange="handleProductSelectOut(this, 'create_variant_val_out', 'create_info_box_out'); validateCreateStockOut();" style="border-radius: 8px; border-color: #e2e8f0; font-size: 0.9rem;">
                            <option value="">Pilih produk...</option>
                            @foreach($products as $p)
                                <option value="{{ $p->id }}" data-variant="{{ $p->color }}, {{ $p->size }}" data-stock="{{ $p->stock }}" data-price="{{ $p->price }}" {{ old('product_id') == $p->id ? 'selected' : '' }}>
                                    {{ $p->name }} ({{ $p->sku }}) - Stok: {{ $p->stock }} pcs {{ $p->stock <= 0 ? '⚠️ (STOK HABIS)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Jenis Stok Keluar -->
                    <div class="mb-3">
                        <label for="create_type" class="form-label small fw-medium text-secondary mb-1">Jenis Stok Keluar <span class="text-danger">*</span></label>
                        <select name="type" id="create_type" class="form-select" required onchange="toggleTypePrice('create_type', 'create_unit_price_group', 'create_unit_price_out', 'create_product_id')" style="border-radius: 8px; border-color: #e2e8f0; font-size: 0.9rem;">
                            <option value="sale" selected>🛒 Penjualan (Masuk Laporan Laba Rugi)</option>
                            <option value="damage">⚠️ Barang Rusak / Cacat</option>
                            <option value="gift">🎁 Hadiah / Sample</option>
                            <option value="adjustment">🔄 Penyesuaian Stok</option>
                            <option value="other">📦 Lainnya</option>
                        </select>
                    </div>

                    <!-- Harga Jual per Unit (Khusus Penjualan) -->
                    <div class="mb-3" id="create_unit_price_group">
                        <label for="create_unit_price_out" class="form-label small fw-medium text-secondary mb-1">Harga Jual per Unit (Rp) <span class="text-secondary small font-normal">(Opsional)</span></label>
                        <div class="input-group">
                            <input type="text" inputmode="numeric" name="unit_price" id="create_unit_price_out" class="form-control border-end-0 price-input" placeholder="Otomatis terisi harga standar" style="border-radius: 8px 0 0 8px; border-color: #e2e8f0; font-size: 0.9rem;">
                            <span class="input-group-text bg-white text-secondary pe-3 border-start-0" style="border-radius: 0 8px 8px 0; border-color: #e2e8f0; font-size: 0.85rem;">Rp</span>
                        </div>
                        <small class="text-secondary d-block mt-1" style="font-size: 11px;">Otomatis terisi harga standar produk, dapat disesuaikan jika ada promo/diskon.</small>
                    </div>

                    <!-- Alert Info -->
                    <div id="create_info_box_out" class="alert alert-info py-2 px-3 small border-0 d-flex align-items-center gap-2 mb-3" style="background-color: #eff6ff; color: #1d4ed8; border-radius: 8px; font-size: 0.825rem;">
                        <i class="fa-solid fa-circle-info"></i>
                        <span>Pilih produk terlebih dahulu untuk menampilkan informasi varian & stok.</span>
                    </div>

                    <!-- Varian -->
                    <div class="mb-3">
                        <label class="form-label small fw-medium text-secondary mb-1">Varian <span class="text-danger">*</span></label>
                        <input type="text" id="create_variant_val_out" class="form-control bg-light" readonly placeholder="Pilih varian produk..." style="border-radius: 8px; border-color: #e2e8f0; font-size: 0.9rem;">
                    </div>

                    <!-- Jumlah -->
                    <div class="mb-3">
                        <label for="create_quantity" class="form-label small fw-medium text-secondary mb-1">Jumlah <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="quantity" id="create_quantity" class="form-control border-end-0" value="{{ old('quantity') }}" placeholder="Masukkan jumlah barang keluar" min="1" required oninput="validateCreateStockOut()" style="border-radius: 8px 0 0 8px; border-color: #e2e8f0; font-size: 0.9rem;">
                            <span class="input-group-text bg-white text-secondary pe-3 border-start-0" style="border-radius: 0 8px 8px 0; border-color: #e2e8f0; font-size: 0.85rem;">pcs</span>
                        </div>
                        <small class="text-secondary d-block mt-1" style="font-size: 11px;">Jumlah tidak boleh melebihi stok produk yang tersedia.</small>
                    </div>

                    <!-- Keterangan -->
                    <div class="mb-2">
                        <label for="create_notes" class="form-label small fw-medium text-secondary mb-1">Keterangan</label>
                        <textarea name="notes" id="create_notes" rows="3" class="form-control" placeholder="Masukkan keterangan (opsional)" maxlength="255" oninput="document.getElementById('create_char_count_out').innerText = this.value.length" style="border-radius: 8px; border-color: #e2e8f0; font-size: 0.9rem;">{{ old('notes') }}</textarea>
                        <div class="text-end text-secondary small mt-1" style="font-size: 11px;">
                            <span id="create_char_count_out">0</span> / 255
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer border-0 pt-0 pb-4 px-4 d-flex align-items-center justify-content-between gap-2">
                    <button type="button" class="btn btn-white bg-white border text-dark px-4 py-2 fw-medium" data-bs-dismiss="modal" style="border-radius: 8px; border-color: #e2e8f0 !important; font-size: 0.9rem;">
                        Batal
                    </button>
                    <button type="submit" id="create_submit_btn_out" class="btn btn-danger px-4 py-2 fw-semibold d-flex align-items-center gap-2" style="border-radius: 8px; background-color: #dc2626; border: none; font-size: 0.9rem;">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan Data</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit & Delete for each StockOut item -->
@foreach($stockOuts as $item)
    <!-- Modal Edit Stok Keluar -->
    <div class="modal fade" id="editStockOutModal{{ $item->id }}" tabindex="-1" aria-labelledby="editStockOutModalLabel{{ $item->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 520px;">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden; background: #ffffff;">
                <!-- Modal Header -->
                <div class="modal-header border-0 pb-0 pt-4 px-4 align-items-start">
                    <div>
                        <h5 class="modal-title fw-bold text-dark" id="editStockOutModalLabel{{ $item->id }}">Edit Stok Keluar</h5>
                        <p class="text-secondary small mb-0" style="font-size: 0.85rem;">Ubah informasi barang yang keluar dari inventory.</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="{{ route('stock_outs.update', $item->id) }}" method="POST" id="editStockOutForm{{ $item->id }}" onsubmit="return checkEditStockOutSubmit(event, {{ $item->id }}, {{ $item->product_id }}, {{ $item->quantity }})">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="_form_type" value="edit_{{ $item->id }}">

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

                        <!-- Client-side Dynamic Stock Warning Alert -->
                        <div id="edit_stock_warning_out_{{ $item->id }}" class="alert alert-danger py-2.5 px-3 mb-3 border-0 rounded-3 d-none align-items-start gap-2 small shadow-sm" style="background-color: #fef2f2; color: #dc2626; border-left: 4px solid #ef4444 !important;">
                            <i class="fa-solid fa-triangle-exclamation fs-5 flex-shrink-0 mt-0.5" style="color: #dc2626;"></i>
                            <div id="edit_stock_warning_text_out_{{ $item->id }}">
                                Peringatan: Jumlah stok keluar melebihi stok yang tersedia. Silakan sesuaikan stok yang keluar.
                            </div>
                        </div>

                        <!-- Tanggal Keluar -->
                        <div class="mb-3">
                            <label for="edit_date_out_{{ $item->id }}" class="form-label small fw-medium text-secondary mb-1">Tanggal Keluar <span class="text-danger">*</span></label>
                            <input type="date" name="date" id="edit_date_out_{{ $item->id }}" class="form-control" value="{{ old('date', \Carbon\Carbon::parse($item->date)->format('Y-m-d')) }}" required style="border-radius: 8px; border-color: #e2e8f0; font-size: 0.9rem;">
                        </div>

                        <!-- Produk -->
                        <div class="mb-3">
                            <label for="edit_product_id_out_{{ $item->id }}" class="form-label small fw-medium text-secondary mb-1">Produk <span class="text-danger">*</span></label>
                            <select name="product_id" id="edit_product_id_out_{{ $item->id }}" class="form-select" required onchange="handleProductSelectOut(this, 'edit_variant_val_out_{{ $item->id }}', null); validateEditStockOut({{ $item->id }}, {{ $item->product_id }}, {{ $item->quantity }});" style="border-radius: 8px; border-color: #e2e8f0; font-size: 0.9rem;">
                                @foreach($products as $p)
                                    <option value="{{ $p->id }}" data-variant="{{ $p->color }}, {{ $p->size }}" data-stock="{{ $p->stock }}" {{ old('product_id', $item->product_id) == $p->id ? 'selected' : '' }}>
                                        {{ $p->name }} ({{ $p->sku }}) - Stok: {{ $p->stock }} pcs {{ $p->stock <= 0 ? '⚠️ (STOK HABIS)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Jenis Stok Keluar -->
                        <div class="mb-3">
                            <label for="edit_type_out_{{ $item->id }}" class="form-label small fw-medium text-secondary mb-1">Jenis Stok Keluar <span class="text-danger">*</span></label>
                            <select name="type" id="edit_type_out_{{ $item->id }}" class="form-select" required onchange="toggleTypePrice('edit_type_out_{{ $item->id }}', 'edit_unit_price_group_{{ $item->id }}', 'edit_unit_price_out_{{ $item->id }}', 'edit_product_id_out_{{ $item->id }}')" style="border-radius: 8px; border-color: #e2e8f0; font-size: 0.9rem;">
                                <option value="sale" {{ old('type', $item->type ?? 'sale') == 'sale' ? 'selected' : '' }}>🛒 Penjualan (Masuk Laporan Laba Rugi)</option>
                                <option value="damage" {{ old('type', $item->type) == 'damage' ? 'selected' : '' }}>⚠️ Barang Rusak / Cacat</option>
                                <option value="gift" {{ old('type', $item->type) == 'gift' ? 'selected' : '' }}>🎁 Hadiah / Sample</option>
                                <option value="adjustment" {{ old('type', $item->type) == 'adjustment' ? 'selected' : '' }}>🔄 Penyesuaian Stok</option>
                                <option value="other" {{ old('type', $item->type) == 'other' ? 'selected' : '' }}>📦 Lainnya</option>
                            </select>
                        </div>

                        <!-- Harga Jual per Unit -->
                        <div class="mb-3" id="edit_unit_price_group_{{ $item->id }}" style="display: {{ old('type', $item->type ?? 'sale') == 'sale' ? 'block' : 'none' }};">
                            <label for="edit_unit_price_out_{{ $item->id }}" class="form-label small fw-medium text-secondary mb-1">Harga Jual per Unit (Rp) <span class="text-secondary small font-normal">(Opsional)</span></label>
                            <div class="input-group">
                                <input type="text" inputmode="numeric" name="unit_price" id="edit_unit_price_out_{{ $item->id }}" class="form-control border-end-0 price-input" value="{{ old('unit_price', $item->unit_price > 0 ? $item->unit_price : ($item->product->price ?? '')) }}" placeholder="Harga standar produk" style="border-radius: 8px 0 0 8px; border-color: #e2e8f0; font-size: 0.9rem;">
                                <span class="input-group-text bg-white text-secondary pe-3 border-start-0" style="border-radius: 0 8px 8px 0; border-color: #e2e8f0; font-size: 0.85rem;">Rp</span>
                            </div>
                        </div>

                        <!-- Varian -->
                        <div class="mb-3">
                            <label class="form-label small fw-medium text-secondary mb-1">Varian <span class="text-danger">*</span></label>
                            <input type="text" id="edit_variant_val_out_{{ $item->id }}" class="form-control bg-light" readonly value="{{ $item->product ? $item->product->color . ', ' . $item->product->size : '-' }}" style="border-radius: 8px; border-color: #e2e8f0; font-size: 0.9rem;">
                        </div>

                        <!-- Jumlah -->
                        <div class="mb-3">
                            <label for="edit_quantity_out_{{ $item->id }}" class="form-label small fw-medium text-secondary mb-1">Jumlah <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="quantity" id="edit_quantity_out_{{ $item->id }}" class="form-control border-end-0" value="{{ old('quantity', $item->quantity) }}" placeholder="Jumlah barang keluar" min="1" required oninput="validateEditStockOut({{ $item->id }}, {{ $item->product_id }}, {{ $item->quantity }})" style="border-radius: 8px 0 0 8px; border-color: #e2e8f0; font-size: 0.9rem;">
                                <span class="input-group-text bg-white text-secondary pe-3 border-start-0" style="border-radius: 0 8px 8px 0; border-color: #e2e8f0; font-size: 0.85rem;">pcs</span>
                            </div>
                        </div>

                        <!-- Keterangan -->
                        <div class="mb-2">
                            <label for="edit_notes_out_{{ $item->id }}" class="form-label small fw-medium text-secondary mb-1">Keterangan</label>
                            <textarea name="notes" id="edit_notes_out_{{ $item->id }}" rows="3" class="form-control" placeholder="Masukkan keterangan (opsional)" maxlength="255" oninput="document.getElementById('edit_char_count_out_{{ $item->id }}').innerText = this.value.length" style="border-radius: 8px; border-color: #e2e8f0; font-size: 0.9rem;">{{ old('notes', $item->notes) }}</textarea>
                            <div class="text-end text-secondary small mt-1" style="font-size: 11px;">
                                <span id="edit_char_count_out_{{ $item->id }}">{{ strlen($item->notes ?? '') }}</span> / 255
                            </div>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="modal-footer border-0 pt-0 pb-4 px-4 d-flex align-items-center justify-content-between gap-2">
                        <button type="button" class="btn btn-white bg-white border text-dark px-4 py-2 fw-medium" data-bs-dismiss="modal" style="border-radius: 8px; border-color: #e2e8f0 !important; font-size: 0.9rem;">
                            Batal
                        </button>
                        <button type="submit" id="edit_submit_btn_out_{{ $item->id }}" class="btn btn-danger px-4 py-2 fw-semibold d-flex align-items-center gap-2" style="border-radius: 8px; background-color: #dc2626; border: none; font-size: 0.9rem;">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>Update Data</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Delete Stok Keluar -->
    <div class="modal fade" id="deleteStockOutModal{{ $item->id }}" tabindex="-1" aria-labelledby="deleteStockOutModalLabel{{ $item->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden; background: #ffffff;">
                <div class="p-3 text-end pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup" style="font-size: 0.8rem;"></button>
                </div>
                <div class="px-4 pb-4 pt-1 text-center">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 64px; height: 64px; background-color: #fee2e2; border-radius: 50%;">
                        <i class="fa-solid fa-trash-can" style="font-size: 1.75rem; color: #ef4444;"></i>
                    </div>
                    <h4 class="fw-bold text-dark mb-3" style="font-size: 1.35rem;" id="deleteStockOutModalLabel{{ $item->id }}">Hapus Catatan Stok Keluar?</h4>
                    <p class="text-secondary small mb-1" style="font-size: 0.9rem;">
                        Apakah Anda yakin ingin menghapus catatan stok keluar untuk
                    </p>
                    <p class="fw-bold text-dark mb-3" style="font-size: 0.95rem;">
                        "{{ $item->product->name ?? 'Produk' }}" (-{{ $item->quantity }} pcs)?
                    </p>
                    <p class="text-danger small mb-0 fw-medium" style="font-size: 0.85rem; color: #ef4444 !important;">
                        Stok produk akan bertambah kembali otomatis sesuai jumlah yang dihapus.
                    </p>
                </div>
                <div class="p-3 px-4 bg-light border-top d-flex align-items-center justify-content-between gap-2" style="background-color: #f8fafc !important; border-color: #f1f5f9 !important;">
                    <button type="button" class="btn btn-white bg-white border text-dark w-50 py-2 fw-semibold" data-bs-dismiss="modal" style="border-radius: 8px; border-color: #e2e8f0 !important; font-size: 0.9rem;">
                        Batal
                    </button>
                    <form action="{{ route('stock_outs.destroy', $item->id) }}" method="POST" class="w-50 m-0">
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
    function formatRupiah(val) {
        if (!val && val !== 0) return '';
        let numStr = val.toString().replace(/[^0-9]/g, '');
        return numStr.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function toggleTypePrice(typeSelectId, groupPriceId, priceInputId, productSelectId) {
        const typeSelect = document.getElementById(typeSelectId);
        const groupPrice = document.getElementById(groupPriceId);
        const priceInput = document.getElementById(priceInputId);
        const productSelect = document.getElementById(productSelectId);

        if (!typeSelect || !groupPrice || !priceInput) return;

        if (typeSelect.value !== 'sale') {
            groupPrice.style.display = 'none';
            priceInput.value = '';
        } else {
            groupPrice.style.display = 'block';
            if (productSelect && !priceInput.value) {
                const opt = productSelect.options[productSelect.selectedIndex];
                if (opt && opt.getAttribute('data-price')) {
                    priceInput.value = formatRupiah(opt.getAttribute('data-price'));
                }
            }
        }
    }

    function handleProductSelectOut(selectElem, variantTargetId, infoBoxId) {
        const selectedOpt = selectElem.options[selectElem.selectedIndex];
        const variantVal = selectedOpt ? selectedOpt.getAttribute('data-variant') : '';
        const priceVal = selectedOpt ? selectedOpt.getAttribute('data-price') : '';
        const variantInput = document.getElementById(variantTargetId);
        const priceInput = document.getElementById('create_unit_price_out');
        const typeSelect = document.getElementById('create_type');
        
        if (variantInput) {
            variantInput.value = variantVal || '-';
        }

        if (priceInput && priceVal && typeSelect && typeSelect.value === 'sale') {
            priceInput.value = formatRupiah(priceVal);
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

    function validateCreateStockOut() {
        const productSelect = document.getElementById('create_product_id');
        const qtyInput = document.getElementById('create_quantity');
        const warningBox = document.getElementById('create_stock_warning_out');
        const warningText = document.getElementById('create_stock_warning_text_out');
        const submitBtn = document.getElementById('create_submit_btn_out');

        if (!productSelect || !qtyInput) return true;

        const selectedOpt = productSelect.options[productSelect.selectedIndex];
        if (!selectedOpt || !selectedOpt.value) {
            if (warningBox) warningBox.classList.add('d-none');
            if (submitBtn) submitBtn.disabled = false;
            qtyInput.classList.remove('is-invalid');
            return true;
        }

        const stock = parseInt(selectedOpt.getAttribute('data-stock')) || 0;
        const inputQty = parseInt(qtyInput.value) || 0;

        if (stock <= 0) {
            if (warningBox) warningBox.classList.remove('d-none');
            if (warningText) warningText.innerHTML = '<strong>Peringatan!</strong> Stok produk ini sudah habis (0 pcs). Tidak dapat mencatat stok keluar.';
            if (submitBtn) submitBtn.disabled = true;
            qtyInput.classList.add('is-invalid');
            return false;
        } else if (inputQty > stock) {
            if (warningBox) warningBox.classList.remove('d-none');
            if (warningText) warningText.innerHTML = `<strong>Peringatan!</strong> Jumlah stok keluar (${inputQty} pcs) melebihi stok yang tersedia (${stock} pcs). Silakan sesuaikan jumlah stok keluar.`;
            if (submitBtn) submitBtn.disabled = true;
            qtyInput.classList.add('is-invalid');
            return false;
        } else {
            if (warningBox) warningBox.classList.add('d-none');
            if (submitBtn) submitBtn.disabled = false;
            qtyInput.classList.remove('is-invalid');
            return true;
        }
    }

    function checkCreateStockOutSubmit(e) {
        if (!validateCreateStockOut()) {
            if (e) e.preventDefault();
            return false;
        }
        return true;
    }

    function validateEditStockOut(itemId, originalProductId, originalQty) {
        const productSelect = document.getElementById('edit_product_id_out_' + itemId);
        const qtyInput = document.getElementById('edit_quantity_out_' + itemId);
        const warningBox = document.getElementById('edit_stock_warning_out_' + itemId);
        const warningText = document.getElementById('edit_stock_warning_text_out_' + itemId);
        const submitBtn = document.getElementById('edit_submit_btn_out_' + itemId);

        if (!productSelect || !qtyInput) return true;

        const selectedOpt = productSelect.options[productSelect.selectedIndex];
        if (!selectedOpt || !selectedOpt.value) {
            if (warningBox) warningBox.classList.add('d-none');
            if (submitBtn) submitBtn.disabled = false;
            qtyInput.classList.remove('is-invalid');
            return true;
        }

        const productStock = parseInt(selectedOpt.getAttribute('data-stock')) || 0;
        const selectedProductId = selectedOpt.value;
        const inputQty = parseInt(qtyInput.value) || 0;

        let effectiveStock = productStock;
        if (selectedProductId == originalProductId) {
            effectiveStock = productStock + originalQty;
        }

        if (effectiveStock <= 0) {
            if (warningBox) warningBox.classList.remove('d-none');
            if (warningText) warningText.innerHTML = '<strong>Peringatan!</strong> Stok produk ini sudah habis (0 pcs). Tidak dapat memperbarui stok keluar.';
            if (submitBtn) submitBtn.disabled = true;
            qtyInput.classList.add('is-invalid');
            return false;
        } else if (inputQty > effectiveStock) {
            if (warningBox) warningBox.classList.remove('d-none');
            if (warningText) warningText.innerHTML = `<strong>Peringatan!</strong> Jumlah stok keluar (${inputQty} pcs) melebihi stok yang tersedia (${effectiveStock} pcs). Silakan sesuaikan jumlah stok keluar.`;
            if (submitBtn) submitBtn.disabled = true;
            qtyInput.classList.add('is-invalid');
            return false;
        } else {
            if (warningBox) warningBox.classList.add('d-none');
            if (submitBtn) submitBtn.disabled = false;
            qtyInput.classList.remove('is-invalid');
            return true;
        }
    }

    function checkEditStockOutSubmit(e, itemId, originalProductId, originalQty) {
        if (!validateEditStockOut(itemId, originalProductId, originalQty)) {
            if (e) e.preventDefault();
            return false;
        }
        return true;
    }

    document.addEventListener('DOMContentLoaded', function() {
        const priceInputs = document.querySelectorAll('.price-input');
        priceInputs.forEach(input => {
            if (input.value) {
                input.value = formatRupiah(input.value);
            }
            input.addEventListener('input', function() {
                let cursor = this.selectionStart;
                let origLen = this.value.length;
                this.value = formatRupiah(this.value);
                let newLen = this.value.length;
                if (cursor) {
                    this.setSelectionRange(cursor + (newLen - origLen), cursor + (newLen - origLen));
                }
            });
        });

        // Run validation check on initial load for create modal if product pre-selected
        validateCreateStockOut();

        // Auto-open modal if validation errors returned from server
        @if(session('open_modal') === 'create' || ($errors->any() && old('_form_type') === 'create'))
            var createModalElem = document.getElementById('createStockOutModal');
            if (createModalElem) {
                var createModal = new bootstrap.Modal(createModalElem);
                createModal.show();
                validateCreateStockOut();
            }
        @elseif(session('open_modal') && str_starts_with(session('open_modal'), 'edit_'))
            var modalId = "editStockOutModal" + "{{ str_replace('edit_', '', session('open_modal')) }}";
            var editModalElem = document.getElementById(modalId);
            if (editModalElem) {
                var editModal = new bootstrap.Modal(editModalElem);
                editModal.show();
            }
        @elseif($errors->any() && old('_form_type') && str_starts_with(old('_form_type'), 'edit_'))
            var modalId = "editStockOutModal" + "{{ str_replace('edit_', '', old('_form_type')) }}";
            var editModalElem = document.getElementById(modalId);
            if (editModalElem) {
                var editModal = new bootstrap.Modal(editModalElem);
                editModal.show();
            }
        @endif
    });
</script>
@endsection
