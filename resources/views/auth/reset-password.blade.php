<x-guest-layout>
    <h4 class="fw-bold text-center text-dark mb-1">Setel Ulang Password</h4>
    <p class="text-secondary small text-center mb-4">
        Masukkan email dan password baru Anda di bawah ini
    </p>

    @if(session('status'))
        <div class="alert alert-info border-0 shadow-sm py-2 px-3 small rounded-3 mb-4">
            <i class="fa-solid fa-circle-info me-1"></i> {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div class="mb-3">
            <label for="email" class="form-label small fw-medium text-secondary">Alamat Email <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-secondary ps-3"><i class="fa-regular fa-envelope"></i></span>
                <input type="email" name="email" id="email" class="form-control border-start-0 ps-2 @error('email') is-invalid @enderror" value="{{ old('email', $request->email) }}" required autofocus placeholder="Masukkan email admin" style="border-radius: 0 8px 8px 0; border-color: #cbd5e1;">
            </div>
            @error('email')
                <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password Baru -->
        <div class="mb-3">
            <label for="password" class="form-label small fw-medium text-secondary">Password Baru <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-secondary ps-3"><i class="fa-solid fa-lock"></i></span>
                <input type="password" name="password" id="password" class="form-control border-start-0 ps-2 @error('password') is-invalid @enderror" required placeholder="Masukkan password baru (min. 8 karakter)" style="border-radius: 0 8px 8px 0; border-color: #cbd5e1;">
            </div>
            @error('password')
                <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Konfirmasi Password Baru -->
        <div class="mb-4">
            <label for="password_confirmation" class="form-label small fw-medium text-secondary">Konfirmasi Password Baru <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-secondary ps-3"><i class="fa-solid fa-check-double"></i></span>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control border-start-0 ps-2 @error('password_confirmation') is-invalid @enderror" required placeholder="Ulangi password baru" style="border-radius: 0 8px 8px 0; border-color: #cbd5e1;">
            </div>
            @error('password_confirmation')
                <div class="invalid-feedback d-block small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2.5 fw-semibold shadow-sm mb-3" style="border-radius: 10px; background-color: #2563eb; border: none;">
            <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Password Baru
        </button>

        <div class="text-center pt-1">
            <a href="{{ route('login') }}" class="small text-secondary text-decoration-none fw-medium">
                <i class="fa-solid fa-arrow-left me-1"></i> Batal & Kembali ke Login
            </a>
        </div>
    </form>
</x-guest-layout>
