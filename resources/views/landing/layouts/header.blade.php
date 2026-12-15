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
                </nav>

                <!-- Logo Mobile -->
                <div class="header-left d-xl-none">
                    <div class="logo">
                        <a href="{{ route('home') }}" class="header-logo">
                            <img src="{{ asset('assets/landing/img/logo/logo-white.png') }}"
                                alt="Logo Turnamen E-Sports">
                        </a>
                    </div>
                </div>

                <!-- Akses Cepat Desktop & Autentikasi -->
                <div class="d-lg-flex d-none align-items-center gap-2">
                    @auth
                        <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}"
                            class="border-white tolly-icon-hover rounded-pill d-center gap-2 fw-bold text-white fs-14 h-40px px-3">
                            <i class="fa-solid {{ auth()->user()->role === 'admin' ? 'fa-gauge-high' : 'fa-user' }}"></i>
                            {{ auth()->user()->role === 'admin' ? 'Dashboard Admin' : 'Profil' }}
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

@if (auth()->check() && request()->routeIs('user.*'))
    @php
        $navUser = auth()->user();
        $navActiveTeam = \App\Models\Team::where('captain_id', $navUser->id)
            ->orWhereHas('acceptedMembers', fn ($q) => $q->where('user_id', $navUser->id))
            ->first();
        $navIsCaptain = $navActiveTeam && (int) $navActiveTeam->captain_id === (int) $navUser->id;
        $navPageHeading = trim((string) View::yieldContent('page_heading', 'Profil Pemain'));
        $navBreadcrumbLabel = trim((string) View::yieldContent('breadcrumb_label'));
    @endphp

    <!-- Header Banner Ringkas Portal Profil -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('assets/landing/img/hero/breadcrumb-banner.jpg') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    {{ $navPageHeading !== '' ? $navPageHeading : 'Profil Pemain' }}
                </h2>
                <ul class="breadcrumb align-items-center justify-content-center flex-wrap gap-3">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><i class="fa-solid fa-angle-right"></i></li>
                    <li><a href="{{ route('user.dashboard') }}">Profil</a></li>
                    @if ($navBreadcrumbLabel !== '' && $navBreadcrumbLabel !== 'Dashboard')
                        <li><i class="fa-solid fa-angle-right"></i></li>
                        <li>{{ $navBreadcrumbLabel }}</li>
                    @endif
                </ul>
            </div>
        </div>
        <img src="{{ asset('assets/landing/img/home-1/home-shape-start.png') }}" alt="shape"
            class="bread-shape-start position-absolute">
        <img src="{{ asset('assets/landing/img/home-1/home-shape-end.png') }}" alt="shape"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- Bar Navigasi 4 Menu Portal Profil -->
    <div class="container pt-5">
        <div class="bg-white border rounded-4 p-3 p-md-4 mb-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    @if ($navUser->avatarUrl())
                        <img src="{{ $navUser->avatarUrl() }}" alt="{{ $navUser->name }}"
                             class="rounded-circle border" style="width: 44px; height: 44px; object-fit: cover; flex-shrink: 0;">
                    @else
                        <div class="rounded-circle theme-bg text-white d-flex align-items-center justify-content-center fw-bold fs-16"
                            style="width: 44px; height: 44px; flex-shrink: 0;">
                            {{ strtoupper(substr($navUser->nickname ?: $navUser->name, 0, 2)) }}
                        </div>
                    @endif
                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="fw-bold text-black fs-16">{{ $navUser->name }}</span>
                            @if ($navUser->nickname)
                                <span class="text-clr fs-13">{{ '@' . $navUser->nickname }}</span>
                            @endif
                            @if ($navIsCaptain)
                                <span class="badge bg-dark text-white rounded-pill fs-11">Kapten Tim</span>
                            @elseif ($navActiveTeam)
                                <span class="badge bg-light text-dark border rounded-pill fs-11">Anggota Tim</span>
                            @endif
                        </div>
                        <span class="fs-13 text-clr">{{ $navActiveTeam ? $navActiveTeam->name : 'Belum tergabung dalam tim' }}</span>
                    </div>
                </div>

                <ul class="nav nav-pills gap-2 flex-wrap mb-0">
                    <li class="nav-item">
                        <a href="{{ route('user.dashboard') }}"
                            class="nav-link rounded-pill px-3 py-2 fs-14 fw-semibold {{ request()->routeIs('user.dashboard') ? 'theme-bg text-white' : 'bg-gray-10 text-black' }}">
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('user.profile.edit') }}"
                            class="nav-link rounded-pill px-3 py-2 fs-14 fw-semibold {{ request()->routeIs('user.profile.*') ? 'theme-bg text-white' : 'bg-gray-10 text-black' }}">
                            Profil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('user.teams.index') }}"
                            class="nav-link rounded-pill px-3 py-2 fs-14 fw-semibold {{ request()->routeIs('user.teams.*') ? 'theme-bg text-white' : 'bg-gray-10 text-black' }}">
                            Kelola Tim
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('user.tournaments.index') }}"
                            class="nav-link rounded-pill px-3 py-2 fs-14 fw-semibold {{ request()->routeIs('user.tournaments.*', 'user.registrations.*', 'user.payments.*') ? 'theme-bg text-white' : 'bg-gray-10 text-black' }}">
                            Turnamen
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @php
            $navEventWarnings = \Illuminate\Support\Facades\Schema::hasTable('event_blacklists')
                ? \App\Models\EventBlacklist::with('tournament')
                    ->where('user_id', $navUser->id)
                    ->where('is_active', true)
                    ->latest()
                    ->get()
                    ->unique('tournament_id')
                : collect();
        @endphp
        @foreach ($navEventWarnings as $evWarn)
            @php
                $evWarnMeta = $evWarn->severityMeta();
            @endphp
            <div class="alert {{ $evWarnMeta['landing_class'] ?? 'alert-warning' }} border rounded-4 mb-4" role="alert">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                    <strong class="text-black">
                        <i class="fa-solid fa-triangle-exclamation me-1"></i>
                        Peringatan Event: {{ $evWarn->tournament->name ?? 'Turnamen MLBB' }}
                    </strong>
                    <span class="badge bg-{{ $evWarnMeta['badge'] === 'warning' ? 'warning text-dark' : ($evWarnMeta['badge'] === 'info' ? 'dark text-white' : 'danger text-white') }} rounded-pill px-3 py-1 fs-11">
                        {{ $evWarnMeta['short'] ?? strtoupper($evWarn->severity_level) }}
                    </span>
                </div>
                <p class="mb-1 fs-13 text-black">{{ $evWarn->warning_message }}</p>
                <small class="text-clr d-block">Laporan Aduan: {{ $evWarn->complaint_report }}</small>
            </div>
        @endforeach
    </div>
@endif
