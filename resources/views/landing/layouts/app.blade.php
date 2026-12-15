<!DOCTYPE html>
<html lang="id">
<!--<< Header Area >>-->

<head>
    @include('landing.layouts.head')
</head>

<body class="body-bg">

    <!-- Back To Top start -->
    <!-- <button id="back-top" class="back-to-top">
            <i class="fa-regular fa-arrow-up"></i>
        </button> -->

    <!-- Preloader Start -->
    <div id="preloader" class="preloader">
        <div class="animation-preloader">
            <div class="spinner">
            </div>
            <div class="txt-loading">
                <span data-text-preloader="A" class="letters-loading">
                    A
                </span>
                <span data-text-preloader="R" class="letters-loading">
                    R
                </span>
                <span data-text-preloader="E" class="letters-loading">
                    E
                </span>
                <span data-text-preloader="N" class="letters-loading">
                    N
                </span>
                <span data-text-preloader="A" class="letters-loading">
                    A
                </span>
            </div>
            <p class="text-center">Loading</p>
        </div>
        <div class="loader">
            <div class="row">
                <div class="col-3 loader-section section-left">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-left">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-right">
                    <div class="bg"></div>
                </div>
                <div class="col-3 loader-section section-right">
                    <div class="bg"></div>
                </div>
            </div>
        </div>
    </div>

    <!---- Menu Style 01 (Offcanvas Mobile & Info Sidebar) -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasMenu_btn" aria-labelledby="offcanvasExampleLabel">
        <div class="offcanvas-header border-bottom">
            <div class="offcanvas-title" id="offcanvasExampleLabel">
                <img src="{{ asset('assets/landing/img/logo/log-black.png') }}" alt="Logo Arena E-Sports"
                    class="offcanvas-logo-img">
            </div>
            <button type="button" class="w-32px h-32px rounded d-center theme-bg text-white" data-bs-dismiss="offcanvas"
                aria-label="Close">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="offcanvas-body">
            <div class="px-3">
                <ul class="menu-style-offcanvas d-flex flex-column gap-3">
                    <li>
                        <a href="{{ route('home') }}"
                            class="border-bottom rounded-1 py-2 pe-3 w-100 d-flex align-items-center justify-content-between">
                            Home
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('tournaments') }}"
                            class="border-bottom rounded-1 py-2 pe-3 w-100 d-flex align-items-center justify-content-between">
                            Turnamen
                        </a>
                    </li>
                    <li class="has-toggle">
                        <a href="javascript:void(0)"
                            class="clickAble border-bottom rounded-1 py-2 pe-3 w-100 d-flex align-items-center justify-content-between">
                            Pertandingan
                            <i class="fas fa-angle-down"></i>
                        </a>
                        <ul class="submenu px-4 pt-2">
                            <li><a href="{{ route('schedule') }}">Jadwal Pertandingan</a></li>
                            <li><a href="{{ route('results') }}">Hasil Pertandingan</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="{{ route('articles') }}"
                            class="border-bottom rounded-1 py-2 pe-3 w-100 d-flex align-items-center justify-content-between">
                            Artikel
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('leaderboard') }}"
                            class="border-bottom rounded-1 py-2 pe-3 w-100 d-flex align-items-center justify-content-between">
                            Leaderboard
                        </a>
                    </li>
                    @auth
                        <li>
                            <a href="{{ route('history') }}"
                                class="border-bottom rounded-1 py-2 pe-3 w-100 d-flex align-items-center justify-content-between">
                                Riwayat Event & Title
                            </a>
                        </li>
                    @endauth
                </ul>

                <div class="offcanvas__contact mt-4">
                    <h4 class="mb-2">Sekretariat Panitia</h4>
                    <ul>
                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon">
                                <i class="fal fa-map-marker-alt"></i>
                            </div>
                            <div class="offcanvas__contact-text">
                                <a href="{{ route('home') }}">Arena E-Sports Hub, Semarang</a>
                            </div>
                        </li>
                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon mr-15">
                                <i class="fal fa-envelope"></i>
                            </div>
                            <div class="offcanvas__contact-text">
                                <a href="mailto:panitia@arenaesports.id">
                                    <span>panitia@arenaesports.id</span>
                                </a>
                            </div>
                        </li>
                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon mr-15">
                                <i class="fal fa-clock"></i>
                            </div>
                            <div class="offcanvas__contact-text">
                                <span>Senin - Minggu, 09:00 - 22:00 WIB</span>
                            </div>
                        </li>
                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon mr-15">
                                <i class="far fa-phone"></i>
                            </div>
                            <div class="offcanvas__contact-text">
                                <a href="tel:+6281234567890" class="d-block">+62 812 3456 7890</a>
                            </div>
                        </li>
                    </ul>
                    <div class="header-button mt-4 d-flex flex-column gap-2">
                        @auth
                            <a href="{{ route('history') }}"
                                class="theme-btn d-inline-flex text-white justify-content-center align-items-center gap-xxl-2 gap-2 fs-16 rounded-1 fw-500 black-clr overflow-hidden">
                                Riwayat Event & Title
                                <i class="fa-solid fa-medal"></i>
                            </a>
                            <a href="{{ route('dashboard') }}"
                                class="theme-btn btn-outline-blak d-inline-flex justify-content-center align-items-center gap-2 fs-16 rounded-1 fw-500">
                                Dashboard {{ auth()->user()->role === 'admin' ? 'Admin' : 'Peserta' }}
                                <i class="fa-solid fa-gauge-high"></i>
                            </a>
                            <form action="{{ route('logout') }}" method="POST" class="w-100">
                                @csrf
                                <button type="submit"
                                    class="theme-btn btn-outline-blak w-100 d-inline-flex justify-content-center align-items-center gap-2 fs-16 rounded-1 fw-500">
                                    Logout
                                    <i class="fa-solid fa-right-from-bracket"></i>
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}"
                                class="theme-btn d-inline-flex text-white justify-content-center align-items-center gap-xxl-2 gap-2 fs-16 rounded-1 fw-500 black-clr overflow-hidden">
                                Login Peserta / Admin
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                            <a href="{{ route('register') }}"
                                class="theme-btn btn-outline-blak d-inline-flex justify-content-center align-items-center gap-2 fs-16 rounded-1 fw-500">
                                Daftar Akun Baru
                                <i class="fa-solid fa-user-plus"></i>
                            </a>
                        @endauth
                    </div>
                    <div class="social-icon d-flex align-items-center">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-discord"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!---- Menu Style 01 End -->

    <!-- Header Section Start -->
    @include('landing.layouts.header')

    <!-- Main Content Section Start -->
    @yield('content')

    <!-- Footer Section Start -->
    @include('landing.layouts.footer')

    <!-- Scripts -->
    @include('landing.layouts.script')
    @yield('scripts')

</body>

</html>