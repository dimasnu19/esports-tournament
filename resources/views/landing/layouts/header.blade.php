<header id="header-sticky" class="header-1 white-variation">
    <div class="container">
        <div class="mega-menu-wrapper">
            <div class="header-main">
                <!-- Tombol Menu Offcanvas & Hotline Panitia -->
                <div class="d-flex align-items-center gap-3">
                    <button type="button"
                        class="destop-bars w-40px h-40px border-white rounded-circle d-center text-white fs-20"
                        data-bs-toggle="offcanvas" data-bs-target="#offcanvasMenu_btn"
                        aria-label="Buka Menu Navigasi">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <div class="logo d-none d-xl-block">
                        <a href="{{ route('home') }}" class="header-logo">
                            <img src="{{ asset('assets/landing/img/logo/logo-white.png') }}"
                                alt="Logo Turnamen E-Sports">
                        </a>
                    </div>
                </div>

                <!-- Navigasi Desktop Publik -->
                <nav class="d-none d-xl-flex align-items-center gap-4">
                    <a href="{{ route('home') }}"
                        class="text-white fs-15 fw-semibold link-effect {{ request()->routeIs('home') ? 'text-decoration-underline' : '' }}">
                        Home
                    </a>
                    <a href="{{ route('tournaments') }}"
                        class="text-white fs-15 fw-semibold link-effect {{ request()->routeIs('tournaments*') ? 'text-decoration-underline' : '' }}">
                        Turnamen
                    </a>
                    <a href="{{ route('schedule') }}"
                        class="text-white fs-15 fw-semibold link-effect {{ request()->routeIs('schedule') ? 'text-decoration-underline' : '' }}">
                        Jadwal
                    </a>
                    <a href="{{ route('results') }}"
                        class="text-white fs-15 fw-semibold link-effect {{ request()->routeIs('results') ? 'text-decoration-underline' : '' }}">
                        Hasil
                    </a>
                    <a href="{{ route('articles') }}"
                        class="text-white fs-15 fw-semibold link-effect {{ request()->routeIs('articles*') ? 'text-decoration-underline' : '' }}">
                        Artikel
                    </a>
                    <a href="{{ route('leaderboard') }}"
                        class="text-white fs-15 fw-semibold link-effect {{ request()->routeIs('leaderboard') ? 'text-decoration-underline' : '' }}">
                        Leaderboard
                    </a>
                    @auth
                        <a href="{{ route('history') }}"
                            class="text-white fs-15 fw-semibold link-effect {{ request()->routeIs('history') ? 'text-decoration-underline' : '' }}">
                            Riwayat Event
                        </a>
                    @endauth
                </nav>

                <!-- Logo Mobile & Akses Cepat -->
                <div class="header-left d-xl-none">
                    <a href="{{ route('tournaments') }}"
                        class="d-lg-none d-flex tolly-icon-hover tolly-icon position-relative w-40px h-40px border-white rounded-circle d-center text-white"
                        title="Turnamen Aktif">
                        <i class="fa-solid fa-trophy fs-16"></i>
                        <span class="count-quan d-center">{{ $activeTournamentsCount ?? '00' }}</span>
                    </a>
                    <div class="logo">
                        <a href="{{ route('home') }}" class="header-logo">
                            <img src="{{ asset('assets/landing/img/logo/logo-white.png') }}"
                                alt="Logo Turnamen E-Sports">
                        </a>
                    </div>
                </div>

                <!-- Akses Cepat Desktop & Autentikasi -->
                <div class="d-lg-flex d-none align-items-center gap-2">
                    <a href="{{ route('tournaments') }}"
                        class="tolly-icon tolly-icon-hover position-relative w-40px h-40px border-white rounded-circle d-center text-white"
                        title="Turnamen Aktif">
                        <i class="fa-solid fa-trophy fs-16"></i>
                        <span class="count-quan d-center">{{ $activeTournamentsCount ?? '00' }}</span>
                    </a>

                    @auth
                        <a href="{{ route('history') }}"
                            class="border-white tolly-icon-hover rounded-pill d-center gap-2 fw-bold text-white fs-14 h-40px px-3"
                            title="Riwayat Event & Title Juara">
                            <i class="fa-solid fa-medal"></i>
                            Riwayat
                        </a>
                        <a href="{{ route('dashboard') }}"
                            class="border-white tolly-icon-hover rounded-pill d-center gap-2 fw-bold text-white fs-14 h-40px px-3">
                            <i class="fa-solid fa-gauge-high"></i>
                            Dashboard
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                            @csrf
                            <button type="submit"
                                class="border-white bg-transparent tolly-icon-hover rounded-pill d-center gap-2 fw-bold text-white fs-14 h-40px px-3">
                                <i class="fa-solid fa-right-from-bracket"></i>
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                            class="border-white tolly-icon-hover rounded-pill d-center gap-2 fw-bold text-white fs-14 h-40px px-3">
                            <i class="fa-regular fa-user"></i>
                            Login
                        </a>
                        <a href="{{ route('register') }}"
                            class="border-white tolly-icon-hover rounded-pill d-center gap-2 fw-bold text-white fs-14 h-40px px-3">
                            <i class="fa-solid fa-user-plus"></i>
                            Register
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</header>
