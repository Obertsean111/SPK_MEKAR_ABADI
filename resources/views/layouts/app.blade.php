<!doctype html>
<html lang="id">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >
    <link rel="icon" type="image/png" href="{{ asset('images/logo_ma.png') }}">
    <title>SPK Restock - CV Mekar Abadi</title>


    {{-- Bootstrap --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    {{-- Bootstrap Icons --}}
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >


    <style>

        /* =========================================================
           GLOBAL
        ========================================================= */

        :root {

            --sidebar-width: 300px;
            --sidebar-collapsed-width: 72px;

            --sidebar-bg: #6f1004;
            --sidebar-hover: #4d0b03;

            --navbar-height: 64px;

            --transition:
                0.30s cubic-bezier(.22, .61, .36, 1);

            --soft-transition:
                0.20s ease;

        }


        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }


        html,
        body {
            min-height: 100%;
        }


        body {

            min-height: 100vh;

            margin: 0;

            position: relative;

            background: #888c94;

            font-family:
                Arial,
                Helvetica,
                sans-serif;

            overflow-x: hidden;

            /* Animasi masuk halaman */
            animation:
                bodyFadeIn
                0.45s
                ease-out;
        }


        /* =========================================================
           WALLPAPER
        ========================================================= */

        body::before {

            content: "";

            position: fixed;

            inset: 0;

            background-image:
                url('{{ asset('images/wallpaper.png') }}');

            background-size: cover;

            background-position: center;

            background-repeat: no-repeat;

            background-attachment: fixed;

            filter: blur(2px);

            transform: scale(1.05);

            z-index: -2;
        }


        /* =========================================================
           OVERLAY
        ========================================================= */

        body::after {

            content: "";

            position: fixed;

            inset: 0;

            background:
                rgba(58, 58, 58, 0.35);

            z-index: -1;

            pointer-events: none;
        }


        /* =========================================================
           MAIN WRAPPER
        ========================================================= */

        .app-wrapper {

            min-height: 100vh;

            display: flex;

            align-items: stretch;
        }


        /* =========================================================
           SIDEBAR
        ========================================================= */

        .sidebar {

            width:
                var(--sidebar-width);

            min-height: 100vh;

            background:
                var(--sidebar-bg);

            flex:
                0 0 var(--sidebar-width);

            position: relative;

            z-index: 1000;

            overflow-x: hidden;

            overflow-y: auto;

            transition:
                width var(--transition),
                flex-basis var(--transition),
                box-shadow var(--transition);
        }


        /* Sidebar collapsed */

        .app-wrapper.sidebar-collapsed .sidebar {

            width:
                var(--sidebar-collapsed-width);

            flex-basis:
                var(--sidebar-collapsed-width);
        }


        /* =========================================================
           BRAND
        ========================================================= */

        .brand {

            min-height: 82px;

            padding:
                20px 14px;

            display: flex;

            align-items: center;

            gap: 10px;

            color: white;

            font-weight: 700;

            white-space: nowrap;

            overflow: hidden;
        }


        .brand-logo {

            width: 42px;

            height: 42px;

            object-fit: contain;

            flex:
                0 0 42px;

            transition:
                transform 0.30s ease;
        }


        .brand-logo:hover {

            transform:
                scale(1.06);
        }


        .brand-text {

            line-height: 1.2;

            white-space: nowrap;

            overflow: hidden;

            opacity: 1;

            width: auto;

            transition:
                opacity 0.20s ease,
                width var(--transition);
        }


        /* Brand collapsed */

        .app-wrapper.sidebar-collapsed .brand {

            justify-content: center;

            padding-left: 10px;

            padding-right: 10px;
        }


        .app-wrapper.sidebar-collapsed .brand-text {

            opacity: 0;

            width: 0;
        }


        .app-wrapper.sidebar-collapsed .brand-logo {

            width: 42px;

            height: 42px;
        }


        /* =========================================================
           SIDEBAR MENU
        ========================================================= */

        .sidebar-menu {

            width: 100%;
        }


        .sidebar-menu a {

            width: 100%;

            min-height: 46px;

            padding:
                10px 16px;

            display: flex;

            align-items: center;

            gap: 12px;

            color: #ffffff;

            text-decoration: none;

            white-space: nowrap;

            border-radius: 0;

            transition:
                background-color var(--soft-transition),
                padding-left var(--soft-transition),
                transform var(--soft-transition);
        }


        .sidebar-menu a:hover {

            background:
                var(--sidebar-hover);

            padding-left: 20px;
        }


        .sidebar-menu a:active {

            transform:
                scale(0.985);
        }


        /* Icon */

        .sidebar-menu a i {

            width: 24px;

            min-width: 24px;

            text-align: center;

            font-size: 18px;

            flex-shrink: 0;

            transition:
                transform 0.20s ease;
        }


        .sidebar-menu a:hover i {

            transform:
                scale(1.08);
        }


        /* Text */

        .menu-text {

            opacity: 1;

            width: auto;

            overflow: hidden;

            transition:
                opacity 0.20s ease,
                width var(--transition);
        }


        /* Collapsed */

        .app-wrapper.sidebar-collapsed .sidebar-menu a {

            justify-content: center;

            padding-left: 10px;

            padding-right: 10px;
        }


        .app-wrapper.sidebar-collapsed .sidebar-menu a:hover {

            padding-left: 10px;

            padding-right: 10px;
        }


        .app-wrapper.sidebar-collapsed .menu-text {

            opacity: 0;

            width: 0;
        }


        /* =========================================================
           LOGOUT
        ========================================================= */

        .logout-wrapper {

            padding: 16px;
        }


        .logout-button {

            width: 100%;

            min-height: 38px;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 8px;

            transition:
                background-color 0.20s ease,
                color 0.20s ease,
                transform 0.20s ease,
                box-shadow 0.20s ease;
        }


        .logout-button:hover {

            background:
                #ffffff;

            color:
                var(--sidebar-bg);

            transform:
                translateY(-1px);

            box-shadow:
                0 5px 12px
                rgba(0, 0, 0, 0.15);
        }


        .app-wrapper.sidebar-collapsed .logout-wrapper {

            padding-left: 10px;

            padding-right: 10px;
        }


        .app-wrapper.sidebar-collapsed .logout-button {

            padding-left: 8px;

            padding-right: 8px;
        }


        .app-wrapper.sidebar-collapsed
        .logout-button .menu-text {

            width: 0;

            opacity: 0;
        }


        /* =========================================================
           MAIN CONTENT
        ========================================================= */

        .main-content {

            min-height: 100vh;

            display: flex;

            flex-direction: column;

            flex: 1;

            min-width: 0;

            transition:
                width var(--transition);
        }


        /* =========================================================
           TOP NAVBAR
        ========================================================= */

        .top-navbar {

            min-height:
                var(--navbar-height);

            background:
                rgba(255, 255, 255, 0.95);

            backdrop-filter:
                blur(8px);

            border-bottom:
                1px solid #dee2e6;

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding:
                0 24px;

            position: relative;

            z-index: 900;

            transition:
                box-shadow 0.25s ease;
        }


        .top-navbar:hover {

            box-shadow:
                0 3px 12px
                rgba(0, 0, 0, 0.06);
        }


        /* =========================================================
           NAVBAR LEFT
        ========================================================= */

        .navbar-left {

            display: flex;

            align-items: center;

            gap: 12px;

            min-width: 0;
        }


        .navbar-title {

            font-weight: 600;

            color:
                #212529;

            margin: 0;

            white-space: nowrap;

            overflow: hidden;

            text-overflow: ellipsis;
        }


        /* =========================================================
           SIDEBAR TOGGLE
        ========================================================= */

        .sidebar-toggle {

            width: 32px !important;

            height: 32px !important;

            min-width: 32px !important;

            max-width: 32px !important;

            padding: 0 !important;

            margin: 0 !important;

            border: none !important;

            border-radius: 5px !important;

            background:
                transparent !important;

            display: flex !important;

            flex-direction: column !important;

            align-items: center !important;

            justify-content: center !important;

            gap: 4px !important;

            cursor: pointer !important;

            flex:
                0 0 32px !important;

            box-shadow: none !important;

            transform: none !important;

            transition:
                background-color 0.20s ease,
                transform 0.20s ease !important;
        }


        .sidebar-toggle:hover {

            background:
                #f1f3f5 !important;
        }


        .sidebar-toggle:active {

            transform:
                scale(0.94) !important;
        }


        .hamburger-line {

            display: block !important;

            width: 17px !important;

            height: 2px !important;

            background:
                #343a40 !important;

            border-radius: 2px !important;

            margin: 0 !important;

            padding: 0 !important;

            transform: none !important;

            transition:
                transform 0.20s ease;
        }


        /* =========================================================
           USER PROFILE
        ========================================================= */

        .user-profile {

            display: flex;

            align-items: center;

            gap: 8px;

            flex-shrink: 0;

            animation:
                fadeIn 0.45s ease-out;
        }


        .profile-icon {

            width: 36px;

            height: 36px;

            border-radius: 50%;

            background:
                #172033;

            color: white;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 18px;

            transition:
                transform 0.25s ease,
                box-shadow 0.25s ease;
        }


        .profile-icon:hover {

            transform:
                scale(1.06);

            box-shadow:
                0 4px 12px
                rgba(0, 0, 0, 0.20);
        }


        .user-role {

            font-weight: 700;

            color:
                #495057;
        }


        /* =========================================================
           PAGE CONTENT
        ========================================================= */

        .page-content {

            flex-grow: 1;

            padding: 24px;

            animation:
                pageContentIn
                0.50s
                cubic-bezier(.22, .61, .36, 1);
        }


        /* =========================================================
           DASHBOARD HEADER
        ========================================================= */

        .dashboard-header-box {

            background:
                rgba(255, 255, 255, 0.92);

            padding:
                14px 20px;

            border-radius: 12px;

            box-shadow:
                0 4px 15px
                rgba(0, 0, 0, 0.08);

            display: inline-block;

            animation:
                headerIn
                0.50s
                ease-out;
        }


        .dashboard-header-box h3 {

            font-weight: 700;

            color:
                #212529;
        }


        .dashboard-header-box p {

            color:
                #495057 !important;
        }


        /* =========================================================
           CARD
        ========================================================= */

        .card {

            background:
                rgba(255, 255, 255, 0.95);

            border:
                1px solid
                rgba(0, 0, 0, 0.06);

            box-shadow:
                0 4px 12px
                rgba(0, 0, 0, 0.10);

            transition:
                transform 0.25s ease,
                box-shadow 0.25s ease;
        }


        .card:hover {

            transform:
                translateY(-2px);

            box-shadow:
                0 8px 22px
                rgba(0, 0, 0, 0.12);
        }


        /* =========================================================
           BUTTON
        ========================================================= */

        .btn {

            transition:
                transform 0.20s ease,
                box-shadow 0.20s ease,
                background-color 0.20s ease,
                border-color 0.20s ease;
        }


        .btn:hover {

            transform:
                translateY(-1px);

            box-shadow:
                0 4px 10px
                rgba(0, 0, 0, 0.10);
        }


        .btn:active {

            transform:
                translateY(0);
        }


        /* =========================================================
           FORM INPUT
        ========================================================= */

        .form-control,
        .form-select {

            transition:
                border-color 0.20s ease,
                box-shadow 0.20s ease,
                transform 0.20s ease;
        }


        .form-control:focus,
        .form-select:focus {

            transform:
                translateY(-1px);
        }


        /* =========================================================
           TABLE
        ========================================================= */

        .table {

            background:
                rgba(255, 255, 255, 0.95);
        }


        .table tbody tr {

            transition:
                background-color 0.20s ease;
        }


        .table tbody tr:hover {

            background-color:
                rgba(111, 16, 4, 0.045);
        }


        /* =========================================================
           ALERT
        ========================================================= */

        .alert {

            animation:
                alertIn
                0.40s
                ease-out;
        }


        /* =========================================================
           PAGINATION
        ========================================================= */

        .pagination .page-link {

            transition:
                background-color 0.20s ease,
                color 0.20s ease,
                transform 0.20s ease;
        }


        .pagination .page-link:hover {

            transform:
                translateY(-1px);
        }


        /* =========================================================
           DROPDOWN
        ========================================================= */

        .dropdown-menu {

            animation:
                dropdownIn
                0.18s
                ease-out;

            transform-origin:
                top right;
        }


        /* =========================================================
           FOOTER
        ========================================================= */

        .app-footer {

            background:
                #403e3e;

            color:
                white;

            padding:
                16px 24px;

            font-size:
                14px;

            flex-shrink: 0;
        }


        .app-footer .text-muted {

            color:
                #ffffff !important;
        }


        /* =========================================================
           PAGE TRANSITION
        ========================================================= */

        body.page-exit .page-content {

            opacity: 0;

            transform:
                translateY(5px);

            transition:
                opacity 0.18s ease,
                transform 0.18s ease;
        }


        /* =========================================================
           ANIMATION
        ========================================================= */

        @keyframes bodyFadeIn {

            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }

        }


        @keyframes pageContentIn {

            from {

                opacity: 0;

                transform:
                    translateY(10px);
            }

            to {

                opacity: 1;

                transform:
                    translateY(0);
            }

        }


        @keyframes headerIn {

            from {

                opacity: 0;

                transform:
                    translateY(7px);
            }

            to {

                opacity: 1;

                transform:
                    translateY(0);
            }

        }


        @keyframes fadeIn {

            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }

        }


        @keyframes alertIn {

            from {

                opacity: 0;

                transform:
                    translateY(-7px);
            }

            to {

                opacity: 1;

                transform:
                    translateY(0);
            }

        }


        @keyframes dropdownIn {

            from {

                opacity: 0;

                transform:
                    translateY(-4px)
                    scale(0.98);
            }

            to {

                opacity: 1;

                transform:
                    translateY(0)
                    scale(1);
            }

        }


        /* =========================================================
           RESPONSIVE
        ========================================================= */

        @media (max-width: 768px) {

            .sidebar {

                width:
                    var(--sidebar-width);

                flex-basis:
                    var(--sidebar-width);
            }


            .app-wrapper.sidebar-collapsed .sidebar {

                width:
                    var(--sidebar-collapsed-width);

                flex-basis:
                    var(--sidebar-collapsed-width);
            }


            .top-navbar {

                padding:
                    0 15px;
            }


            .navbar-title {

                font-size:
                    14px;
            }


            .page-content {

                padding:
                    15px;
            }


            .brand {

                font-size:
                    13px;
            }


            .brand-logo {

                width:
                    36px;

                height:
                    36px;
            }


            .app-wrapper.sidebar-collapsed
            .brand-logo {

                width:
                    40px;

                height:
                    40px;
            }

        }


        @media (max-width: 576px) {

            .user-role {

                display:
                    none;
            }


            .navbar-title {

                font-size:
                    13px;
            }


            .page-content {

                padding:
                    12px;
            }


            .app-footer {

                padding:
                    14px 12px;

                font-size:
                    13px;
            }

        }


        /* =========================================================
           REDUCED MOTION
        ========================================================= */

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {

                animation-duration:
                    0.01ms !important;

                animation-iteration-count:
                    1 !important;

                transition-duration:
                    0.01ms !important;

                scroll-behavior:
                    auto !important;
            }

        }

    </style>

