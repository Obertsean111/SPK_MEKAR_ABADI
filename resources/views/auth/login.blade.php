<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('images/logo_ma.png') }}">
    <title>Login SPK - CV Mekar Abadi</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>

        /* =====================================================
           BACKGROUND
        ===================================================== */

        html,
        body {
            width: 100%;
            min-height: 100%;
            margin: 0;
        }

        body {
            position: relative;
            min-height: 100vh;
            overflow: hidden;
            font-family: Arial, Helvetica, sans-serif;

            /* Animasi halaman */
            animation: pageFadeIn 1s ease forwards;
        }

        /* Wallpaper */

        body::before {
            content: "";
            position: fixed;
            inset: -15px;

            background-image: url('{{ asset('images/wallpaper.png') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            filter: blur(8px);
            transform: scale(1.05);

            z-index: -2;

            /* Animasi background */
            animation: backgroundZoom 1.8s ease-out forwards;
        }

        /* Lapisan putih transparan */

        body::after {
            content: "";
            position: fixed;
            inset: 0;

            background: rgba(255, 255, 255, 0.35);

            z-index: -1;

            animation: overlayFade 1.2s ease forwards;
        }


        /* =====================================================
           LOGIN CONTAINER
        ===================================================== */

        .login-wrapper {
            min-height: 100vh;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 30px 15px;

            position: relative;
            z-index: 1;
        }


        /* =====================================================
           LOGIN CARD
        ===================================================== */

        .login-card {
            width: 100%;
            max-width: 430px;

            background: rgba(255, 255, 255, 0.95);

            border: none;
            border-radius: 18px;

            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.18);

            overflow: hidden;

            /* Kondisi awal animasi */
            opacity: 0;
            transform: translateY(45px) scale(0.96);

            animation: cardAppear 0.9s cubic-bezier(.22, .61, .36, 1)
                       0.25s forwards;

            transition:
                transform 0.3s ease,
                box-shadow 0.3s ease;
        }

        /* Efek ketika mouse diarahkan ke card */

        .login-card:hover {
            transform: translateY(-3px) scale(1.005);

            box-shadow:
                0 18px 45px rgba(0, 0, 0, 0.22);
        }


        /* =====================================================
           LOGIN CONTENT
        ===================================================== */

        .login-body {
            padding: 35px;
        }


        /* =====================================================
           LOGO
        ===================================================== */

        .logo-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;

            margin-bottom: 25px;

            opacity: 0;
            transform: translateY(-25px) scale(0.75);

            animation: logoAppear 0.8s cubic-bezier(.34, 1.56, .64, 1)
                       0.75s forwards;
        }

        .logo-wrapper img {
            width: 120px;
            height: 120px;

            object-fit: contain;

            display: block;

            transition:
                transform 0.3s ease,
                filter 0.3s ease;
        }

        /* Logo sedikit membesar ketika hover */

        .logo-wrapper img:hover {
            transform: scale(1.06) rotate(1deg);

            filter:
                drop-shadow(0 8px 12px rgba(0, 0, 0, 0.15));
        }


        /* =====================================================
           TITLE
        ===================================================== */

        .login-title {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 5px;
            text-align: center;
            color: #212529;

            opacity: 0;
            transform: translateY(15px);

            animation: textAppear 0.6s ease-out
                       1.05s forwards;
        }

        .company-name {
            font-size: 24px;
            font-weight: 600;
            text-align: center;
            color: #212529;
            margin-bottom: 20px;

            opacity: 0;
            transform: translateY(15px);

            animation: textAppear 0.6s ease-out
                       1.18s forwards;
        }


        /* =====================================================
           FORM
        ===================================================== */

        .form-label {
            font-weight: 600;
            margin-bottom: 7px;
        }

        .form-control {
            height: 45px;

            border-radius: 8px;
            border: 1px solid #ced4da;

            padding: 10px 13px;

            transition:
                border-color 0.25s ease,
                box-shadow 0.25s ease,
                transform 0.25s ease;
        }

        .form-control:focus {
            border-color: #dc3545;

            box-shadow:
                0 0 0 0.2rem rgba(220, 53, 69, 0.15);

            transform: translateY(-2px);
        }

        .form-control:hover {
            border-color: #adb5bd;
        }


        /* =====================================================
           FORM ANIMATION
        ===================================================== */

        .form-group-animation {
            opacity: 0;
            transform: translateX(-20px);

            animation: formAppear 0.6s ease-out forwards;
        }

        .email-animation {
            animation-delay: 1.35s;
        }

        .password-animation {
            animation-delay: 1.50s;
        }


        /* =====================================================
           ERROR MESSAGE
        ===================================================== */

        .login-error {
            animation:
                errorAppear 0.5s ease-out forwards,
                errorShake 0.45s ease-in-out 0.5s;

            transform-origin: center;
        }


        /* =====================================================
           LOGIN BUTTON
        ===================================================== */

        .login-button {
            width: 100%;

            height: 45px;

            border: none;
            border-radius: 8px;

            font-weight: 600;

            margin-top: 5px;

            opacity: 0;
            transform: translateY(15px);

            animation: buttonAppear 0.6s ease-out
                       1.75s forwards;

            transition:
                transform 0.25s ease,
                box-shadow 0.25s ease,
                background-color 0.25s ease;
        }

        .login-button:hover {
            transform: translateY(-3px);

            box-shadow:
                0 7px 18px rgba(220, 53, 69, 0.30);
        }

        .login-button:active {
            transform: translateY(0);

            box-shadow:
                0 3px 8px rgba(220, 53, 69, 0.20);
        }

        /* Loading ketika login */

        .login-button.loading {
            pointer-events: none;
            opacity: 0.8;
        }

        .login-button.loading::after {
            content: "";

            display: inline-block;

            width: 15px;
            height: 15px;

            margin-left: 8px;

            border: 2px solid rgba(255,255,255,0.5);
            border-top-color: #ffffff;

            border-radius: 50%;

            vertical-align: -2px;

            animation: spinner 0.7s linear infinite;
        }


        /* =====================================================
           FOOTER
        ===================================================== */

        .app-footer {
            position: fixed;

            bottom: 15px;
            left: 0;
            right: 0;

            text-align: center;

            z-index: 2;

            opacity: 0;

            animation: footerAppear 0.7s ease-out
                       2s forwards;
        }


        /* =====================================================
           KEYFRAMES
        ===================================================== */

        @keyframes pageFadeIn {

            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }

        }


        @keyframes backgroundZoom {

            from {
                transform: scale(1.12);
            }

            to {
                transform: scale(1.05);
            }

        }


        @keyframes overlayFade {

            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }

        }


        @keyframes cardAppear {

            0% {
                opacity: 0;
                transform: translateY(45px) scale(0.96);
            }

            70% {
                opacity: 1;
                transform: translateY(-4px) scale(1.01);
            }

            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }

        }


        @keyframes logoAppear {

            0% {
                opacity: 0;
                transform: translateY(-25px) scale(0.75);
            }

            70% {
                opacity: 1;
                transform: translateY(4px) scale(1.05);
            }

            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }

        }


        @keyframes textAppear {

            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }

        }


        @keyframes formAppear {

            from {
                opacity: 0;
                transform: translateX(-20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }

        }


        @keyframes buttonAppear {

            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }

        }


        @keyframes errorAppear {

            from {
                opacity: 0;
                transform: translateY(-8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }

        }


        @keyframes errorShake {

            0%,
            100% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-5px);
            }

            50% {
                transform: translateX(5px);
            }

            75% {
                transform: translateX(-3px);
            }

        }


        @keyframes spinner {

            to {
                transform: rotate(360deg);
            }

        }


        @keyframes footerAppear {

            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }

        }


        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media (max-width: 576px) {

            .login-body {
                padding: 28px 22px;
            }

            .login-title {
                font-size: 21px;
            }

            .company-name {
                font-size: 16px;
            }

            .logo-wrapper img {
                width: 100px;
                height: 100px;
            }

            .app-footer {
                bottom: 8px;
                font-size: 13px;
            }

        }

    </style>

