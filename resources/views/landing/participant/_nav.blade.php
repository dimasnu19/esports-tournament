@php
    $navUser = auth()->user();
    $navActiveTeam = \App\Models\Team::where('captain_id', $navUser->id)
        ->orWhereHas('acceptedMembers', fn ($q) => $q->where('user_id', $navUser->id))
        ->first();
    $navIsCaptain = $navActiveTeam && (int) $navActiveTeam->captain_id === (int) $navUser->id;
@endphp

<!-- Header Banner Ringkas Portal Profil -->
<section class="breadcrumb-section position-relative fix bg-cover"
    style="background-image: url({{ asset('assets/landing/img/hero/breadcrumb-banner.jpg') }});">
    <div class="container">
        <div class="breadcrumb-content">
            <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                {{ $pageHeading ?? 'Profil Pemain' }}
            </h2>
            <ul class="breadcrumb align-items-center justify-content-center flex-wrap gap-3">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><i class="fa-solid fa-angle-right"></i></li>
                <li><a href="{{ route('user.dashboard') }}">Profil</a></li>
                @if (!empty($breadcrumbLabel) && $breadcrumbLabel !== 'Dashboard')
                    <li><i class="fa-solid fa-angle-right"></i></li>
                    <li>{{ $breadcrumbLabel }}</li>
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
</div>
