<x-guest-layout>
    <h4 class="fw-bold text-center text-dark mb-1">Selamat Datang!</h4>
    <p class="text-muted small text-center mb-4">Silakan login untuk melanjutkan ke sistem</p>

    @if(session('status'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm py-2 px-3 small rounded-3 mb-4" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i>{{ session('status') }}
            <button type="button" class="btn-close small py-2" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm py-2 px-3 small rounded-3 mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="fa-solid fa-circle-exclamation me-2 fs-6"></i>
                <div>
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
            <button type="button" class="btn-close small py-2" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div class="mb-3">
            <label for="email" class="form-label small fw-medium text-secondary">Email <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-secondary ps-3" style="border-color: #cbd5e1;"><i class="fa-regular fa-envelope"></i></span>
                <input type="email" name="email" id="email" class="form-control border-start-0 ps-2 @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus placeholder="Masukkan email admin" style="border-radius: 0 8px 8px 0; border-color: #cbd5e1;">
            </div>
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label small fw-medium text-secondary">Password <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-secondary ps-3" style="border-color: #cbd5e1;"><i class="fa-solid fa-lock"></i></span>
                <input type="password" name="password" id="password" class="form-control border-start-0 border-end-0 ps-2 @error('password') is-invalid @enderror" value="" required placeholder="Masukkan password" style="border-color: #cbd5e1;">
                <button class="btn btn-white border border-start-0 text-secondary pe-3" type="button" id="togglePasswordBtn" title="Lihat/Sembunyikan Password" style="background-color: #fff; border-radius: 0 8px 8px 0; border-color: #cbd5e1;">
                    <i class="fa-regular fa-eye" id="togglePasswordIcon"></i>
                </button>
            </div>
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="form-check mb-0">
                <input class="form-check-input" type="checkbox" name="remember" id="remember" style="border-radius: 4px;">
                <label class="form-check-label small text-secondary fw-medium" for="remember">
                    Ingat saya
                </label>
            </div>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="small text-primary text-decoration-none fw-medium">Lupa password?</a>
            @endif
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn text-white w-100 py-2.5 fw-semibold shadow-sm" style="background-color: #2563eb; border-radius: 8px; border: none;">
            <i class="fa-solid fa-right-to-bracket me-2"></i>Login
        </button>
    </form>

    <!-- Eye Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const togglePasswordBtn = document.getElementById('togglePasswordBtn');
            const passwordInput = document.getElementById('password');
            const togglePasswordIcon = document.getElementById('togglePasswordIcon');

            if (togglePasswordBtn && passwordInput && togglePasswordIcon) {
                togglePasswordBtn.addEventListener('click', function () {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);

                    if (type === 'text') {
                        togglePasswordIcon.classList.remove('fa-eye');
                        togglePasswordIcon.classList.add('fa-eye-slash');
                    } else {
                        togglePasswordIcon.classList.remove('fa-eye-slash');
                        togglePasswordIcon.classList.add('fa-eye');
                    }
                });
            }
        });
    </script>
</x-guest-layout>
