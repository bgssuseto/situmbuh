@extends('layouts.app')

@section('content')
<div class="login-page-wrapper">
    <!-- Left Panel -->
    <div class="login-left-panel hidden md:flex">
        <div class="login-left-content">
            <a href="/" class="login-brand mb-12" style="text-decoration: none;">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                <span>Si Tumbuh</span>
            </a>
            
            <h1 style="font-size: 2.5rem; font-weight: 800; line-height: 1.2; margin-bottom: 1.5rem; color: #ffffff;">
                Sistem Deteksi <br>
                <span style="color: #2dd4bf;">Stunting Dini</span>
            </h1>
            
            <p style="color: #cbd5e1; font-size: 1.1rem; line-height: 1.6; margin-bottom: 3rem;">
                Platform cerdas untuk memonitor tumbuh kembang anak secara real-time dan mendeteksi risiko stunting dengan akurasi tinggi menggunakan AI.
            </p>
            
            <div class="login-features-list">
                <div class="login-feature-item">
                    <div class="feature-bullet">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </div>
                    <div>
                        <strong>Prediksi Cerdas ML</strong>
                        <p>Menggunakan XGBoost & Linear Regression.</p>
                    </div>
                </div>
                <div class="login-feature-item">
                    <div class="feature-bullet">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <div>
                        <strong>Pemetaan Geografis</strong>
                        <p>Pantau distribusi BBLR per Puskesmas.</p>
                    </div>
                </div>
            </div>
            
            <div style="margin-top: auto; padding-top: 2rem;">
                <p style="font-size: 0.85rem; color: rgba(255,255,255,0.5);">&copy; {{ date('Y') }} Si Tumbuh V1.0</p>
            </div>
        </div>
    </div>

    <!-- Right Panel -->
    <div class="login-right-panel relative">
        <div class="absolute top-6 right-8">
            <button onclick="toggleTheme()" class="w-10 h-10 rounded-full flex items-center justify-center bg-white/5 border border-white/10 hover:bg-white/10 text-slate-400 hover:text-teal-400 transition-all shadow-lg" aria-label="Toggle Theme">
                <svg id="theme-icon-dark" class="hidden" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
                <svg id="theme-icon-light" class="hidden" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>
            </button>
        </div>
        <div class="login-right-content">
            <a href="/" class="btn-back-landing mb-8">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Kembali ke Beranda
            </a>
            
            <div class="mb-8">
                <h2 style="font-size: 1.75rem; font-weight: 800; margin-bottom: 0.5rem; color: var(--text-main);">Masuk ke Portal</h2>
                <p style="color: var(--text-muted); font-size: 0.95rem;">Silakan masukkan kredensial Anda untuk melanjutkan.</p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">Alamat Email</label>
                    <div class="input-with-icon">
                        <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <input type="email" id="email" name="email" class="form-input" placeholder="admin@situmbuh.go.id" value="{{ old('email') }}" required autofocus>
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 text-sm" />
                </div>

                <div class="form-group mb-8">
                    <label class="form-label">Kata Sandi</label>
                    <div class="input-with-icon">
                        <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input type="password" id="password" name="password" class="form-input" placeholder="••••••••" required>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 text-sm" />
                </div>

                <button type="submit" id="submitBtn" class="btn btn-primary" style="width: 100%; padding: 0.85rem; font-size: 1rem;">
                    Masuk ke Sistem
                </button>
            </form>

            <div class="mt-8 pt-6 border-t demo-preset-container">
                <p class="text-xs text-center mb-4" style="color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Klik untuk Demo Login</p>
                <div class="grid grid-cols-3 gap-3">
                    <button type="button" onclick="fillDemo('admin@situmbuh.go.id', 'password')" class="btn-demo-preset demo-admin">Admin</button>
                    <button type="button" onclick="fillDemo('kader@situmbuh.go.id', 'password')" class="btn-demo-preset demo-kader">Kader</button>
                    <button type="button" onclick="fillDemo('ibu@situmbuh.go.id', 'password')" class="btn-demo-preset demo-ibu">Ibu</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function fillDemo(email, password) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = password;
}
</script>
@endsection
