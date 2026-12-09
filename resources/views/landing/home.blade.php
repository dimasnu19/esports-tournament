@extends('landing.layouts.app')

@section('title', 'Beranda | Arena E-Sports')

@section('content')
    <!-- Hero Section Start -->
    <section class="hero-section fix hero-style1 bg-cover"
        style="background-image: url({{ asset('assets/landing/img/home-1/element/hero-bg1.jpg') }});">
        <div class="container">
            <div class="hero-content1 z-1 pt-100 text-center">
                <p class="fs-20 mb-lg-3 mb-2 text-white heading-font-bhalo wow fadeInUp" data-wow-delay="0.5s">
                    Platform Resmi Kompetisi, Jadwal, Bracket & Podium Turnamen E-Sports
                </p>
                <h2 class="mb-sm-4 mb-3 text-white heading-font-bhalo wow fadeInUp" data-wow-delay="0.7s">
                    Bangun Timmu. Rebut Juara.
                </h2>

                <!-- Form Pencarian Turnamen -->
                <div class="search-adjust1 bg-white rounded-pill d-flex align-items-center justify-content-between gap-2 max-w-750 mx-auto p-2 mb-md-5 mb-4 wow fadeInUp"
                    data-wow-delay="0.8s">
                    <form action="{{ route('tournaments') }}" method="GET"
                        class="gap-2 d-flex align-items-center bg-white rounded-pill ps-4 w-100">
                        <i class="fa-solid fa-trophy"></i>
                        <input class="fs-14 w-100 py-2 px-2 border-0" type="text" name="search"
                            value="{{ request('search') }}" placeholder="Cari nama turnamen atau divisi game...">
                        <div class="d-flex align-items-center gap-xl-4 gap-3 ms-auto">
                            <a href="{{ route('leaderboard') }}"
                                class="d-flex align-items-center gap-2 text-title fw-medium cursor-pointer text-nowrap">
                                <i class="fa-solid fa-ranking-star"></i>
                                <span class="d-sm-block fs-16 d-none fw-medium text-title">Leaderboard</span>
                            </a>
                            <button type="submit"
                                class="theme-btn py-2 px-3 fw-500 text-capitalize d-center gap-2 rounded-pill">
                                <i class="fa-solid fa-magnifying-glass fs-14"></i>
                                <span class="d-sm-block text-capitalize d-none fs-16 fw-semibold text-white">Cari</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Kategori Divisi Game -->
                <div
                    class="hero-menu-wrap flex-wrap max-w-750 mx-auto d-flex justify-content-md-between justify-content-center gap-3 pt-3">
                    @if (isset($games) && count($games) > 0)
                        @foreach ($games as $index => $game)
                            @php
                                $gameThumb = !empty($game->logo)
                                    ? asset('storage/' . $game->logo)
                                    : asset('assets/landing/img/home-1/menu-l' . (($index % 6) + 1) . '.png');
                            @endphp
                            <div class="menu-component icon-effect d-flex flex-column gap-2 wow fadeInDown"
                                data-wow-delay="0.{{ min($index + 5, 9) }}s">
                                <a href="{{ route('tournaments', ['game' => $game->id]) }}"
                                    class="card-split w-90px h-90px mx-auto rounded-circle d-center bg-white">
                                    <img width="60" height="60" src="{{ $gameThumb }}" alt="{{ $game->name }}"
                                        class="rounded-3 icon object-fit-cover">
                                </a>
                                <h6 class="text-white pt-1">
                                    <a href="{{ route('tournaments', ['game' => $game->id]) }}" class="text-white">
                                        {{ $game->name }}
                                    </a>
                                </h6>
                            </div>
                        @endforeach
                    @else
                        @php
                            $fallbackGames = [
                                ['name' => 'Mobile Legends', 'img' => 'assets/landing/img/home-1/menu-l1.png', 'delay' => '0.5s'],
                                ['name' => 'Valorant', 'img' => 'assets/landing/img/home-1/menu-l2.png', 'delay' => '0.6s'],
                                ['name' => 'PUBG Mobile', 'img' => 'assets/landing/img/home-1/menu-l3.png', 'delay' => '0.7s'],
                                ['name' => 'Free Fire', 'img' => 'assets/landing/img/home-1/menu-l4.png', 'delay' => '0.8s'],
                                ['name' => 'Dota 2', 'img' => 'assets/landing/img/home-1/menu-l5.png', 'delay' => '0.9s'],
                                ['name' => 'eFootball', 'img' => 'assets/landing/img/home-1/menu-l6.png', 'delay' => '1s'],
                            ];
                        @endphp
                        @foreach ($fallbackGames as $g)
                            <div class="menu-component icon-effect d-flex flex-column gap-2 wow fadeInDown"
                                data-wow-delay="{{ $g['delay'] }}">
                                <a href="{{ route('tournaments', ['search' => $g['name']]) }}"
                                    class="card-split w-90px h-90px mx-auto rounded-circle d-center bg-white">
                                    <img width="60" height="60" src="{{ asset($g['img']) }}" alt="{{ $g['name'] }}"
                                        class="rounded-3 icon">
                                </a>
                                <h6 class="text-white pt-1">
                                    <a href="{{ route('tournaments', ['search' => $g['name']]) }}" class="text-white">
                                        {{ $g['name'] }}
                                    </a>
                                </h6>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
        <img src="{{ asset('assets/landing/img/home-1/home-shape-start.png') }}" alt="shape"
            class="hero1-shape-start position-absolute">
        <img src="{{ asset('assets/landing/img/home-1/home-shape-end.png') }}" alt="shape"
            class="hero1-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- Highlight / Ringkasan Sistem Section Start -->
    <section class="offer-section position-relative pt-80 pb-80 fix">
        <div class="container">
            <div class="row g-4">
                <a href="{{ route('tournaments', ['status' => 'open']) }}" class="col-sm-6 col-lg-4">
                    <div class="offer-card fix h-100 rounded-20 p-4 bg-cover wow fadeInUp"
                        style="background-image: url({{ asset('assets/landing/img/home-1/offer-bg1.jpg') }});"
                        data-wow-delay="0.5s">
                        <div class="cont p-2">
                            <p
                                class="theme2-bg fs-15 d-inline-block text-center rounded-pill py-1 px-3 text-black fw-semibold mb-3">
                                Registrasi Gratis (Rp0)
                            </p>
                            <h3 class="text-uppercase lh-1 fs-30 heading-font-bhalo fw-bold mb-2">
                                Open <br>
                                Registration
                            </h3>
                            <span class="fs-15 fw-semibold text-black d-block">Daftarkan Tim Sesuai Team Size</span>
                        </div>
                    </div>
                </a>
                <a href="{{ route('schedule') }}" class="col-sm-6 col-lg-4">
                    <div class="offer-card fix text-center h-100 rounded-20 p-4 bg-cover wow fadeInUp"
                        style="background-image: url({{ asset('assets/landing/img/home-1/offer-bg2.jpg') }});"
                        data-wow-delay="0.7s">
                        <div class="cont p-2">
                            <p
                                class="theme2-bg fs-15 d-inline-block text-center rounded-pill py-1 px-3 text-black fw-semibold mb-3">
                                Single Elimination
                            </p>
                            <h3 class="text-uppercase lh-1 fs-30 heading-font-bhalo fw-bold mb-2">
                                Bracket & Jadwal
                            </h3>
                            <span class="fs-15 fw-semibold text-black d-block">Otomatisasi Bagan & Perebutan Juara 3</span>
                        </div>
                    </div>
                </a>
                <a href="{{ route('leaderboard') }}" class="col-sm-12 col-md-6 col-lg-4">
                    <div class="offer-card z-1 fix h-100 position-relative rounded-20 p-4 bg-cover wow fadeInUp"
                        style="background-image: url({{ asset('assets/landing/img/home-1/offer-bg3.png') }});"
                        data-wow-delay="0.9s">
                        <div class="cont p-2">
                            <p
                                class="theme2-bg fs-15 d-inline-block text-center rounded-pill py-1 px-3 text-black fw-semibold mb-3">
                                Hall of Fame
                            </p>
                            <h3 class="text-uppercase lh-1 fs-30 heading-font-bhalo fw-bold mb-2">
                                Podium <br>
                                Juara 1, 2 & 3
                            </h3>
                            <span class="fs-15 fw-semibold text-black d-block">Rekap Hasil & Podium Turnamen Resmi</span>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Turnamen Unggulan Section Start -->
    <section class="restaurant-section position-relative pb-80 fix">
        <div class="container">
            <div class="d-flex align-items-end justify-content-between gap-3 flex-wrap mb-30 pb-xl-0 pb-2">
                <div class="section-title-style1 wow fadeInRight" data-wow-delay="0.5s">
                    <div class="d-flex flex-column gap-2">
                        <h3 class="white-clr text-black fs-30 lh-1 fw-semibold">
                            Turnamen Unggulan & Akan Datang
                        </h3>
                        <span class="w-32px section-badge1"></span>
                    </div>
                </div>
                <a href="{{ route('tournaments') }}" class="theme-btn btn-outline-blak heading-font">
                    Lihat Semua Turnamen <i class="fa-solid fa-arrow-right"></i>
                </a>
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
                            $deadline = $tour->registration_deadline
                                ? \Carbon\Carbon::parse($tour->registration_deadline)->translatedFormat('d M Y')
                                : '-';
                            $approvedCount = $tour->approved_teams_count ?? 0;
                        @endphp
                        <div class="col-sm-6 col-lg-4 col-xl-3">
                            <div class="restaurant-card position-relative border card-scale h-100 rounded-12 wow fadeInUp"
                                data-wow-delay="0.{{ min($index + 3, 9) }}s">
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
                                    {{ \Illuminate\Support\Str::limit($tour->prize_info ?: 'Trophy & Sertifikat', 26) }}
                                </div>
                                <div class="cont py-3 px-xxl-4 px-3">
                                    <div class="d-flex gap-2 align-items-center mb-1">
                                        <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                            <div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
                                                <i class="fa-solid fa-users"></i>
                                            </div>
                                            <span>
                                                <span class="text-black">{{ $approvedCount }}</span>/{{ $tour->max_teams }} Tim
                                            </span>
                                        </div>
                                        <span
                                            style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
                                        <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                            <i class="fa-regular fa-calendar"></i> {{ $startDate }}
                                        </div>
                                    </div>
                                    <h6 class="mb-2">
                                        <a href="{{ route('tournaments.show', $tour->id) }}" class="text-black link-effect">
                                            {{ $tour->name }}
                                        </a>
                                    </h6>
                                    <p class="d-block text-clr fs-15 mb-2 lh-1">
                                        {{ $tour->game->name ?? 'E-Sports' }} &bull; {{ $tour->game->team_size ?? 5 }}v{{ $tour->game->team_size ?? 5 }}
                                    </p>
                                    <div class="d-flex align-items-center gap-2 fs-14 text-clr">
                                        <i class="fa-regular fa-clock"></i> Batas Daftar: {{ $deadline }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <!-- Data Fallback jika tabel tournaments belum terisi -->
                    @php
                        $fallbackTournaments = [
                            [
                                'name' => 'Arena MLBB Championship S4',
                                'game' => 'Mobile Legends • 5v5',
                                'status' => 'Open Registration',
                                'prize' => 'Rp 15.000.000',
                                'slot' => '12/16 Tim',
                                'date' => '20 Mei 2026',
                                'deadline' => '18 Mei 2026',
                                'img' => 'assets/landing/img/home-1/restaurant-thumb1.jpg',
                                'delay' => '0.3s',
                            ],
                            [
                                'name' => 'Valorant Campus Showdown',
                                'game' => 'Valorant • 5v5',
                                'status' => 'Sedang Berlangsung',
                                'prize' => 'Rp 10.000.000',
                                'slot' => '16/16 Tim',
                                'date' => '18 Mei 2026',
                                'deadline' => '15 Mei 2026',
                                'img' => 'assets/landing/img/home-1/restaurant-thumb2.jpg',
                                'delay' => '0.5s',
                            ],
                            [
                                'name' => 'PUBGM Squad Battle',
                                'game' => 'PUBG Mobile • 4v4',
                                'status' => 'Open Registration',
                                'prize' => 'Rp 12.500.000',
                                'slot' => '8/16 Tim',
                                'date' => '25 Mei 2026',
                                'deadline' => '22 Mei 2026',
                                'img' => 'assets/landing/img/home-1/restaurant-thumb3.jpg',
                                'delay' => '0.6s',
                            ],
                            [
                                'name' => 'eFootball Solo Cup',
                                'game' => 'eFootball • 1v1',
                                'status' => 'Open Registration',
                                'prize' => 'Rp 5.000.000',
                                'slot' => '10/32 Tim',
                                'date' => '01 Jun 2026',
                                'deadline' => '29 Mei 2026',
                                'img' => 'assets/landing/img/home-1/restaurant-thumb4.jpg',
                                'delay' => '0.7s',
                            ],
                        ];
                    @endphp

                    @foreach ($fallbackTournaments as $item)
                        <div class="col-sm-6 col-lg-4 col-xl-3">
                            <div class="restaurant-card position-relative border card-scale h-100 rounded-12 wow fadeInUp"
                                data-wow-delay="{{ $item['delay'] }}">
                                <div class="thumb rounded-top-3 d-block position-relative">
                                    <img src="{{ asset($item['img']) }}" alt="{{ $item['name'] }}" class="w-100">
                                    <div
                                        class="position-absolute start-0 bottom-0 mb-xxl-3 mb-2 ms-xxl-4 ms-xl-3 ms-2 top-badge bg6 fs-10 rounded-1 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1 z-1">
                                        <img src="{{ asset('assets/landing/img/icons/top-badge.svg') }}" alt="badge">
                                        {{ $item['status'] }}
                                    </div>
                                </div>
                                <div
                                    class="position-absolute z-1 top-0 mt-xxl-4 mt-3 badge-offer bg-gradient fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
                                    <img src="{{ asset('assets/landing/img/icons/badge-off.svg') }}" alt="prize">
                                    {{ $item['prize'] }}
                                </div>
                                <div class="cont py-3 px-xxl-4 px-3">
                                    <div class="d-flex gap-2 align-items-center mb-1">
                                        <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                            <div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
                                                <i class="fa-solid fa-users"></i>
                                            </div>
                                            <span><span class="text-black">{{ $item['slot'] }}</span></span>
                                        </div>
                                        <span
                                            style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
                                        <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                            <i class="fa-regular fa-calendar"></i> {{ $item['date'] }}
                                        </div>
                                    </div>
                                    <h6 class="mb-2">
                                        <a href="{{ route('tournaments') }}" class="text-black link-effect">
                                            {{ $item['name'] }}
                                        </a>
                                    </h6>
                                    <p class="d-block text-clr fs-15 mb-2 lh-1">{{ $item['game'] }}</p>
                                    <div class="d-flex align-items-center gap-2 fs-14 text-clr">
                                        <i class="fa-regular fa-clock"></i> Batas Daftar: {{ $item['deadline'] }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    <!-- Jadwal Pertandingan Terdekat Slider Section Start -->
    <section class="restaurant-section position-relative pb-80 fix">
        <div class="container">
            <div class="d-flex align-items-end justify-content-between gap-3 flex-wrap mb-30 pb-xl-0 pb-2">
                <div class="section-title-style1">
                    <div class="d-flex flex-column gap-2">
                        <h3 class="wow fadeInRight white-clr text-black fs-30 lh-1 fw-semibold" data-wow-delay=".3s">
                            Jadwal Pertandingan Terdekat
                        </h3>
                        <span class="w-32px section-badge1"></span>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('schedule') }}" class="theme-btn btn-outline-blak heading-font me-2">
                        Semua Jadwal
                    </a>
                    <button type="button" class="theme-btn p-0 w-40px h-40px d-center btn-outline-blak array-prev">
                        <i class="fa-solid fa-arrow-left"></i>
                    </button>
                    <button type="button" class="theme-btn p-0 w-40px h-40px d-center btn-outline-blak array-next">
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            <div class="swiper superDeals-slider">
                <div class="swiper-wrapper">
                    @if (isset($upcomingMatches) && count($upcomingMatches) > 0)
                        @foreach ($upcomingMatches as $index => $match)
                            @php
                                $team1Name = $match->team1->name ?? 'TBD';
                                $team2Name = $match->team2->name ?? 'TBD';
                                $matchTime = $match->scheduled_at
                                    ? \Carbon\Carbon::parse($match->scheduled_at)->translatedFormat('d M Y • H:i')
                                    : 'Menunggu Jadwal';
                                $matchThumb = asset(
                                    'assets/landing/img/home-1/super-deals' . (($index % 3) + 1) . '.jpg',
                                );
                                $typeLabels = [
                                    'regular' => 'Ronde ' . $match->round,
                                    'third_place' => 'Perebutan Juara 3',
                                    'final' => 'Grand Final',
                                ];
                                $stageLabel = $typeLabels[$match->match_type] ?? ('Ronde ' . $match->round);
                            @endphp
                            <div class="swiper-slide">
                                <div class="restaurant-card position-relative border card-scale h-100 rounded-12 wow fadeInUp"
                                    data-wow-delay="0.3s">
                                    <div class="thumb rounded-top-3 d-block position-relative">
                                        <img src="{{ $matchThumb }}" alt="{{ $team1Name }} vs {{ $team2Name }}"
                                            class="w-100">
                                        <div
                                            class="position-absolute start-0 bottom-0 mb-xxl-3 mb-2 ms-xxl-4 ms-xl-3 ms-2 top-badge bg6 fs-10 rounded-1 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1 z-1">
                                            <img src="{{ asset('assets/landing/img/icons/top-badge.svg') }}" alt="badge">
                                            Single Elimination
                                        </div>
                                    </div>
                                    <div
                                        class="position-absolute z-1 top-0 mt-xxl-4 mt-3 badge-offer bg-gradient fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
                                        <img src="{{ asset('assets/landing/img/icons/badge-off.svg') }}" alt="stage">
                                        {{ $stageLabel }}
                                    </div>
                                    <div class="cont py-3 px-xxl-4 px-3">
                                        <div class="d-flex gap-2 align-items-center mb-1">
                                            <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                                <div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
                                                    <i class="fa-solid fa-bolt"></i>
                                                </div>
                                                <span><span class="text-black">Match #{{ $match->match_number }}</span></span>
                                            </div>
                                            <span
                                                style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
                                            <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                                <i class="fa-regular fa-clock"></i> {{ $matchTime }}
                                            </div>
                                        </div>
                                        <h6 class="mb-2">
                                            <a href="{{ route('schedule') }}" class="text-black link-effect">
                                                {{ $team1Name }} vs {{ $team2Name }}
                                            </a>
                                        </h6>
                                        <p class="d-block text-clr fs-15 mb-2 lh-1">
                                            {{ $match->tournament->name ?? 'Turnamen E-Sports' }}
                                        </p>
                                        <div class="d-flex align-items-center gap-2 fs-14 text-clr">
                                            <i class="fa-solid fa-gamepad"></i>
                                            {{ $match->tournament->game->name ?? 'E-Sports Division' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        @php
                            $fallbackMatches = [
                                [
                                    'teams' => 'EVOS Glory vs RRQ Hoshi',
                                    'stage' => 'Ronde 2',
                                    'time' => '22 Mei 2026 • 19:00 WIB',
                                    'tour' => 'Arena MLBB Championship S4',
                                    'game' => 'Mobile Legends',
                                    'img' => 'assets/landing/img/home-1/super-deals1.jpg',
                                    'delay' => '0.3s',
                                ],
                                [
                                    'teams' => 'BOOM Esports vs Alter Ego',
                                    'stage' => 'Perebutan Juara 3',
                                    'time' => '23 Mei 2026 • 17:00 WIB',
                                    'tour' => 'Valorant Campus Showdown',
                                    'game' => 'Valorant',
                                    'img' => 'assets/landing/img/home-1/super-deals2.jpg',
                                    'delay' => '0.4s',
                                ],
                                [
                                    'teams' => 'ONIC Esports vs Bigetron Alpha',
                                    'stage' => 'Grand Final',
                                    'time' => '24 Mei 2026 • 20:00 WIB',
                                    'tour' => 'Arena MLBB Championship S4',
                                    'game' => 'Mobile Legends',
                                    'img' => 'assets/landing/img/home-1/super-deals3.jpg',
                                    'delay' => '0.5s',
                                ],
                            ];
                        @endphp
                        @foreach ($fallbackMatches as $idx => $fm)
                            <div class="swiper-slide">
                                <div class="restaurant-card position-relative border card-scale h-100 rounded-12 wow fadeInUp"
                                    data-wow-delay="{{ $fm['delay'] }}">
                                    <div class="thumb rounded-top-3 d-block position-relative">
                                        <img src="{{ asset($fm['img']) }}" alt="{{ $fm['teams'] }}" class="w-100">
                                        <div
                                            class="position-absolute start-0 bottom-0 mb-xxl-3 mb-2 ms-xxl-4 ms-xl-3 ms-2 top-badge bg6 fs-10 rounded-1 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1 z-1">
                                            <img src="{{ asset('assets/landing/img/icons/top-badge.svg') }}" alt="badge">
                                            Single Elimination
                                        </div>
                                    </div>
                                    <div
                                        class="position-absolute z-1 top-0 mt-xxl-4 mt-3 badge-offer bg-gradient fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
                                        <img src="{{ asset('assets/landing/img/icons/badge-off.svg') }}" alt="stage">
                                        {{ $fm['stage'] }}
                                    </div>
                                    <div class="cont py-3 px-xxl-4 px-3">
                                        <div class="d-flex gap-2 align-items-center mb-1">
                                            <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                                <div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
                                                    <i class="fa-solid fa-bolt"></i>
                                                </div>
                                                <span><span class="text-black">Match #{{ $idx + 1 }}</span></span>
                                            </div>
                                            <span
                                                style="width: 5px; height: 5px; border-radius: 50%; display: block; background-color: #B7B7B7;"></span>
                                            <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                                <i class="fa-regular fa-clock"></i> {{ $fm['time'] }}
                                            </div>
                                        </div>
                                        <h6 class="mb-2">
                                            <a href="{{ route('schedule') }}" class="text-black link-effect">
                                                {{ $fm['teams'] }}
                                            </a>
                                        </h6>
                                        <p class="d-block text-clr fs-15 mb-2 lh-1">{{ $fm['tour'] }}</p>
                                        <div class="d-flex align-items-center gap-2 fs-14 text-clr">
                                            <i class="fa-solid fa-gamepad"></i> {{ $fm['game'] }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Artikel Terbaru Section Start (PRD FR-06) -->
    <section class="blog-section section-bg2 pt-80 pb-80">
        <div class="container">
            <div class="d-flex align-items-end justify-content-between gap-3 flex-wrap mb-40">
                <div class="section-title-style1">
                    <div class="d-flex flex-column gap-2">
                        <h3 class="wow fadeInUp white-clr text-black fs-30 lh-1 fw-semibold" data-wow-delay=".3s">
                            Artikel & Pengumuman Terbaru
                        </h3>
                        <span class="w-32px section-badge1"></span>
                    </div>
                </div>
                <a href="{{ route('articles') }}" class="theme-btn btn-outline-blak heading-font">
                    Semua Artikel <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <div class="row g-md-4 g-4">
                @if (isset($latestArticles) && count($latestArticles) > 0)
                    @foreach ($latestArticles as $index => $article)
                        @php
                            $articleThumb = !empty($article->thumbnail)
                                ? asset('storage/' . $article->thumbnail)
                                : asset('assets/landing/img/home-1/blog' . (($index % 3) + 1) . ($index % 3 === 0 ? '.png' : '.jpg'));
                            $pubDate = $article->published_at ?? $article->created_at;
                            $formattedDate = $pubDate
                                ? \Carbon\Carbon::parse($pubDate)->translatedFormat('d M Y')
                                : 'Terbaru';
                        @endphp
                        <div class="col-sm-6 col-lg-4">
                            <div class="blog-single-item card-effect position-relative rounded-16 overflow-hidden wow fadeInUp"
                                data-wow-delay=".{{ ($index + 2) * 2 }}s">
                                <div class="thumb d-block w-100 overflow-hidden">
                                    <img src="{{ $articleThumb }}" alt="{{ $article->title }}"
                                        class="w-100 overflow-hidden">
                                </div>
                                <div class="content position-absolute bottom-0 z-1 bg-white rounded-12 p-lg-4 p-3 mb-3"
                                    style="width: 90%; left: 50%; transform: translateX(-50%);">
                                    <div class="p-xxl-2">
                                        <ul class="blog-admin mb-1 d-flex align-items-center gap-2">
                                            <li class="d-flex align-items-center gap-2 text-clr fs-14">
                                                <i class="fa-regular fa-calendar text-clr"></i>
                                                {{ $formattedDate }} / {{ $article->author->name ?? 'Panitia' }}
                                            </li>
                                        </ul>
                                        <h5>
                                            <a href="{{ route('articles.show', $article->slug) }}"
                                                class="fw-semibold lh-base text-black link-effect">
                                                {{ \Illuminate\Support\Str::limit($article->title, 58) }}
                                            </a>
                                        </h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    @php
                        $fallbackArticles = [
                            [
                                'title' => 'Jadwal Resmi & Format Single Elimination Arena Cup 2026',
                                'date' => '12 Apr 2026 / Panitia Arena',
                                'img' => 'assets/landing/img/home-1/blog1.png',
                                'delay' => '.4s',
                            ],
                            [
                                'title' => 'Panduan Pembentukan Tim & Verifikasi Roster Kapten',
                                'date' => '08 Apr 2026 / Admin',
                                'img' => 'assets/landing/img/home-1/blog2.jpg',
                                'delay' => '.6s',
                            ],
                            [
                                'title' => 'Aturan Walkover (WO), Diskualifikasi & Perebutan Juara 3',
                                'date' => '02 Apr 2026 / Panitia Arena',
                                'img' => 'assets/landing/img/home-1/blog3.jpg',
                                'delay' => '.8s',
                            ],
                        ];
                    @endphp
                    @foreach ($fallbackArticles as $fa)
                        <div class="col-sm-6 col-lg-4">
                            <div class="blog-single-item card-effect position-relative rounded-16 overflow-hidden wow fadeInUp"
                                data-wow-delay="{{ $fa['delay'] }}">
                                <div class="thumb d-block w-100 overflow-hidden">
                                    <img src="{{ asset($fa['img']) }}" alt="{{ $fa['title'] }}"
                                        class="w-100 overflow-hidden">
                                </div>
                                <div class="content position-absolute bottom-0 z-1 bg-white rounded-12 p-lg-4 p-3 mb-3"
                                    style="width: 90%; left: 50%; transform: translateX(-50%);">
                                    <div class="p-xxl-2">
                                        <ul class="blog-admin mb-1 d-flex align-items-center gap-2">
                                            <li class="d-flex align-items-center gap-2 text-clr fs-14">
                                                <i class="fa-regular fa-calendar text-clr"></i> {{ $fa['date'] }}
                                            </li>
                                        </ul>
                                        <h5>
                                            <a href="{{ route('articles') }}" class="fw-semibold lh-base text-black link-effect">
                                                {{ $fa['title'] }}
                                            </a>
                                        </h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>
@endsection
