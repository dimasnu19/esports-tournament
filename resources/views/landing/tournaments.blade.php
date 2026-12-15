@extends('landing.layouts.app')

@section('title', 'Daftar Event Mobile Legends | Arena E-Sports')

@section('content')
    <!-- Hero / Breadcrumb Section Start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('assets/landing/img/hero/breadcrumb-banner.jpg') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Daftar Event Mobile Legends: Bang Bang
                </h2>
                <ul class="breadcrumb align-items-center justify-content-center flex-wrap gap-3">
                    <li>
                        <a href="{{ route('home') }}">
                            Home
                        </a>
                    </li>
                    <li>
                        <i class="fa-solid fa-angle-right"></i>
                    </li>
                    <li>
                        Event Turnamen MLBB
                    </li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('assets/landing/img/home-1/home-shape-start.png') }}" alt="shape"
            class="bread-shape-start position-absolute">
        <img src="{{ asset('assets/landing/img/home-1/home-shape-end.png') }}" alt="shape"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- Tournaments Section Start -->
    <section class="restaurant-section position-relative section-padding fix">
        <div class="container">
            <!-- Ringkasan Standar Format Kompetisi MLBB -->
            <div class="details-common-box white-bg rounded-4 mb-4 wow fadeInUp" data-wow-delay=".15s">
                <div class="row g-3 align-items-center">
                    <div class="col-lg-3 col-sm-6">
                        <div class="bg-gray-10 rounded-3 p-3 h-100">
                            <span class="fs-12 text-clr d-block">Game Eksklusif</span>
                            <span class="fs-15 fw-bold text-black">Mobile Legends: Bang Bang</span>
                            <span class="fs-12 theme-clr d-block">5v5 &bull; Wajib 5 Pemain/Tim</span>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="bg-gray-10 rounded-3 p-3 h-100">
                            <span class="fs-12 text-clr d-block">Babak Kualifikasi Wave</span>
                            <span class="fs-15 fw-bold text-black">10 Wave (10 Tim / Wave)</span>
                            <span class="fs-12 theme-clr d-block">Skema BO1 &bull; 1 Tiket Playoff/Wave</span>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="bg-gray-10 rounded-3 p-3 h-100">
                            <span class="fs-12 text-clr d-block">Masa Transisi &amp; Playoff</span>
                            <span class="fs-15 fw-bold text-black">Jeda 1 Hari &rarr; 10 Juara Wave</span>
                            <span class="fs-12 theme-clr d-block">Playoff BO3 &bull; Semifinal BO5</span>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <div class="bg-gray-10 rounded-3 p-3 h-100">
                            <span class="fs-12 text-clr d-block">Partai Puncak</span>
                            <span class="fs-15 fw-bold text-black">Grand Final Best of 7 (BO7)</span>
                            <span class="fs-12 theme-clr d-block">Perebutan Juara 1 &amp; Title Event</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Pencarian, Status & Urutan Event -->
            <div class="details-common-box white-bg rounded-4 mb-5 wow fadeInUp" data-wow-delay=".2s">
                <form action="{{ route('tournaments') }}" method="GET" class="row g-3 align-items-center">
                    <div class="col-lg-5 col-md-6">
                        <div class="search-area bg-gray-10 rounded-pill d-flex align-items-center py-2 px-3">
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Cari nama event atau prize pool..." class="w-100 border-0 bg-transparent">
                            <button type="submit" class="border-0 bg-transparent">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <select name="status"
                            class="form-select bg-gray-10 rounded-pill py-2 px-4 border-0 fs-16 text-clr">
                            <option value="">Semua Status Event</option>
                            <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>Open Registration</option>
                            <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Pendaftaran Ditutup</option>
                            <option value="ongoing" {{ request('status') == 'ongoing' ? 'selected' : '' }}>Sedang Berlangsung</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <select name="sort"
                            class="form-select bg-gray-10 rounded-pill py-2 px-4 border-0 fs-16 text-clr">
                            <option value="">Jadwal Terdekat</option>
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Terbaru Dibuat</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <button type="submit"
                            class="theme-btn fw-normal text-capitalize rounded-pill fs-16 w-100 justify-content-center">
                            Filter
                        </button>
                    </div>
                </form>
            </div>

            <div class="row g-4">
                @if (isset($tournaments) && count($tournaments) > 0)
                    @foreach ($tournaments as $index => $tour)
                        @php
                            $statusLabels = [
                                'open' => 'Open Registration',
                                'closed' => 'Pendaftaran Ditutup',
                                'ongoing' => 'Sedang Berlangsung',
                                'completed' => 'Selesai',
                            ];
                            $statusLabel = $statusLabels[$tour->status] ?? ucfirst($tour->status);
                            $tourThumb = !empty($tour->game?->logo)
                                ? asset('storage/' . $tour->game->logo)
                                : asset('assets/landing/img/home-1/restaurant-thumb' . (($index % 4) + 1) . '.jpg');
                            $startDate = $tour->start_date
                                ? \Carbon\Carbon::parse($tour->start_date)->translatedFormat('d M Y')
                                : '-';
                            $playoffEstDate = $tour->start_date
                                ? \Carbon\Carbon::parse($tour->start_date)->addDays(2)->translatedFormat('d M Y')
                                : '-';
                            $deadline = $tour->registration_deadline
                                ? \Carbon\Carbon::parse($tour->registration_deadline)->translatedFormat('d M Y')
                                : '-';
                            $approvedCount = $tour->approved_teams_count ?? 0;
                            $maxTeams = $tour->max_teams ?: 100;
                            $registerUrl = auth()->check()
                                ? (Route::has('user.tournaments.index') ? route('user.tournaments.index') : route('dashboard'))
                                : route('login');
                        @endphp
                        <div class="col-sm-6 col-lg-4">
                            <div class="restaurant-card position-relative border card-scale h-100 rounded-12 wow fadeInUp"
                                data-wow-delay="0.{{ min($index + 2, 8) }}s">
                                <div class="thumb rounded-top-3 d-block position-relative">
                                    <img src="{{ $tourThumb }}" alt="{{ $tour->name }}" class="w-100">
                                    <div
                                        class="position-absolute start-0 bottom-0 mb-xxl-3 mb-2 ms-xxl-4 ms-xl-3 ms-2 top-badge bg6 fs-10 rounded-1 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1 z-1">
                                        <img src="{{ asset('assets/landing/img/icons/top-badge.svg') }}" alt="badge">
                                        {{ $statusLabel }}
                                    </div>
                                </div>
                                <div
                                    class="position-absolute z-1 top-0 mt-xxl-4 mt-3 badge-offer bg-gradient fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
                                    <img src="{{ asset('assets/landing/img/icons/badge-off.svg') }}" alt="prize">
                                    {{ \Illuminate\Support\Str::limit($tour->prize_info ?: 'Trophy & Hadiah Utama', 28) }}
                                </div>
                                <div class="cont py-3 px-xxl-4 px-3">
                                    <div class="d-flex gap-2 align-items-center mb-2">
                                        <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                            <div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
                                                <i class="fa-solid fa-users"></i>
                                            </div>
                                            <span>
                                                <span class="text-black fw-semibold">{{ $approvedCount }}</span>/{{ $maxTeams }} Tim
                                            </span>
                                        </div>
                                        <span
                                            style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
                                        <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                            <i class="fa-regular fa-calendar"></i> Wave: {{ $startDate }}
                                        </div>
                                    </div>
                                    <h5 class="mb-2">
                                        <a href="{{ route('tournaments.show', $tour->id) }}" class="text-black link-effect">
                                            {{ $tour->name }}
                                        </a>
                                    </h5>
                                    <p class="d-block text-clr fs-14 mb-2 lh-base">
                                        MLBB 5v5 &bull; 10 Wave (BO1) &rarr; Playoff {{ $playoffEstDate }} (BO3/BO5/BO7)
                                    </p>
                                    <div class="d-flex align-items-center gap-2 fs-14 text-clr mb-3">
                                        <i class="fa-regular fa-clock"></i> Batas Daftar: {{ $deadline }}
                                    </div>
                                    <div class="d-flex gap-2 pt-2 border-top">
                                        <a href="{{ route('tournaments.show', $tour->id) }}"
                                            class="theme-btn btn-outline-blak py-2 px-3 fs-14 rounded-pill flex-fill justify-content-center">
                                            Detail &amp; Wave
                                        </a>
                                        @if ($tour->status === 'open')
                                            <a href="{{ $registerUrl }}"
                                                class="theme-btn py-2 px-3 fs-14 rounded-pill flex-fill justify-content-center">
                                                Daftar Tim
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    @if (method_exists($tournaments, 'links'))
                        <div class="mt-4 d-flex justify-content-center">
                            {{ $tournaments->links() }}
                        </div>
                    @endif
                @elseif (request()->filled('search') || request()->filled('status'))
                    <div class="col-12">
                        <div class="details-common-box white-bg rounded-4 text-center py-5">
                            <h4 class="text-black fw-semibold mb-2">Event tidak ditemukan</h4>
                            <p class="text-clr fs-16 mb-4">Coba ubah kata kunci pencarian atau filter status event Mobile Legends.</p>
                            <a href="{{ route('tournaments') }}" class="theme-btn rounded-pill">
                                Reset Filter
                            </a>
                        </div>
                    </div>
                @else
                    <!-- Fallback Data Contoh Event Mobile Legends (Berbeda Nama, Prize Pool & Tanggal) -->
                    @php
                        $fallbackTours = [
                            [
                                'name' => 'Arena MLBB Championship S4',
                                'desc' => 'MLBB 5v5 • 10 Wave (10 Tim/Wave, BO1) → Jeda 1 Hari → Playoff BO3/BO5/BO7',
                                'status' => 'Open Registration',
                                'open' => true,
                                'prize' => 'Rp 15.000.000',
                                'slot' => '74/100 Tim',
                                'start' => '20 Mei 2026',
                                'deadline' => '18 Mei 2026',
                                'img' => 'assets/landing/img/home-1/restaurant-thumb1.jpg',
                            ],
                            [
                                'name' => 'MLBB Campus Masters 2026',
                                'desc' => 'MLBB 5v5 • Fase Playoff 10 Pemenang Wave (Playoff BO3, Semifinal BO5, Final BO7)',
                                'status' => 'Sedang Berlangsung',
                                'open' => false,
                                'prize' => 'Rp 10.000.000',
                                'slot' => '100/100 Tim',
                                'start' => '12 Mei 2026',
                                'deadline' => '10 Mei 2026',
                                'img' => 'assets/landing/img/home-1/restaurant-thumb2.jpg',
                            ],
                            [
                                'name' => 'Nusantara MLBB Open Cup',
                                'desc' => 'MLBB 5v5 • 10 Wave (10 Tim/Wave, BO1) → Jeda 1 Hari → Playoff BO3/BO5/BO7',
                                'status' => 'Open Registration',
                                'open' => true,
                                'prize' => 'Rp 20.000.000',
                                'slot' => '40/100 Tim',
                                'start' => '05 Jun 2026',
                                'deadline' => '02 Jun 2026',
                                'img' => 'assets/landing/img/home-1/restaurant-thumb3.jpg',
                            ],
                        ];
                    @endphp
                    @foreach ($fallbackTours as $ft)
                        <div class="col-sm-6 col-lg-4">
                            <div class="restaurant-card position-relative border card-scale h-100 rounded-12 wow fadeInUp"
                                data-wow-delay=".3s">
                                <div class="thumb rounded-top-3 d-block position-relative">
                                    <img src="{{ asset($ft['img']) }}" alt="{{ $ft['name'] }}" class="w-100">
                                    <div
                                        class="position-absolute start-0 bottom-0 mb-xxl-3 mb-2 ms-xxl-4 ms-xl-3 ms-2 top-badge bg6 fs-10 rounded-1 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1 z-1">
                                        <img src="{{ asset('assets/landing/img/icons/top-badge.svg') }}" alt="badge">
                                        {{ $ft['status'] }}
                                    </div>
                                </div>
                                <div
                                    class="position-absolute z-1 top-0 mt-xxl-4 mt-3 badge-offer bg-gradient fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
                                    <img src="{{ asset('assets/landing/img/icons/badge-off.svg') }}" alt="prize">
                                    Prize Pool {{ $ft['prize'] }}
                                </div>
                                <div class="cont py-3 px-xxl-4 px-3">
                                    <div class="d-flex gap-2 align-items-center mb-2">
                                        <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                            <div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
                                                <i class="fa-solid fa-users"></i>
                                            </div>
                                            <span><span class="text-black fw-semibold">{{ $ft['slot'] }}</span></span>
                                        </div>
                                        <span
                                            style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
                                        <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                            <i class="fa-regular fa-calendar"></i> Wave: {{ $ft['start'] }}
                                        </div>
                                    </div>
                                    <h5 class="mb-2 text-black">{{ $ft['name'] }}</h5>
                                    <p class="d-block text-clr fs-14 mb-2 lh-base">{{ $ft['desc'] }}</p>
                                    <div class="d-flex align-items-center gap-2 fs-14 text-clr mb-3">
                                        <i class="fa-regular fa-clock"></i> Batas Daftar: {{ $ft['deadline'] }}
                                    </div>
                                    @if ($ft['open'])
                                        <div class="pt-2 border-top">
                                            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}"
                                                class="theme-btn py-2 px-3 fs-14 rounded-pill w-100 justify-content-center">
                                                Daftar Event
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>
@endsection
