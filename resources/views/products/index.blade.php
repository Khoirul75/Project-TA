@extends('layouts.app')

@section('title', 'Data Produk')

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
            return '<span class="d-inline-block rounded-circle me-2" style="width: 12px; height: 12px; background-color: '.$hex.'; '.$border.' vertical-align: middle;"></span>';
        }
    }
@endphp

<!-- Page Title & Breadcrumb -->
<div class="mb-4">
    <h3 class="fw-bold text-dark mb-1"><i class="fa-solid fa-box me-2 text-primary"></i>Data Produk</h3>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small text-secondary">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" class="text-decoration-none text-secondary">Dashboard</a></li>
            <li class="breadcrumb-item active text-secondary" aria-current="page">Data Produk</li>
        </ol>
    </nav>
</div>

<!-- Search, Filter & Add Button Bar -->
<form method="GET" action="{{ route('products.index') }}" class="mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-2 flex-grow-1 flex-sm-grow-0" style="max-width: 600px;">
            <!-- Search Input -->
            <div class="input-group flex-grow-1" style="max-width: 320px;">
                <span class="input-group-text bg-white border-end-0 text-secondary ps-3" style="border-radius: 10px 0 0 10px; border-color: #e2e8f0;">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" name="search" class="form-control border-start-0 ps-2" placeholder="Cari produk berdasarkan nama atau SKU..." value="{{ $search }}" style="border-radius: 0 10px 10px 0; border-color: #e2e8f0; font-size: 0.9rem;">
            </div>

            <!-- Filter Dropdown Button -->
            <div class="dropdown">
                <button type="button" class="btn btn-white border bg-white text-secondary px-3 py-2 fw-medium d-flex align-items-center gap-2 {{ ($category || $size || $stockStatus) ? 'border-primary text-primary fw-bold' : '' }}" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" style="border-radius: 10px; border-color: #e2e8f0 !important; font-size: 0.9rem;">
                    <i class="fa-solid fa-filter" style="font-size: 0.85rem;"></i>
                    <span>Filter</span>
                    @if($category || $size || $stockStatus)
                        <span class="badge bg-primary rounded-circle p-1" style="width: 8px; height: 8px;"></span>
                    @endif
                    <i class="fa-solid fa-chevron-down" style="font-size: 0.75rem;"></i>
                </button>

                <!-- Filter Dropdown Menu -->
                <div class="dropdown-menu dropdown-menu-start p-3 shadow-lg border-0" style="width: 300px; border-radius: 12px; font-size: 0.875rem;">
                    <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                        <span class="fw-bold text-dark"><i class="fa-solid fa-sliders me-1 text-primary"></i> Filter Data</span>
                        @if($search || $category || $size || $stockStatus)
                            <a href="{{ route('products.index') }}" class="text-decoration-none text-danger small fw-semibold" style="font-size: 0.8rem;">Reset All</a>
                        @endif
                    </div>

                    <!-- Filter Kategori -->
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary mb-1">Kategori Produk</label>
                        <select name="category" class="form-select form-select-sm" style="border-radius: 8px; border-color: #cbd5e1;">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ $category == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filter Ukuran -->
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary mb-1">Ukuran</label>
                        <select name="size" class="form-select form-select-sm" style="border-radius: 8px; border-color: #cbd5e1;">
                            <option value="">Semua Ukuran</option>
                            @foreach(['S', 'M', 'L', 'XL', 'XXL', 'All Size'] as $s)
                                <option value="{{ $s }}" {{ $size == $s ? 'selected' : '' }}>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filter Status Stok -->
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary mb-1">Status Stok</label>
                        <select name="stock_status" class="form-select form-select-sm" style="border-radius: 8px; border-color: #cbd5e1;">
                            <option value="">Semua Status Stok</option>
                            <option value="normal" {{ $stockStatus == 'normal' ? 'selected' : '' }}>Stok Normal / Cukup</option>
                            <option value="low" {{ $stockStatus == 'low' ? 'selected' : '' }}>Stok Menipis (<= Batas Min)</option>
                            <option value="empty" {{ $stockStatus == 'empty' ? 'selected' : '' }}>Stok Habis (0)</option>
                        </select>
                    </div>

                    <div class="pt-1">
                        <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold py-2" style="border-radius: 8px; background-color: #2563eb; border: none;">
                            Terapkan Filter
                        </button>
                    </div>
                </div>
            </div>

            @if($search || $category || $size || $stockStatus)
                <a href="{{ route('products.index') }}" class="btn btn-link text-secondary text-decoration-none small ms-1">Reset</a>
            @endif
        </div>

        <!-- Tambah Produk Button -->
        <div>
            <a href="{{ route('products.create') }}" class="btn btn-primary fw-semibold px-3 py-2 shadow-sm d-flex align-items-center gap-2" style="background-color: #2563eb; border: none; border-radius: 10px; font-size: 0.9rem;">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Produk</span>
            </a>
        </div>
    </div>
