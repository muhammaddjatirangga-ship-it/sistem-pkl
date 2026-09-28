<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Sistem Informasi PKL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

<div class="login-page">

    <div class="login-wrapper">

        {{-- BAGIAN KIRI --}}
        <div class="login-brand">

            <div class="login-brand-content">

                <div class="login-logo">

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M3 8.5L12 4L21 8.5L12 13L3 8.5Z"
                            stroke="white"
                            stroke-width="1.8"
                            stroke-linejoin="round"
                        />

                        <path
                            d="M6 10.2V15.3C6 15.3 8.2 18 12 18C15.8 18 18 15.3 18 15.3V10.2"
                            stroke="white"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />

                        <path
                            d="M21 9V15"
                            stroke="white"
                            stroke-width="1.8"
                            stroke-linecap="round"
                        />

                        <circle
                            cx="21"
                            cy="16.8"
                            r="1.2"
                            fill="white"
                        />
                    </svg>

                </div>

                <div class="login-brand-title">
                    PKL
                </div>

                <div class="login-brand-subtitle">
                    Sistem Informasi
                    <br>
                    Praktik Kerja Lapangan
                </div>

                <div class="login-brand-badge">
                    <span>●</span>

                    <span>
                        Kelola laporan PKL dengan lebih mudah
                    </span>
                </div>

            </div>

            <div class="login-brand-footer">
                © 2026 Sistem Informasi PKL
            </div>

        </div>


        {{-- BAGIAN KANAN --}}
        <div class="login-form-side">

            <div class="login-form-wrapper">

                <div class="login-heading">

                    <h1>
                        Masuk ke Akun Anda
                    </h1>

                    <p>
                        Silakan login menggunakan akun yang telah diberikan.
                    </p>

                </div>


                {{-- ERROR --}}
                @if ($errors->any())

                    <div class="login-error">

                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>

                @endif


                {{-- STATUS --}}
                @if (session('status'))

                    <div
                        class="login-error"
                        style="background:#ecfdf5;border-color:#bbf7d0;color:#15803d;"
                    >
                        {{ session('status') }}
                    </div>

                @endif


                {{-- FORM --}}
                <form method="POST" action="{{ route('login') }}">

                    @csrf

                    {{-- USERNAME --}}
                    <div class="login-field">

                        <label for="username">
                            Username
                        </label>

                        <div class="login-input-wrapper">

                            <div class="login-input-icon">

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <circle
                                        cx="12"
                                        cy="8"
                                        r="3.5"
                                    />

                                    <path
                                        d="M5 20C5.8 16.7 8.2 15 12 15C15.8 15 18.2 16.7 19 20"
                                    />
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

                        <label for="password">
                            Password
                        </label>

                        <div class="login-input-wrapper">

                            <div class="login-input-icon">

                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                >
                                    <rect
                                        x="5"
                                        y="10"
                                        width="14"
                                        height="10"
                                        rx="2"
                                    />

                                    <path
                                        d="M8 10V7.5C8 5.57 9.57 4 11.5 4H12.5C14.43 4 16 5.57 16 7.5V10"
                                    />
                                </svg>

                            </div>

                            <input
                                id="password"
                                name="password"
                                type="password"
                                class="login-input"
                                placeholder="Masukkan password"
                                required
                                autocomplete="current-password"
                            >

                        </div>

                    </div>


                    {{-- REMEMBER --}}
                    <div class="login-options">

                        <label class="login-remember">

                            <input
                                type="checkbox"
                                name="remember"
                            >

                            <span>
                                Ingat saya
                            </span>

                        </label>

                    </div>


                    {{-- BUTTON --}}
                    <button
                        type="submit"
                        class="login-button"
                    >
                        Login
                    </button>

                </form>


                <div class="login-copyright">
                    Sistem Informasi Laporan PKL
                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>