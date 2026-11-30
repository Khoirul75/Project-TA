@extends('layouts.app')

@section('title', 'Catat Stok Keluar')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h3 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-upload me-2 text-danger"></i>Input Stok Keluar</h3>
            <a href="{{ route('stock_outs.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('stock_outs.store') }}">
                    @csrf

                    <!-- Server-side Error Alert -->
                    @if($errors->any())
                        <div class="alert alert-danger py-2.5 px-3 mb-3 border-0 rounded-3 d-flex align-items-start gap-2 small shadow-sm">
                            <i class="fa-solid fa-triangle-exclamation fs-5 flex-shrink-0 mt-0.5"></i>
                            <div>
                                @foreach($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Dynamic Client-side Warning Alert -->
                    <div id="stockWarningBox" class="alert alert-danger py-2.5 px-3 mb-3 border-0 rounded-3 d-none align-items-start gap-2 small shadow-sm">
                        <i class="fa-solid fa-triangle-exclamation fs-5 flex-shrink-0 mt-0.5"></i>
                        <div id="stockWarningText">
                            Peringatan: Jumlah stok keluar melebihi stok yang tersedia. Silakan sesuaikan stok yang keluar.
                        </div>
                    </div>

                    <!-- Pilih Produk -->
                    <div class="mb-3">
                        <label for="product_id" class="form-label fw-bold">Pilih Produk Kaos <span class="text-danger">*</span></label>
                        <select name="product_id" id="product_id" class="form-select @error('product_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" data-price="{{ $product->price }}" data-stock="{{ $product->stock }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->sku }} - {{ $product->name }} ({{ $product->color }} - {{ $product->size }}) | Stok Tersedia: {{ $product->stock }} pcs {{ $product->stock <= 0 ? '⚠️ (STOK HABIS)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Jenis Stok Keluar -->
                    <div class="mb-3">
                        <label for="type" class="form-label fw-bold">Jenis Stok Keluar <span class="text-danger">*</span></label>
                        <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
                            <option value="sale" {{ old('type', 'sale') == 'sale' ? 'selected' : '' }}>🛒 Penjualan (Masuk Laporan Laba Rugi)</option>
                            <option value="damage" {{ old('type') == 'damage' ? 'selected' : '' }}>⚠️ Barang Rusak / Cacat</option>
                            <option value="gift" {{ old('type') == 'gift' ? 'selected' : '' }}>🎁 Hadiah / Sample</option>
                            <option value="adjustment" {{ old('type') == 'adjustment' ? 'selected' : '' }}>🔄 Penyesuaian Stok</option>
                            <option value="other" {{ old('type') == 'other' ? 'selected' : '' }}>📦 Lainnya</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Harga Jual per Unit (Opsional, Auto-fill) -->
                    <div class="mb-3" id="unitPriceGroup">
                        <label for="unit_price" class="form-label fw-bold">Harga Jual per Unit (Rp) <span class="text-secondary small font-normal">(Opsional - Otomatis terisi)</span></label>
                        <div class="input-group">
                            <input type="text" inputmode="numeric" name="unit_price" id="unit_price" class="form-control border-end-0 price-input @error('unit_price') is-invalid @enderror" value="{{ old('unit_price') }}" placeholder="Otomatis terisi harga standar produk">
                            <span class="input-group-text bg-white text-secondary border-start-0 pe-3" style="font-size: 0.85rem;">Rp</span>
                        </div>
                        <small class="text-muted d-block mt-1" style="font-size: 11px;">Otomatis terisi harga standar produk, dapat disesuaikan jika ada promo/diskon.</small>
                        @error('unit_price')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Jumlah & Tanggal -->
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="quantity" class="form-label fw-bold">Jumlah Keluar (pcs) <span class="text-danger">*</span></label>
                            <input type="number" name="quantity" id="quantity" class="form-control @error('quantity') is-invalid @enderror" value="{{ old('quantity', 1) }}" min="1" required>
                            @error('quantity')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="date" class="form-label fw-bold">Tanggal Keluar <span class="text-danger">*</span></label>
                            <input type="date" name="date" id="date" class="form-control @error('date') is-invalid @enderror" value="{{ old('date', date('Y-m-d')) }}" required>
                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Catatan -->
                    <div class="mb-4">
                        <label for="notes" class="form-label fw-bold">Keterangan / Tujuan (Opsional)</label>
                        <textarea name="notes" id="notes" rows="3" class="form-control @error('notes') is-invalid @enderror" placeholder="Contoh: Penjualan toko / Order Shopee #1024">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Actions -->
                    <div class="d-flex justify-content-end gap-2 border-top pt-3">
                        <a href="{{ route('stock_outs.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-danger fw-bold"><i class="fa-solid fa-save me-1"></i> Simpan Stok Keluar</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const productSelect = document.getElementById('product_id');
    const unitPriceInput = document.getElementById('unit_price');
    const typeSelect = document.getElementById('type');
    const priceGroup = document.getElementById('unitPriceGroup');

    function formatRupiah(val) {
        if (!val && val !== 0) return '';
        let numStr = val.toString().replace(/[^0-9]/g, '');
        return numStr.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function updatePrice() {
        if (typeSelect && typeSelect.value !== 'sale') {
            if (priceGroup) priceGroup.style.display = 'none';
            if (unitPriceInput) unitPriceInput.value = '';
            return;
        }

        if (priceGroup) priceGroup.style.display = 'block';

        if (productSelect && unitPriceInput) {
            const opt = productSelect.options[productSelect.selectedIndex];
            if (opt && opt.getAttribute('data-price')) {
                if (!unitPriceInput.value || unitPriceInput.dataset.autoFilled === 'true') {
                    unitPriceInput.value = formatRupiah(opt.getAttribute('data-price'));
                    unitPriceInput.dataset.autoFilled = 'true';
                }
            }
        }
    }

    const qtyInput = document.getElementById('quantity');
    const warningBox = document.getElementById('stockWarningBox');
    const warningText = document.getElementById('stockWarningText');
    const submitBtn = document.querySelector('button[type="submit"]');

    function validateStock() {
        if (!productSelect || !qtyInput) return true;
        const opt = productSelect.options[productSelect.selectedIndex];
        if (!opt || !opt.value) {
            if (warningBox) warningBox.classList.add('d-none');
            if (submitBtn) submitBtn.disabled = false;
            qtyInput.classList.remove('is-invalid');
            return true;
        }

        const stock = parseInt(opt.getAttribute('data-stock')) || 0;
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

    if (productSelect) {
        productSelect.addEventListener('change', function() {
            if (unitPriceInput) unitPriceInput.dataset.autoFilled = 'true';
            updatePrice();
            validateStock();
        });
    }

    if (qtyInput) {
        qtyInput.addEventListener('input', validateStock);
    }

    if (typeSelect) {
        typeSelect.addEventListener('change', updatePrice);
    }

    if (submitBtn && submitBtn.closest('form')) {
        submitBtn.closest('form').addEventListener('submit', function(e) {
            if (!validateStock()) {
                e.preventDefault();
            }
        });
    }

    if (unitPriceInput) {
        if (unitPriceInput.value) {
            unitPriceInput.value = formatRupiah(unitPriceInput.value);
        }
        unitPriceInput.addEventListener('input', function() {
            unitPriceInput.dataset.autoFilled = 'false';
            let cursor = this.selectionStart;
            let origLen = this.value.length;
            this.value = formatRupiah(this.value);
            let newLen = this.value.length;
            if (cursor) {
                this.setSelectionRange(cursor + (newLen - origLen), cursor + (newLen - origLen));
            }
        });
    }

    updatePrice();
    validateStock();
});
</script>
@endsection
