<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Sistem Informasi Bug/Request Tracking</title>

    {{-- Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

<div class="login-page">

    {{-- Dekorasi background --}}
    <span class="login-blob login-blob-1"></span>
    <span class="login-blob login-blob-2"></span>

    <div class="login-wrapper">

        {{-- ================= BAGIAN KIRI ================= --}}
        <div class="login-brand">

            <div class="login-brand-content">

                {{-- LOGO PT --}}
                <div class="login-company">
                    <div class="login-logo">
                        {{-- Ganti file: public/images/logo pt miu.png --}}
                        <img
                            src="{{ asset('images/logo pt miu.png') }}"
                            alt="Logo PT"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='block';"
                        >

                        {{-- Cadangan jika logo belum ada --}}
                        <svg
                            class="login-logo-fallback"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="#0b376c"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M3 8.5L12 4L21 8.5L12 13L3 8.5Z" />
                            <path d="M6 10.2V15.3C6 15.3 8.2 18 12 18C15.8 18 18 15.3 18 15.3V10.2" />
                            <path d="M21 9V15" />
                        </svg>
                    </div>

                    <div class="login-company-text">
                        <span>Praktik Kerja Lapangan</span>
                        {{-- Ganti dengan nama PT kamu --}}
                        <strong>PT Mitra Inovasi Unggul</strong>
                    </div>
                </div>

                <div class="login-pill">
                    <span class="login-pill-dot"></span>
                    Sistem Informasi Bug/Request Tracking
                </div>

                <h2 class="login-brand-title">
                    Kelola bug &amp; request
                    <span>lebih mudah &amp; terarah.</span>
                </h2>

                <p class="login-brand-subtitle">
                    Laporkan temuan bug, ajukan request perbaikan, dan pantau
                    status pengerjaannya dalam satu tempat.
                </p>

                {{-- FITUR --}}
                <ul class="login-features">
                    <li>
                        <div class="login-feature-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="4" y="5" width="16" height="15" rx="2.5" />
                                <path d="M8 3v4M16 3v4M4 10h16" />
                            </svg>
                        </div>
                        <div>
                            <strong>Pencatatan Bug</strong>
                            <span>Catat temuan bug beserta buktinya</span>
                        </div>
                    </li>

                    <li>
                        <div class="login-feature-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M7 3h7l5 5v13H7z" />
                                <path d="M14 3v5h5M10 13h6M10 17h6" />
                            </svg>
                        </div>
                        <div>
                            <strong>Request Terpusat</strong>
                            <span>Semua bug &amp; request tersimpan rapi</span>
                        </div>
                    </li>

                    <li>
                        <div class="login-feature-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 19V9M10 19V5M16 19v-7M22 19H2" />
                            </svg>
                        </div>
                        <div>
                            <strong>Pantau Progres</strong>
                            <span>Lihat progres perbaikan secara real-time</span>
                        </div>
                    </li>
                </ul>

            </div>

            <div class="login-brand-footer">
                © {{ date('Y') }} Sistem Informasi Bug/Request Tracking
            </div>

        </div>


        {{-- ================= BAGIAN KANAN ================= --}}
        <div class="login-form-side">

            <div class="login-form-wrapper">

                {{-- Logo versi mobile (bagian kiri disembunyikan di layar kecil) --}}
                <div class="login-mobile-brand">
                    <div class="login-logo login-logo-sm">
                        <img
                            src="{{ asset('images/logo-pt.png') }}"
                            alt="Logo PT"
                            onerror="this.style.display='none';"
                        >
                    </div>
                    <strong>PT Nama Perusahaan</strong>
                </div>

                <div class="login-heading">
                    <span class="login-heading-tag">Selamat Datang 👋</span>

                    <h1>Masuk ke Akun Anda</h1>

                    <p>Silakan login menggunakan akun yang telah diberikan.</p>
                </div>


                {{-- ERROR --}}
                @if ($errors->any())
                    <div class="login-error">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 8v4M12 16h.01" />
                        </svg>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif


                {{-- STATUS --}}
                @if (session('status'))
                    <div class="login-error login-success">
                        {{ session('status') }}
                    </div>
                @endif


                {{-- FORM --}}
                <form method="POST" action="{{ route('login') }}" id="loginForm">

                    @csrf

                    {{-- USERNAME --}}
                    <div class="login-field">

                        <label for="username">Username</label>

                        <div class="login-input-wrapper">

                            <div class="login-input-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                                    <circle cx="12" cy="8" r="3.5" />
                                    <path d="M5 20C5.8 16.7 8.2 15 12 15C15.8 15 18.2 16.7 19 20" />
                                </svg>
                            </div>

                            <input
                                id="username"
                                name="username"
                                type="text"
                                value="{{ old('username') }}"
                                class="login-input"
                                placeholder="Masukkan username"
                                required
                                autofocus
                                autocomplete="username"
                            >

                        </div>

                    </div>


                    {{-- PASSWORD --}}
                    <div class="login-field">

                        <label for="password">Password</label>

                        <div class="login-input-wrapper">

                            <div class="login-input-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                                    <rect x="5" y="10" width="14" height="10" rx="2" />
                                    <path d="M8 10V7.5C8 5.57 9.57 4 11.5 4H12.5C14.43 4 16 5.57 16 7.5V10" />
                                </svg>
                            </div>

                            <input
                                id="password"
                                name="password"
                                type="password"
                                class="login-input login-input-password"
                                placeholder="Masukkan password"
                                required
                                autocomplete="current-password"
                            >

                            {{-- Tombol lihat/sembunyikan password --}}
                            <button type="button" class="login-toggle" id="togglePassword" aria-label="Tampilkan password">
                                <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 3l18 18" />
                                    <path d="M10.6 5.1A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a17 17 0 0 1-3.2 4.1M6.6 6.6C3.7 8.4 2 12 2 12s3.6 7 10 7c1.7 0 3.2-.4 4.5-1.1" />
                                    <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2" />
                                </svg>
                            </button>

                        </div>

                    </div>


                    {{-- REMEMBER --}}
                    <div class="login-options">

                        <label class="login-remember">
                            <input type="checkbox" name="remember">
                            <span>Ingat saya</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="login-forgot">
                                Lupa password?
                            </a>
                        @endif

                    </div>


                    {{-- BUTTON --}}
                    <button type="submit" class="login-button" id="loginButton">
                        <span class="login-button-text">Login</span>
                        <svg class="login-button-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                        <span class="login-spinner"></span>
                    </button>

                </form>


                <div class="login-copyright">
                    Sistem Informasi Bug/Request Tracking
                </div>

            </div>

        </div>

    </div>

</div>

<script>
    // Lihat / sembunyikan password
    const pwInput  = document.getElementById('password');
    const pwToggle = document.getElementById('togglePassword');

    pwToggle.addEventListener('click', function () {
        const show = pwInput.type === 'password';
        pwInput.type = show ? 'text' : 'password';
        pwToggle.classList.toggle('is-visible', show);
        pwToggle.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
    });

    // Efek loading saat tombol login ditekan
    document.getElementById('loginForm').addEventListener('submit', function () {
        const btn = document.getElementById('loginButton');
        btn.classList.add('is-loading');
        btn.disabled = true;
    });
</script>

</body>

</html>