</head>


<body>

    <div class="login-wrapper">

        <div class="login-card">

            <div class="login-body">

                <!-- LOGO -->
                <div class="logo-wrapper">

                    <img
                        src="{{ asset('images/logo_ma.png') }}"
                        alt="Logo CV Mekar Abadi"
                    >

                </div>


                <!-- JUDUL -->
                <h4 class="login-title">
                    SPK Prioritas Restock
                </h4>


                <!-- NAMA PERUSAHAAN -->
                <div class="company-name">
                    CV Mekar Abadi
                </div>


                <!-- FORM LOGIN -->
                <form
                    method="post"
                    action="{{ route('login.post') }}"
                    id="loginForm"
                >

                    @csrf


                    <!-- EMAIL -->
                    <div class="mb-3 form-group-animation email-animation">

                        <label
                            for="email"
                            class="form-label"
                        >
                            Email
                        </label>

                        <input
                            id="email"
                            name="email"
                            type="email"
                            class="form-control"
                            value="{{ old('email') }}"
                            placeholder="Masukkan email"
                            autocomplete="email"
                            required
                        >

                    </div>


                    <!-- PASSWORD -->
                    <div class="mb-3 form-group-animation password-animation">

                        <label
                            for="password"
                            class="form-label"
                        >
                            Password
                        </label>

                        <input
                            id="password"
                            name="password"
                            type="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >

                    </div>


                    <!-- ERROR LOGIN -->
                    @if ($errors->any())

                        <div class="alert alert-danger py-2 login-error">

                            <ul class="mb-0 ps-3">

                                @foreach ($errors->all() as $error)

                                    <li>{{ $error }}</li>

                                @endforeach

                            </ul>

                        </div>

                    @endif


                    <!-- TOMBOL LOGIN -->
                    <button
                        type="submit"
                        class="btn btn-danger login-button"
                        id="loginButton"
                    >
                        Login
                    </button>

                </form>

            </div>

        </div>

    </div>


    <!-- FOOTER -->

    <footer class="app-footer">

        <div class="text-muted text-center">
            © {{ date('Y') }} CV Mekar Abadi
        </div>

    </footer>


    <!-- =====================================================
         JAVASCRIPT
    ===================================================== -->

    <script>

        const loginForm = document.getElementById('loginForm');
        const loginButton = document.getElementById('loginButton');

        loginForm.addEventListener('submit', function () {

            loginButton.classList.add('loading');

            loginButton.innerHTML = 'Memproses...';

        });

    </script>

</body>

</html>