</head>


<body>


<div
    class="app-wrapper"
    id="appWrapper"
>


    {{-- =====================================================
         SIDEBAR
    ====================================================== --}}

    <aside class="sidebar">


        {{-- BRAND --}}

        <div class="brand">

            <img
                src="{{ asset('images/logo_ma.png') }}"
                alt="Logo CV Mekar Abadi"
                class="brand-logo"
            >

            <span class="brand-text">
                SPK CV MEKAR ABADI
            </span>

        </div>


        {{-- MENU --}}

        <nav class="sidebar-menu">


            @if(Auth::user()->role === 'ppic')
            <a href="{{ route('dashboard') }}">

                <i class="bi bi-speedometer2"></i>

                <span class="menu-text">
                    Dashboard
                </span>

            </a>


            <a href="{{ route('products.index') }}">

                <i class="bi bi-box-seam"></i>

                <span class="menu-text">
                    Data Produk
                </span>

            </a>


            <a href="{{ route('sales.index') }}">

                <i class="bi bi-cart3"></i>

                <span class="menu-text">
                    Data Penjualan
                </span>

            </a>


            <a href="{{ route('stocks.index') }}">

                <i class="bi bi-boxes"></i>

                <span class="menu-text">
                    Data Stok
                </span>

            </a>


            <a href="{{ route('criteria.index') }}">

                <i class="bi bi-list-check"></i>

                <span class="menu-text">
                    Kriteria & ROC
                </span>

            </a>


            <a href="{{ route('calculation.index') }}">

                <i class="bi bi-calculator"></i>

                <span class="menu-text">
                    Perhitungan ROC-SAW
                </span>

            </a>


            @endif
            <a href="{{ route('results.index') }}">

                <i class="bi bi-bar-chart-line"></i>

                <span class="menu-text">
                    Hasil Ranking
                </span>

            </a>


            <a href="{{ route('calculation.history') }}">

                <i class="bi bi-clock-history"></i>

                <span class="menu-text">
                    Riwayat Ranking
                </span>

            </a>



        </nav>


        {{-- LOGOUT --}}

        <div class="logout-wrapper">

            <form
                action="{{ route('logout') }}"
                method="POST"
            >

                @csrf

                <button
                    type="submit"
                    class="btn btn-outline-light btn-sm logout-button"
                >

                    <i class="bi bi-box-arrow-right"></i>

                    <span class="menu-text">
                        Logout
                    </span>

                </button>

            </form>

        </div>


    </aside>


    {{-- =====================================================
         MAIN CONTENT
    ====================================================== --}}

    <main class="main-content">


        {{-- =================================================
             NAVBAR
        ================================================== --}}

        <nav class="top-navbar">


            <div class="navbar-left">


                <button
                    type="button"
                    class="sidebar-toggle"
                    id="sidebarToggle"
                    aria-label="Buka atau tutup sidebar"
                    title="Buka/Tutup Sidebar"
                >

                    <span class="hamburger-line"></span>

                    <span class="hamburger-line"></span>

                    <span class="hamburger-line"></span>

                </button>


                <span class="navbar-title">

                    Sistem Pendukung Keputusan Prioritas Restock

                </span>


            </div>


            @auth

            <div class="user-profile">

                <div class="profile-icon">

                    <i class="bi bi-person-fill"></i>

                </div>


                <span class="user-role">

                    {{ Auth::user()->name }} ({{ Auth::user()->role === 'ppic' ? 'PPIC' : 'Karyawan' }})

                </span>

            </div>

            @endauth


        </nav>


        {{-- =================================================
             PAGE CONTENT
        ================================================== --}}

        <div class="page-content">


            {{-- NOTIFIKASI SUCCESS --}}

            @if(session('ok'))

                <div
                    class="alert alert-success alert-dismissible fade show"
                    role="alert"
                >

                    <i class="bi bi-check-circle-fill me-2"></i>

                    {{ session('ok') }}

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close"
                    ></button>

                </div>

            @endif


            {{-- NOTIFIKASI WARNING --}}

            @if(session('warning'))

                <div
                    class="alert alert-warning alert-dismissible fade show"
                    role="alert"
                >

                    <i class="bi bi-exclamation-triangle-fill me-2"></i>

                    {{ session('warning') }}

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close"
                    ></button>

                </div>

            @endif


            {{-- NOTIFIKASI ERROR --}}

            @if(session('error'))

                <div
                    class="alert alert-danger alert-dismissible fade show"
                    role="alert"
                >

                    <i class="bi bi-x-circle-fill me-2"></i>

                    {{ session('error') }}

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close"
                    ></button>

                </div>

            @endif


            {{-- VALIDATION ERROR --}}

            @if($errors->any())

                <div
                    class="alert alert-danger alert-dismissible fade show"
                    role="alert"
                >

                    <i class="bi bi-x-circle-fill me-2"></i>

                    <strong>
                        Terjadi kesalahan:
                    </strong>


                    <ul class="mb-0 mt-2">

                        @foreach($errors->all() as $e)

                            <li>
                                {{ $e }}
                            </li>

                        @endforeach

                    </ul>


                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close"
                    ></button>

                </div>

            @endif


            {{-- ISI HALAMAN --}}

            @yield('content')


        </div>


        {{-- =================================================
             FOOTER
        ================================================== --}}

        <footer class="app-footer">

            <div class="text-center">

                © {{ date('Y') }} CV Mekar Abadi

            </div>

        </footer>


    </main>


