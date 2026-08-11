@extends('layouts.app')

@section('content')
<div class="app-container landing-page">
    <!-- Navbar -->
    <header class="header-glass">
        <div class="header-inner">
            <div class="logo-brand">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                <span>Si Tumbuh</span>
            </div>
            <nav class="header-nav">
                <a href="/login" class="btn btn-hero-primary" style="padding: 0.5rem 1.25rem; font-size: 0.9rem;">Masuk ke Portal</a>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero-landing">
        <div class="landing-container">
            <div class="hero-grid">
                <div>
                    <div class="hero-badge">
                        <span class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse" style="display: inline-block; width: 8px; height: 8px; background: #6366f1; border-radius: 50%; margin-right: 4px;"></span>
                        Didukung oleh AI & Machine Learning
                    </div>
                    
                    <h1 class="hero-title">
                        Masa Depan <br>
                        <span style="background: linear-gradient(135deg, #2dd4bf 0%, #38bdf8 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Generasi Bebas Stunting</span>
                    </h1>
                    
                    <p class="hero-description">
                        Sistem Informasi Geografis Bayi Berat Lahir Rendah (BBLR) dan Monitoring Tumbuh Kembang Anak. Kami memanfaatkan model XGBoost dan Linear Regression untuk memprediksi risiko stunting secara akurat sejak dini.
                    </p>
                    
                    <div class="hero-actions">
                        <a href="/login" class="btn-hero-primary">Mulai Sekarang</a>
                        <a href="#fitur" class="btn-hero-outline">Pelajari Lebih Lanjut</a>
                    </div>
                    
                    <div class="hero-stats-row">
                        <div class="hero-stat-item">
                            <div class="stat-value">91.4%</div>
                            <div class="stat-label">AKURASI PREDIKSI</div>
                        </div>
                        <div class="stat-divider"></div>
                        <div class="hero-stat-item">
                            <div class="stat-value">3+</div>
                            <div class="stat-label">ROLE PENGGUNA</div>
                        </div>
                    </div>
                </div>
                
                <div class="hero-illustration">
                    <div class="glass-card-hero">
                        <div class="hero-card-header">
                            <div class="dot red"></div>
                            <div class="dot yellow"></div>
                            <div class="dot green"></div>
                            <div class="card-tag">Sistem ML Aktif</div>
                        </div>
                        <img src="https://images.unsplash.com/photo-1555252333-9f8e92e65df9?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Ibu dan Anak" style="width: 100%; height: 350px; object-fit: cover;">
                        <div class="hero-card-body">
                            <div class="preview-info-row">
                                <div class="w-10 h-10 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center" style="width: 40px; height: 40px; border-radius: 50%; background: rgba(16,185,129,0.2); display: flex; align-items: center; justify-content: center; color: #34d399;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                </div>
                                <div>
                                    <div style="font-size: 0.8rem; color: #94a3b8; font-weight: 600;">Status Analisis</div>
                                    <div style="font-size: 1.1rem; font-weight: 800; color: #fff;">Risiko Terdeteksi Dini</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Sasaran Pengguna -->
    <section id="fitur" class="section-padding bg-light">
        <div class="landing-container">
            <div class="section-header text-center">
                <div class="section-subtitle">TIGA PILAR UTAMA</div>
                <h2 class="section-title">Sasaran Pengguna Sistem</h2>
                <p class="section-desc">Si Tumbuh dirancang khusus untuk memfasilitasi 3 pilar utama dalam pemantauan tumbuh kembang anak di ekosistem Puskesmas.</p>
            </div>
            
            <div class="profile-grid">
                <!-- Kader -->
                <div class="profile-card">
                    <div class="card-icon icon-teal">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <h3>Kader Posyandu</h3>
                    <p>
                        Bertugas melakukan registrasi data ibu dan anak, menginput pengukuran antropometri bulanan, serta memantau prediksi stunting yang dihasilkan otomatis oleh Machine Learning.
                    </p>
                </div>

                <!-- Ibu -->
                <div class="profile-card">
                    <div class="card-icon icon-indigo">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                    </div>
                    <h3>Ibu Balita</h3>
                    <p>
                        Mendapatkan akses transparan untuk melihat grafik pertumbuhan anaknya setiap bulan dan hasil deteksi risiko dari sistem untuk pencegahan dini.
                    </p>
                </div>

                <!-- Admin -->
                <div class="profile-card">
                    <div class="card-icon icon-pink">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
                    </div>
                    <h3>Administrator</h3>
                    <p>
                        Mengelola seluruh master data, melihat peta persebaran kasus BBLR per Puskesmas secara geografis, dan mengontrol penuh arsitektur Machine Learning di latar belakang.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="cta-section">
        <div class="landing-container">
            <div class="cta-box text-center">
                <div class="lock-icon-wrapper">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#2dd4bf" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <h2>Mari Ciptakan Generasi Emas Bebas Stunting</h2>
                <p style="margin-bottom: 2rem;">Platform pintar untuk memonitor tumbuh kembang balita dengan akurasi tinggi.</p>
                <a href="/login" class="btn-hero-primary" style="font-size: 1.1rem; padding: 1rem 2.5rem;">Mulai Gunakan Sistem</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer style="background: #0b0f19; border-top: 1px solid rgba(255,255,255,0.05); padding: 2rem 0; text-align: center; color: #64748b; font-size: 0.85rem; font-weight: 500;">
        <div class="landing-container">
            &copy; {{ date('Y') }} Si Tumbuh — Sistem Informasi Geografis BBLR dan Monitoring Anak.
        </div>
    </footer>
</div>
@endsection
