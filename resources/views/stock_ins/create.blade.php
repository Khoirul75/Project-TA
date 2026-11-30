@extends('layouts.app')

@section('title', 'Catat Stok Masuk')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h3 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-download me-2 text-warning"></i>Input Stok Masuk</h3>
            <a href="{{ route('stock_ins.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <div class="card">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('stock_ins.store') }}">
                    @csrf

                    <!-- Pilih Produk -->
                    <div class="mb-3">
                        <label for="product_id" class="form-label fw-bold">Pilih Produk Kaos <span class="text-danger">*</span></label>
                        <select name="product_id" id="product_id" class="form-select @error('product_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->sku }} - {{ $product->name }} ({{ $product->color }} - {{ $product->size }}) | Stok Saat Ini: {{ $product->stock }} pcs
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Jumlah & Tanggal -->
                    <div class="row mb-3">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="quantity" class="form-label fw-bold">Jumlah Masuk (pcs) <span class="text-danger">*</span></label>
                            <input type="number" name="quantity" id="quantity" class="form-control @error('quantity') is-invalid @enderror" value="{{ old('quantity', 1) }}" min="1" required>
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="date" class="form-label fw-bold">Tanggal Masuk <span class="text-danger">*</span></label>
                            <input type="date" name="date" id="date" class="form-control @error('date') is-invalid @enderror" value="{{ old('date', date('Y-m-d')) }}" required>
                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Catatan -->
                    <div class="mb-4">
                        <label for="notes" class="form-label fw-bold">Keterangan / Catatan (Opsional)</label>
                        <textarea name="notes" id="notes" rows="3" class="form-control @error('notes') is-invalid @enderror" placeholder="Contoh: Restock dari supplier Bandung">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Actions -->
                    <div class="d-flex justify-content-end gap-2 border-top pt-3">
                        <a href="{{ route('stock_ins.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-info text-white fw-bold"><i class="fa-solid fa-save me-1"></i> Simpan Stok Masuk</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
