<x-guest-layout>
    <h4 class="fw-bold text-center text-dark mb-1">Pemulihan Password</h4>
    <p class="text-secondary small text-center mb-4">
        Masukkan alamat email akun admin Anda. Kami akan menyediakan tautan untuk membuat password baru.
    </p>

    @if(session('status_success'))
        <div class="alert alert-success border-0 shadow-sm py-3 px-3 rounded-3 mb-4" role="alert">
            <div class="d-flex align-items-center mb-2">
                <i class="fa-solid fa-circle-check text-success fs-5 me-2"></i>
                <span class="fw-bold text-dark small">{{ session('status_success') }}</span>
            </div>
            @if(session('reset_url'))
                <div class="mt-2 pt-2 border-top">
                    <p class="small text-secondary mb-2" style="font-size: 11px;">Klik tombol di bawah untuk langsung menyetel ulang password:</p>
                    <a href="{{ session('reset_url') }}" class="btn btn-sm btn-success w-100 fw-semibold text-white" style="border-radius: 8px; background-color: #16a34a; border: none;">
                        <i class="fa-solid fa-key me-1"></i> Buat Password Baru Sekarang
                    </a>
                </div>
            @endif
        </div>
    @elseif(session('status'))
        <div class="alert alert-info border-0 shadow-sm py-2 px-3 small rounded-3 mb-4">
            <i class="fa-solid fa-circle-info me-1"></i> {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-4">
            <label for="email" class="form-label small fw-medium text-secondary">Alamat Email Admin <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-secondary ps-3"><i class="fa-regular fa-envelope"></i></span>
                <input type="email" name="email" id="email" class="form-control border-start-0 ps-2 @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus placeholder="Contoh: admin@warungkaos.com" style="border-radius: 0 8px 8px 0; border-color: #cbd5e1;">
            </div>
            @error('email')
                <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2.5 fw-semibold shadow-sm mb-3" style="border-radius: 10px; background-color: #2563eb; border: none;">
            <i class="fa-solid fa-paper-plane me-2"></i>Kirim Tautan Pemulihan
        </button>

        <div class="text-center pt-1">
            <a href="{{ route('login') }}" class="small text-secondary text-decoration-none fw-medium">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Halaman Login
            </a>
        </div>
    </form>
</x-guest-layout>