</div>


{{-- =========================================================
     BOOTSTRAP JAVASCRIPT
========================================================= --}}

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>


<script>

document.addEventListener('DOMContentLoaded', function () {


    /* =====================================================
       ELEMENT
    ===================================================== */

    const appWrapper =
        document.getElementById('appWrapper');

    const sidebarToggle =
        document.getElementById('sidebarToggle');


    if (!appWrapper || !sidebarToggle) {

        console.error(
            'appWrapper atau sidebarToggle tidak ditemukan.'
        );

        return;
    }


    /* =====================================================
       SIDEBAR STATE
    ===================================================== */

    const savedState =
        localStorage.getItem('sidebarCollapsed');


    if (savedState === 'true') {

        appWrapper.classList.add(
            'sidebar-collapsed'
        );

    }


    /* =====================================================
       TOGGLE SIDEBAR
    ===================================================== */

    sidebarToggle.addEventListener(
        'click',
        function () {


            appWrapper.classList.toggle(
                'sidebar-collapsed'
            );


            const collapsed =
                appWrapper.classList.contains(
                    'sidebar-collapsed'
                );


            localStorage.setItem(
                'sidebarCollapsed',
                collapsed
            );


        }
    );


    /* =====================================================
       PAGE TRANSITION
    ===================================================== */

    const navigationLinks =
        document.querySelectorAll(
            '.sidebar-menu a'
        );


    navigationLinks.forEach(
        function (link) {


            link.addEventListener(
                'click',
                function (event) {


                    const href =
                        link.getAttribute('href');


                    if (!href) {
                        return;
                    }


                    /*
                     * Jangan mengganggu
                     * CTRL + CLICK
                     * atau middle click
                     */

                    if (
                        event.ctrlKey ||
                        event.metaKey ||
                        event.shiftKey ||
                        event.button !== 0
                    ) {

                        return;

                    }


                    /*
                     * Jika link halaman
                     * yang sama, tidak perlu
                     * animasi keluar.
                     */

                    if (
                        window.location.href ===
                        link.href
                    ) {

                        return;

                    }


                    event.preventDefault();


                    document.body.classList.add(
                        'page-exit'
                    );


                    setTimeout(
                        function () {

                            window.location.href =
                                href;

                        },
                        180
                    );


                }
            );


        }
    );


});

</script>


</body>

</html>