</form>

<!-- Products Table Card -->
<div class="card border-0 shadow-sm" style="border-radius: 14px; overflow: hidden;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.875rem;">
                <thead style="background-color: #f8fafc; border-bottom: 2px solid #f1f5f9;">
                    <tr class="text-secondary small fw-semibold">
                        <th class="py-3 px-3 text-center" style="width: 50px;">No</th>
                        <th class="py-3 px-2">SKU</th>
                        <th class="py-3 px-2 text-center" style="width: 75px;">Foto</th>
                        <th class="py-3 px-2">Nama Produk</th>
                        <th class="py-3 px-2">Warna</th>
                        <th class="py-3 px-2 text-center">Ukuran</th>
                        <th class="py-3 px-2">Harga (Rp)</th>
                        <th class="py-3 px-2 text-center">Stok</th>
                        <th class="py-3 px-2 text-center">Stok Minimum</th>
                        <th class="py-3 pe-3 text-center" style="width: 130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $index => $product)
                        <tr style="border-bottom: 1px solid #f1f5f9;">
                            <td class="py-3 px-3 text-center text-secondary">
                                {{ $index + 1 }}
                            </td>
                            <td class="py-3 px-2 fw-medium text-secondary font-monospace">
                                {{ $product->sku }}
                            </td>
                            <td class="py-3 px-2 text-center">
                                <div class="mx-auto d-flex align-items-center justify-content-center border" style="width: 45px; height: 50px; border-radius: 3px; background-color: #f8fafc; overflow: hidden; border-color: #e2e8f0 !important;">
                                    @if($product->photo)
                                        <img src="{{ asset('storage/' . $product->photo) }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                        <i class="fa-solid fa-shirt text-dark fs-5"></i>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3 px-2 fw-semibold text-dark">
                                {{ $product->name }}
                            </td>
                            <td class="py-3 px-2 text-secondary">
                                {!! getColorDot($product->color) !!} {{ $product->color }}
                            </td>
                            <td class="py-3 px-2 text-center text-secondary fw-medium">
                                {{ $product->size }}
                            </td>
                            <td class="py-3 px-2 text-secondary fw-medium">
                                {{ number_format($product->price, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-2 text-center">
                                @if($product->stock <= 0)
                                    <span class="badge px-3 py-1.5 fw-semibold" style="background-color: #fee2e2; color: #b91c1c; border-radius: 6px; font-size: 0.85rem;">{{ $product->stock }}</span>
                                @elseif($product->stock <= $product->min_stock)
                                    <span class="badge px-3 py-1.5 fw-semibold" style="background-color: #fef3c7; color: #b45309; border-radius: 6px; font-size: 0.85rem;">{{ $product->stock }}</span>
                                @else
                                    <span class="badge px-3 py-1.5 fw-semibold" style="background-color: #dcfce7; color: #15803d; border-radius: 6px; font-size: 0.85rem;">{{ $product->stock }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-2 text-center text-secondary fw-medium">
                                {{ $product->min_stock }}
                            </td>
                            <td class="py-3 pe-3 text-center">
                                <div class="d-flex align-items-center justify-content-center gap-1">
                                    <!-- Edit Button -->
                                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary btn-sm d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px; border-radius: 8px; background-color: #2563eb; border: none;" title="Edit Produk">
                                        <i class="fa-solid fa-pen" style="font-size: 11px;"></i>
                                    </a>
                                    <!-- View/Detail Button -->
                                    <button type="button" class="btn btn-warning text-white btn-sm d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px; border-radius: 8px; background-color: #f59e0b; border: none;" data-bs-toggle="modal" data-bs-target="#detailProductModal{{ $product->id }}" title="Lihat Detail">
                                        <i class="fa-solid fa-eye" style="font-size: 11px;"></i>
                                    </button>
                                    <!-- Delete Button -->
                                    <button type="button" class="btn btn-danger btn-sm d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px; border-radius: 8px; background-color: #ef4444; border: none;" data-bs-toggle="modal" data-bs-target="#deleteProductModal{{ $product->id }}" title="Hapus Produk">
                                        <i class="fa-solid fa-trash" style="font-size: 11px;"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-box-open fs-2 mb-2"></i>
                                <p class="mb-0">Belum ada data produk.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Table Footer with Info -->
    <div class="card-footer bg-white border-top-0 py-3 px-4">
        <div class="text-secondary small">
            Menampilkan {{ count($products) }} dari {{ count($products) }} data produk
        </div>
    </div>
</div>

<!-- Modal Detail Produk (Placed outside table to maintain valid HTML markup) -->
@foreach($products as $product)
    <div class="modal fade" id="detailProductModal{{ $product->id }}" tabindex="-1" aria-labelledby="detailProductModalLabel{{ $product->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 580px;">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                <!-- Modal Header -->
                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold text-dark" id="detailProductModalLabel{{ $product->id }}">Detail Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body p-4 text-start">
                    <div class="row g-3">
                        <!-- Left Column: Photo -->
                        <div class="col-sm-5 text-center">
                            <div class="rounded-3 border d-flex align-items-center justify-content-center mx-auto" style="width: 150px; height: 180px; background-color: #f8fafc; overflow: hidden; border-color: #e2e8f0 !important;">
                                @if($product->photo)
                                    <img src="{{ asset('storage/' . $product->photo) }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <i class="fa-solid fa-shirt text-secondary" style="font-size: 3.5rem;"></i>
                                @endif
                            </div>
                        </div>

                        <!-- Right Column: Product Detail Table -->
                        <div class="col-sm-7">
                            <table class="table table-borderless table-sm mb-0" style="font-size: 0.875rem;">
                                <tbody>
                                    <tr>
                                        <td class="text-secondary ps-0 py-1.5" style="width: 130px;">SKU</td>
                                        <td class="text-secondary py-1.5" style="width: 10px;">:</td>
                                        <td class="fw-semibold text-dark py-1.5 font-monospace">{{ $product->sku }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary ps-0 py-1.5">Nama Produk</td>
                                        <td class="text-secondary py-1.5">:</td>
                                        <td class="fw-semibold text-dark py-1.5">{{ $product->name }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary ps-0 py-1.5">Harga Modal</td>
                                        <td class="text-secondary py-1.5">:</td>
                                        <td class="fw-semibold text-dark py-1.5">Rp {{ number_format($product->cost_price ?? 0, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary ps-0 py-1.5">Harga Jual</td>
                                        <td class="text-secondary py-1.5">:</td>
                                        <td class="fw-semibold text-dark py-1.5">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary ps-0 py-1.5">Warna</td>
                                        <td class="text-secondary py-1.5">:</td>
                                        <td class="fw-medium text-dark py-1.5">{!! getColorDot($product->color) !!} {{ $product->color }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary ps-0 py-1.5">Ukuran</td>
                                        <td class="text-secondary py-1.5">:</td>
                                        <td class="fw-semibold text-dark py-1.5">{{ $product->size }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary ps-0 py-1.5">Stok</td>
                                        <td class="text-secondary py-1.5">:</td>
                                        <td class="py-1.5">
                                            @if($product->stock <= 0)
                                                <span class="badge px-2.5 py-1 fw-semibold" style="background-color: #fee2e2; color: #b91c1c; border-radius: 6px;">{{ $product->stock }}</span>
                                            @elseif($product->stock <= $product->min_stock)
                                                <span class="badge px-2.5 py-1 fw-semibold" style="background-color: #fef3c7; color: #b45309; border-radius: 6px;">{{ $product->stock }}</span>
                                            @else
                                                <span class="badge px-2.5 py-1 fw-semibold" style="background-color: #dcfce7; color: #15803d; border-radius: 6px;">{{ $product->stock }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary ps-0 py-1.5">Stok Minimum</td>
                                        <td class="text-secondary py-1.5">:</td>
                                        <td class="py-1.5">
                                            <span class="badge px-2.5 py-1 fw-semibold" style="background-color: #fef3c7; color: #b45309; border-radius: 6px;">{{ $product->min_stock }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary ps-0 py-1.5">Dibuat Pada</td>
                                        <td class="text-secondary py-1.5">:</td>
                                        <td class="text-dark py-1.5">{{ $product->created_at ? $product->created_at->translatedFormat('d M Y H:i') : '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary ps-0 py-1.5">Terakhir Diupdate</td>
                                        <td class="text-secondary py-1.5">:</td>
                                        <td class="text-dark py-1.5">{{ $product->updated_at ? $product->updated_at->translatedFormat('d M Y H:i') : '-' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <hr class="my-4 opacity-100" style="border-top: 2px solid #cbd5e1;">

                    <!-- Informasi Lain -->
                    <h6 class="fw-bold text-dark mb-3 fs-6">Informasi Lain</h6>
                    <table class="table table-borderless table-sm mb-0" style="font-size: 0.875rem;">
                        <tbody>
                            <tr>
                                <td class="text-secondary ps-0 py-1.5" style="width: 130px;">Deskripsi</td>
                                <td class="text-secondary py-1.5" style="width: 10px;">:</td>
                                <td class="text-dark py-1.5">{{ $product->description ?: '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-secondary ps-0 py-1.5">Kategori</td>
                                <td class="text-secondary py-1.5">:</td>
                                <td class="text-dark py-1.5">{{ $product->category ?: '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-secondary ps-0 py-1.5">Status</td>
                                <td class="text-secondary py-1.5">:</td>
                                <td class="py-1.5">
                                    @if($product->stock <= 0)
                                        <span class="badge px-3 py-1 fw-semibold" style="background-color: #fee2e2; color: #b91c1c; border-radius: 6px;">Stok Habis</span>
                                    @elseif($product->stock <= $product->min_stock)
                                        <span class="badge px-3 py-1 fw-semibold" style="background-color: #fef3c7; color: #b45309; border-radius: 6px;">Stok Menipis</span>
                                    @else
                                        <span class="badge px-3 py-1 fw-semibold" style="background-color: #dcfce7; color: #15803d; border-radius: 6px;">Tersedia</span>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer border-0 pt-0 pb-4 px-4">
                    <button type="button" class="btn btn-light text-secondary px-4 py-2 fw-medium" data-bs-dismiss="modal" style="border-radius: 8px; background-color: #f1f5f9; border: none; font-size: 0.875rem;">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus Produk -->
    <div class="modal fade" id="deleteProductModal{{ $product->id }}" tabindex="-1" aria-labelledby="deleteProductModalLabel{{ $product->id }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden; background: #ffffff;">
                <!-- Header Close Button -->
                <div class="p-3 text-end pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup" style="font-size: 0.8rem;"></button>
                </div>

                <!-- Modal Body -->
                <div class="px-4 pb-4 pt-1 text-center">
                    <!-- Red Trash Icon Circle -->
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 64px; height: 64px; background-color: #fee2e2; border-radius: 50%;">
                        <i class="fa-solid fa-trash-can" style="font-size: 1.75rem; color: #ef4444;"></i>
                    </div>

                    <!-- Title -->
                    <h4 class="fw-bold text-dark mb-3" style="font-size: 1.35rem;" id="deleteProductModalLabel{{ $product->id }}">Hapus Produk?</h4>

                    <!-- Subtitle / Product Details -->
                    <p class="text-secondary small mb-1" style="font-size: 0.9rem;">
                        Apakah Anda yakin ingin menghapus produk
                    </p>
                    <p class="fw-bold text-dark mb-3" style="font-size: 0.95rem;">
                        "{{ $product->name }} ({{ $product->sku }})"?
                    </p>

                    <!-- Warning Subtext -->
                    <p class="text-danger small mb-0 fw-medium" style="font-size: 0.85rem; color: #ef4444 !important;">
                        Data yang dihapus tidak dapat dikembalikan.
                    </p>
                </div>

                <!-- Modal Footer Area -->
                <div class="p-3 px-4 bg-light border-top d-flex align-items-center justify-content-between gap-2" style="background-color: #f8fafc !important; border-color: #f1f5f9 !important;">
                    <button type="button" class="btn btn-white bg-white border text-dark w-50 py-2 fw-semibold" data-bs-dismiss="modal" style="border-radius: 8px; border-color: #e2e8f0 !important; font-size: 0.9rem;">
                        Batal
                    </button>
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="w-50 m-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger w-100 py-2 fw-semibold d-flex align-items-center justify-content-center gap-2" style="border-radius: 8px; background-color: #ef4444; border: none; font-size: 0.9rem;">
                            <i class="fa-solid fa-trash-can" style="font-size: 0.85rem;"></i>
                            <span>Ya, Hapus Produk</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach
@endsection
