<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <title>Login Admin - SMK PGRI 3 DENPASAR</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(
                    circle at 10% 20%,
                    rgba(13, 110, 253, .20),
                    transparent 30%
                ),
                radial-gradient(
                    circle at 90% 80%,
                    rgba(111, 66, 193, .20),
                    transparent 30%
                ),
                #f5f7fb;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 25px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1000px;
        }

        .login-card {
            overflow: hidden;

            border: 0;
            border-radius: 28px;

            background: #ffffff;

            box-shadow:
                0 25px 70px rgba(15, 23, 42, .12);
        }

        .login-left {
            min-height: 600px;

            padding: 55px;

            display: flex;
            flex-direction: column;
            justify-content: center;

            background:
                linear-gradient(
                    145deg,
                    #0d6efd,
                    #084298
                );

            color: #ffffff;

            position: relative;
            overflow: hidden;
        }

        .login-left::before {
            content: "";

            width: 300px;
            height: 300px;

            border-radius: 50%;

            position: absolute;

            right: -120px;
            top: -100px;

            background: rgba(255,255,255,.08);
        }

        .login-left::after {
            content: "";

            width: 250px;
            height: 250px;

            border-radius: 50%;

            position: absolute;

            left: -130px;
            bottom: -100px;

            background: rgba(255,255,255,.06);
        }

        .brand-logo {
            width: 100px;
            height: 100px;

            background: #ffffff;

            border-radius: 25px;

            padding: 12px;

            display: flex;
            align-items: center;
            justify-content: center;

            margin-bottom: 30px;

            position: relative;
            z-index: 2;

            box-shadow:
                0 15px 35px rgba(0,0,0,.15);
        }

        .brand-logo img {
            width: 100%;
            height: 111%;

            object-fit: contain;
        }

        .school-name {
            font-family: 'Plus Jakarta Sans', sans-serif;

            font-size: 30px;
            font-weight: 800;

            line-height: 1.2;

            position: relative;
            z-index: 2;
        }

        .school-description {
            margin-top: 20px;

            font-size: 15px;

            line-height: 1.8;

            color: rgba(255,255,255,.85);

            max-width: 430px;

            position: relative;
            z-index: 2;
        }

        .login-right {
            padding: 55px;
        }

        .login-title {
            font-family: 'Plus Jakarta Sans', sans-serif;

            font-size: 30px;
            font-weight: 800;

            color: #172033;

            margin-bottom: 8px;
        }

        .login-subtitle {
            color: #7a8497;

            margin-bottom: 35px;
        }

        .form-label {
            font-weight: 600;
            color: #374151;
        }

        .input-group {
            border: 1px solid #e0e5ec;

            border-radius: 14px;

            overflow: hidden;

            transition: .2s;
        }

        .input-group:focus-within {
            border-color: #0d6efd;

            box-shadow:
                0 0 0 4px rgba(13,110,253,.10);
        }

        .input-group-text {
            border: 0;

            background: #ffffff;

            color: #6b7280;
        }

        .form-control {
            border: 0;

            padding: 14px 12px;

            box-shadow: none !important;
        }

        .password-toggle {
            cursor: pointer;

            user-select: none;
        }

        .login-button {
            width: 100%;

            padding: 14px;

            border: 0;

            border-radius: 14px;

            background:
                linear-gradient(
                    135deg,
                    #0d6efd,
                    #084298
                );

            color: #ffffff;

            font-weight: 700;

            transition: .25s;
        }

        .login-button:hover {
            transform: translateY(-2px);

            box-shadow:
                0 12px 25px rgba(13,110,253,.25);
        }

        .security-note {
            margin-top: 25px;

            padding: 13px 15px;

            border-radius: 12px;

            background: #f5f8ff;

            color: #6b7280;

            font-size: 12px;
        }

        .security-note i {
            color: #0d6efd;
        }

        .copyright {
            margin-top: 30px;

            text-align: center;

            color: #9ca3af;

            font-size: 12px;
        }

        @media (max-width: 767px) {

            body {
                padding: 15px;
            }

            .login-left {
                min-height: auto;

                padding: 35px 25px;
            }

            .login-right {
                padding: 35px 25px;
            }

            .school-name {
                font-size: 24px;
            }

            .login-title {
                font-size: 25px;
            }
        }

    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="card login-card">

        <div class="row g-0">

            {{-- KIRI --}}
            <div class="col-lg-6">

                <div class="login-left">

                    <div class="brand-logo">

                                    <img
        src="{{ asset('assets/images/logo.jpg') }}"
        alt="Logo SMK PGRI 3 Denpasar"
    >

                    </div>

                    <div class="school-name">
                        SMK PGRI 3 DENPASAR
                    </div>

                    <div class="school-description">

                        Selamat datang di sistem pengelolaan
                        website sekolah.

                        Kelola informasi, program keahlian,
                        alumni, galeri, berita, partnership,
                        dan seluruh konten website dari
                        satu dashboard.

                    </div>

                </div>

            </div>


            {{-- KANAN --}}
            <div class="col-lg-6">

                <div class="login-right">

                    <div class="login-title">
                        Selamat Datang
                    </div>

                    <div class="login-subtitle">
                        Silakan login untuk masuk ke Dashboard Admin.
                    </div>


                    @if ($errors->any())

                        <div class="alert alert-danger">

                            <i class="bi bi-exclamation-triangle me-2"></i>

                            {{ $errors->first() }}

                        </div>

                    @endif


                    <form
                        action="{{ route('login.process') }}"
                        method="POST"
                    >

                        @csrf


                        {{-- USERNAME --}}
                        <div class="mb-4">

                            <label
                                for="username"
                                class="form-label"
                            >
                                Username
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-person"></i>
                                </span>

                                <input
                                    type="text"
                                    name="username"
                                    id="username"
                                    class="form-control"
                                    value="{{ old('username') }}"
                                    placeholder="Masukkan username"
                                    autocomplete="username"
                                    required
                                    autofocus
                                >

                            </div>

                        </div>


                        {{-- PASSWORD --}}
                        <div class="mb-3">

                            <label
                                for="password"
                                class="form-label"
                            >
                                Password
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-lock"></i>
                                </span>

                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    class="form-control"
                                    placeholder="Masukkan password"
                                    autocomplete="current-password"
                                    required
                                >

                                <span
                                    class="input-group-text password-toggle"
                                    onclick="togglePassword()"
                                >
                                    <i
                                        class="bi bi-eye"
                                        id="passwordIcon"
                                    ></i>
                                </span>

                            </div>

                        </div>


                        {{-- REMEMBER --}}
                        <div class="form-check mb-4">

                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                                class="form-check-input"
                                id="remember"
                            >

                            <label
                                class="form-check-label"
                                for="remember"
                            >
                                Ingat saya
                            </label>

                        </div>


                        <button
                            type="submit"
                            class="login-button"
                        >

                            <i class="bi bi-box-arrow-in-right me-2"></i>

                            Masuk ke Dashboard

                        </button>


                        <div class="security-note">

                            <i class="bi bi-shield-lock me-2"></i>

                            Sistem dilindungi dengan autentikasi
                            dan pembatasan percobaan login.

                        </div>

                    </form>


                    <div class="copyright">

                        © {{ date('Y') }}
                        SMK PGRI 3 DENPASAR

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<script>

function togglePassword()
{
    const password = document.getElementById('password');

    const icon = document.getElementById('passwordIcon');

    if (password.type === 'password') {

        password.type = 'text';

        icon.classList.remove('bi-eye');

        icon.classList.add('bi-eye-slash');

    } else {

        password.type = 'password';

        icon.classList.remove('bi-eye-slash');

        icon.classList.add('bi-eye');

    }
}

</script>

</body>

</html>