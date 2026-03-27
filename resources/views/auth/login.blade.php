<x-guest-layout>
    <div class="text-center mb-4">
        <h4 class="fw-bold">Selamat Datang</h4>
        <p class="text-muted small">Silakan masuk ke akun Anda</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="alert alert-info mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-3">
            <label for="email" class="form-label text-muted fw-semibold small">Alamat Email</label>
            <input id="email" class="form-control form-control-lg bg-light @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" />
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label text-muted fw-semibold small">Kata Sandi</label>
            <input id="password" class="form-control form-control-lg bg-light @error('password') is-invalid @enderror" type="password" name="password" required autocomplete="current-password" />
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="mb-4 d-flex justify-content-between align-items-center">
            <div class="form-check">
                <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                <label class="form-check-label small text-muted" for="remember_me">
                    Ingat saya
                </label>
            </div>
            
            @if (Route::has('password.request'))
                <a class="text-decoration-none small" href="{{ route('password.request') }}">
                    Lupa sandi?
                </a>
            @endif
        </div>

        <button type="submit" class="btn btn-primary btn-lg w-100 py-3 fw-bold">
            Masuk
        </button>
        
        @if (Route::has('register'))
        <div class="text-center mt-4">
            <p class="small text-muted mb-0">Belum punya akun? <a href="{{ route('register') }}" class="text-decoration-none fw-semibold">Daftar sekarang</a></p>
        </div>
        @endif
    </form>
</x-guest-layout>
