@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="py-2">
    <div class="card border-0 shadow-sm mx-auto" style="max-width: 680px; border-radius: 16px; background: #ffffff;">
        <div class="card-body p-4 p-md-5">
            <!-- Header with Close Button -->
            <div class="d-flex align-items-start justify-content-between mb-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1"><i class="fa-solid fa-box me-2 text-primary"></i>Edit Produk</h4>
                    <p class="text-secondary small mb-0">Ubah informasi produk</p>
                </div>
                <a href="{{ route('products.index') }}" class="btn-close text-secondary" aria-label="Tutup" style="font-size: 0.85rem;"></a>
            </div>

            <form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Section 1: Informasi Produk -->
                <h6 class="fw-bold text-dark mb-3 fs-6">Informasi Produk</h6>
                
                <div class="row g-3 mb-3">
                    <!-- SKU -->
                    <div class="col-md-6">
                        <label for="sku" class="form-label small fw-medium text-secondary mb-1">SKU</label>
                        <input type="text" name="sku" id="sku" class="form-control bg-light text-secondary font-monospace" value="{{ old('sku', $product->sku) }}" readonly style="border-radius: 8px; border-color: #e2e8f0; background-color: #f8fafc !important; font-size: 0.9rem;">
                    </div>

                    <!-- Nama Produk -->
                    <div class="col-md-6">
                        <label for="name" class="form-label small fw-medium text-secondary mb-1">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" placeholder="Masukkan nama produk" required style="border-radius: 8px; border-color: #e2e8f0; font-size: 0.9rem;">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <!-- Kategori -->
                    <div class="col-md-6">
                        <label for="category" class="form-label small fw-medium text-secondary mb-1">Kategori</label>
                        <input type="text" name="category" id="category" list="categoryOptionsEdit" class="form-control @error('category') is-invalid @enderror" value="{{ old('category', $product->category) }}" placeholder="Pilih atau ketik kategori baru..." style="border-radius: 8px; border-color: #e2e8f0; font-size: 0.9rem;">
                        <datalist id="categoryOptionsEdit">
                            <option value="Kaos Polos">
                            <option value="Kaos Sablon">
                            <option value="Kaos Raglan">
                            <option value="Kaos V-Neck">
                            <option value="Kaos Polo">
                            <option value="Kaos Oversize">
                            <option value="Jaket / Hoodie">
                        </datalist>
                        @error('category')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Harga Modal (Rp) -->
                    <div class="col-md-6">
                        <label for="cost_price" class="form-label small fw-medium text-secondary mb-1">Harga Modal (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" inputmode="numeric" name="cost_price" id="cost_price" class="form-control border-end-0 price-input @error('cost_price') is-invalid @enderror" value="{{ old('cost_price', $product->cost_price) }}" placeholder="Masukkan harga modal" required style="border-radius: 8px 0 0 8px; border-color: #e2e8f0; font-size: 0.9rem;">
                            <span class="input-group-text bg-white text-secondary border-start-0 pe-3" style="border-radius: 0 8px 8px 0; border-color: #e2e8f0; font-size: 0.85rem;">Rp</span>
                        </div>
                        @error('cost_price')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Harga Jual (Rp) -->
                    <div class="col-md-6">
                        <label for="price" class="form-label small fw-medium text-secondary mb-1">Harga Jual (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" inputmode="numeric" name="price" id="price" class="form-control border-end-0 price-input @error('price') is-invalid @enderror" value="{{ old('price', $product->price) }}" placeholder="Masukkan harga jual" required style="border-radius: 8px 0 0 8px; border-color: #e2e8f0; font-size: 0.9rem;">
                            <span class="input-group-text bg-white text-secondary border-start-0 pe-3" style="border-radius: 0 8px 8px 0; border-color: #e2e8f0; font-size: 0.85rem;">Rp</span>
                        </div>
                        @error('price')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <!-- Warna -->
                    <div class="col-md-6">
                        <label for="color" class="form-label small fw-medium text-secondary mb-1">Warna <span class="text-danger">*</span></label>
                        <input type="text" name="color" id="color" class="form-control @error('color') is-invalid @enderror" value="{{ old('color', $product->color) }}" placeholder="Masukkan warna (contoh: Hitam, Terracotta...)" required style="border-radius: 8px; border-color: #e2e8f0; font-size: 0.9rem;">
                        @error('color')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Ukuran -->
                    <div class="col-md-6">
                        <label for="size" class="form-label small fw-medium text-secondary mb-1">Ukuran <span class="text-danger">*</span></label>
                        <select name="size" id="size" class="form-select @error('size') is-invalid @enderror" required style="border-radius: 8px; border-color: #e2e8f0; font-size: 0.9rem;">
                            <option value="">Pilih ukuran</option>
                            <option value="S" {{ old('size', $product->size) == 'S' ? 'selected' : '' }}>S</option>
                            <option value="M" {{ old('size', $product->size) == 'M' ? 'selected' : '' }}>M</option>
                            <option value="L" {{ old('size', $product->size) == 'L' ? 'selected' : '' }}>L</option>
                            <option value="XL" {{ old('size', $product->size) == 'XL' ? 'selected' : '' }}>XL</option>
                            <option value="XXL" {{ old('size', $product->size) == 'XXL' ? 'selected' : '' }}>XXL</option>
                            <option value="All Size" {{ old('size', $product->size) == 'All Size' ? 'selected' : '' }}>All Size</option>
                        </select>
                        @error('size')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Section 2: Foto Produk -->
                <h6 class="fw-bold text-dark mb-3 fs-6">Foto Produk</h6>
                <div class="mb-4">
                    <input type="checkbox" name="remove_photo" id="removePhotoInput" value="1" class="d-none">
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <!-- Current Photo Box -->
                        <div id="currentPhotoBox" class="position-relative rounded-3 border d-flex align-items-center justify-content-center transition-all" style="width: 110px; height: 110px; background-color: #f8fafc; border-color: #e2e8f0 !important;">
                            @if($product->photo)
                                <img src="{{ asset('storage/' . $product->photo) }}" alt="{{ $product->name }}" id="currentPhotoImg" style="width: 100%; height: 100%; object-fit: cover; border-radius: 10px;">
                                <div class="position-absolute top-0 end-0 p-1">
                                    <button type="button" class="btn p-0 border-0 badge bg-danger rounded-circle p-1 d-flex align-items-center justify-content-center" style="width: 22px; height: 22px; cursor: pointer;" title="Hapus Foto Produk" onclick="removeCurrentPhoto()">
                                        <i class="fa-solid fa-trash" style="font-size: 10px;"></i>
                                    </button>
                                </div>
                            @else
                                <i class="fa-solid fa-shirt text-secondary fs-2"></i>
                            @endif
                        </div>

                        <!-- Upload New Photo Box -->
                        <div class="flex-grow-1 photo-upload-box rounded-3 p-3 text-center" style="border: 2px dashed #cbd5e1; background-color: #fcfcfd; cursor: pointer;" onclick="document.getElementById('editPhotoInput').click()">
                            <i class="fa-solid fa-cloud-arrow-up mb-1 text-primary" style="font-size: 1.8rem; color: #2563eb !important;"></i>
                            <div class="fw-semibold text-dark mb-1" style="font-size: 0.9rem;">Ganti foto produk</div>
                            <div class="text-secondary small mb-2" style="font-size: 11px;">Format JPG, PNG, WEBP. Maksimal 2MB</div>
                            <button type="button" class="btn btn-outline-primary px-3 py-1 btn-sm fw-medium" style="border-radius: 8px; border-color: #2563eb; color: #2563eb; font-size: 0.8rem;">
                                Pilih File
                            </button>
                            <div id="editSelectedFileName" class="small text-success mt-1 font-monospace fw-medium" style="font-size: 11px;"></div>
                        </div>
                    </div>
                    <div id="photoRemovedAlert" class="small text-danger mt-2 font-monospace d-none">
                        <i class="fa-solid fa-circle-exclamation me-1"></i> Foto produk akan dihapus saat Anda menekan tombol "Update Produk".
                    </div>
                    <input type="file" name="photo" id="editPhotoInput" class="d-none @error('photo') is-invalid @enderror" accept="image/*" onchange="if(this.files[0]) { document.getElementById('editSelectedFileName').innerText = 'File terpilih: ' + this.files[0].name; document.getElementById('removePhotoInput').checked = false; document.getElementById('photoRemovedAlert').classList.add('d-none'); document.getElementById('currentPhotoBox').style.opacity = '1'; document.getElementById('currentPhotoBox').style.filter = 'none'; }">
                    @error('photo')
                        <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <script>
                    function removeCurrentPhoto() {
                        if (confirm('Apakah Anda yakin ingin menghapus foto produk saat ini?')) {
                            document.getElementById('removePhotoInput').checked = true;
                            const photoBox = document.getElementById('currentPhotoBox');
                            if (photoBox) {
                                photoBox.style.opacity = '0.35';
                                photoBox.style.filter = 'grayscale(100%)';
                            }
                            const alertBox = document.getElementById('photoRemovedAlert');
                            if (alertBox) {
                                alertBox.classList.remove('d-none');
                            }
                        }
                    }
                </script>

                <!-- Section 3: Stok & Informasi Lain -->
                <h6 class="fw-bold text-dark mb-3 fs-6">Stok & Informasi Lain</h6>
                
                <div class="row g-3 mb-3">
                    <!-- Stok Saat Ini -->
                    <div class="col-md-6">
                        <label for="stock" class="form-label small fw-medium text-secondary mb-1">Stok Saat Ini <span class="text-danger">*</span></label>
                        <input type="number" name="stock" id="stock" class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', $product->stock) }}" placeholder="Masukkan stok saat ini" min="0" required style="border-radius: 8px; border-color: #e2e8f0; font-size: 0.9rem;">
                        @error('stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Stok Minimum -->
                    <div class="col-md-6">
                        <label for="min_stock" class="form-label small fw-medium text-secondary mb-1">Stok Minimum <span class="text-danger">*</span></label>
                        <input type="number" name="min_stock" id="min_stock" class="form-control @error('min_stock') is-invalid @enderror" value="{{ old('min_stock', $product->min_stock) }}" placeholder="Masukkan stok minimum" min="0" required style="border-radius: 8px; border-color: #e2e8f0; font-size: 0.9rem;">
                        @error('min_stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Deskripsi (Opsional) -->
                <div class="mb-4">
                    <label for="description" class="form-label small fw-medium text-secondary mb-1">Deskripsi (Opsional)</label>
                    <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="3" placeholder="Masukkan deskripsi produk..." maxlength="255" style="border-radius: 10px; border-color: #e2e8f0; font-size: 0.9rem;" oninput="document.getElementById('editDescCounter').innerText = this.value.length + ' / 255'">{{ old('description', $product->description) }}</textarea>
                    <div class="text-end text-muted small mt-1" style="font-size: 11px;" id="editDescCounter">
                        {{ strlen(old('description', $product->description ?? '')) }} / 255
                    </div>
                    @error('description')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Actions -->
                <div class="d-flex align-items-center justify-content-between pt-3 border-top mt-4">
                    <a href="{{ route('products.index') }}" class="btn btn-light text-secondary px-4 py-2 fw-medium" style="border-radius: 8px; background-color: #f1f5f9; border: none; font-size: 0.9rem;">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold d-flex align-items-center gap-2" style="background-color: #2563eb; border-radius: 8px; border: none; font-size: 0.9rem;">
                        <i class="fa-solid fa-arrow-right-to-bracket"></i>
                        <span>Update Produk</span>
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    function formatRupiah(val) {
        if (!val && val !== 0) return '';
        let numStr = val.toString().replace(/[^0-9]/g, '');
        return numStr.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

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
});
</script>
@endsection
