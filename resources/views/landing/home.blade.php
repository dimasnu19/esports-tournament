@extends('landing.layouts.app')

@section('title', 'Beranda Turnamen Mobile Legends | Arena E-Sports')

@section('content')
    <style>
        /* Official Sponsor & Partner Banner Cards */
        .sponsor-banner-card {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 224px;
            border-radius: 20px;
            padding: 24px;
            color: #ffffff;
            text-decoration: none;
            cursor: pointer;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.14);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.14);
            transition: transform 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
        }
        .sponsor-banner-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 90% 15%, rgba(255, 255, 255, 0.14), transparent 52%);
            pointer-events: none;
        }
        .sponsor-banner-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 38px rgba(15, 23, 42, 0.24);
            border-color: rgba(251, 188, 0, 0.65);
            color: #ffffff;
        }
        .sponsor-banner-card--dana {
            background: linear-gradient(135deg, #062858 0%, #0b5ed7 58%, #0284c7 100%);
        }
        .sponsor-banner-card--codashop {
            background: linear-gradient(135deg, #1b1444 0%, #4338ca 58%, #6d28d9 100%);
        }
        .sponsor-banner-card--duniagames {
            background: linear-gradient(135deg, #141722 0%, #881337 56%, #dc2626 100%);
        }
        .sponsor-banner-top {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 14px;
        }
        .sponsor-ext-indicator {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.9);
            background: rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(4px);
            white-space: nowrap;
            transition: background-color 0.25s ease, color 0.25s ease;
        }
        .sponsor-banner-card:hover .sponsor-ext-indicator {
            background: rgba(251, 188, 0, 0.24);
            color: #fef08a;
        }
        .sponsor-banner-body {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .sponsor-banner-copy {
            flex: 1 1 auto;
            min-width: 0;
        }
        .sponsor-banner-title {
            color: #ffffff;
            font-size: 24px;
            line-height: 1.15;
            margin-bottom: 10px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.28);
        }
        .sponsor-banner-cta {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            font-weight: 600;
            color: #fde68a;
            line-height: 1.35;
            transition: color 0.25s ease, transform 0.25s ease;
        }
        .sponsor-banner-card:hover .sponsor-banner-cta {
            color: #ffffff;
            transform: translateX(4px);
        }
        .sponsor-banner-visual {
            flex: 0 0 92px;
            width: 92px;
            height: 92px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.18);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 8px;
            transition: transform 0.28s ease, background-color 0.28s ease;
        }
        .sponsor-banner-card:hover .sponsor-banner-visual {
            transform: scale(1.06);
            background: rgba(255, 255, 255, 0.18);
        }
        @media (max-width: 575px) {
            .sponsor-banner-card {
                padding: 20px;
                min-height: 196px;
            }
            .sponsor-banner-title {
                font-size: 21px;
            }
            .sponsor-banner-visual {
                flex: 0 0 76px;
                width: 76px;
                height: 76px;
            }
        }
    </style>

    <!-- Hero Section Start -->
    <section class="hero-section fix hero-style1 bg-cover"
        style="background-image: url({{ asset('assets/landing/img/home-1/element/hero-bg1.jpg') }});">
        <div class="container">
            <div class="hero-content1 z-1 pt-100 text-center">
                <p class="fs-20 mb-lg-3 mb-2 text-white heading-font-bhalo wow fadeInUp" data-wow-delay="0.5s">
                    Portal Resmi Event Turnamen Mobile Legends: Bang Bang (MLBB 5v5)
                </p>
                <h2 class="mb-sm-4 mb-3 text-white heading-font-bhalo wow fadeInUp" data-wow-delay="0.7s">
                    Menangkan Wave. Rebut Juara Playoff.
                </h2>

                <!-- Form Pencarian Event MLBB -->
                <div class="search-adjust1 bg-white rounded-pill d-flex align-items-center justify-content-between gap-2 max-w-750 mx-auto p-2 mb-md-5 mb-4 wow fadeInUp"
                    data-wow-delay="0.8s">
                    <form action="{{ route('tournaments') }}" method="GET"
                        class="gap-2 d-flex align-items-center bg-white rounded-pill ps-4 w-100">
                        <i class="fa-solid fa-trophy"></i>
                        <input class="fs-14 w-100 py-2 px-2 border-0" type="text" name="search"
                            value="{{ request('search') }}" placeholder="Cari nama event Mobile Legends...">
                        <div class="d-flex align-items-center gap-xl-4 gap-3 ms-auto">
                            <button type="submit"
                                class="theme-btn py-2 px-3 fw-500 text-capitalize d-center gap-2 rounded-pill">
                                <i class="fa-solid fa-magnifying-glass fs-14"></i>
                                <span class="d-sm-block text-capitalize d-none fs-16 fw-semibold text-white">Cari</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Pemilihan Role / Posisi MLBB (Dikelola dari Artikel/Berita Admin) -->
                @php
                    $defaultRoles = \App\Support\MlbbRoleGuide::all();
                    $delays = ['0.5s', '0.6s', '0.7s', '0.8s', '0.9s', '1.0s'];
                    if (isset($roleArticles) && $roleArticles->isNotEmpty()) {
                        $mlbbRoles = $roleArticles->values()->map(function ($art, $idx) use ($delays) {
                            return [
                                'key' => $art->meta_key ?: 'roamer',
                                'slug' => $art->slug,
                                'label' => $art->title,
                                'delay' => $delays[$idx % count($delays)],
                            ];
                        })->all();
                    } else {
                        $mlbbRoles = $defaultRoles;
                    }
                @endphp
                <div
                    class="hero-menu-wrap flex-wrap max-w-750 mx-auto d-flex justify-content-md-between justify-content-center gap-3 pt-3">
                    @foreach ($mlbbRoles as $role)
                        <div class="menu-component icon-effect d-flex flex-column gap-2 wow fadeInDown"
                            data-wow-delay="{{ $role['delay'] }}">
                            <a href="{{ route('articles.show', $role['slug']) }}"
                                class="card-split w-90px h-90px mx-auto rounded-circle d-center bg-white"
                                title="Pelajari role {{ $role['label'] }} MLBB">
                                @include('landing.partials.mlbb-role-icon', [
                                    'role' => $role['key'],
                                    'size' => 56,
                                    'class' => 'icon',
                                ])
                            </a>
                            <h6 class="text-white pt-1">
                                <a href="{{ route('articles.show', $role['slug']) }}" class="text-white">
                                    {{ $role['label'] }}
                                </a>
                            </h6>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <img src="{{ asset('assets/landing/img/home-1/home-shape-start.png') }}" alt="shape"
            class="hero1-shape-start position-absolute">
        <img src="{{ asset('assets/landing/img/home-1/home-shape-end.png') }}" alt="shape"
            class="hero1-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- Sponsor & Partner Resmi Section Start (Dikelola dari Artikel/Berita Admin) -->
    <section class="offer-section position-relative pt-80 pb-80 fix">
        <div class="container">
            @php
                $colClasses = ['col-md-6 col-lg-4', 'col-md-6 col-lg-4', 'col-md-12 col-lg-4'];
                $sponsorDelays = ['0.5s', '0.7s', '0.9s'];
                if (isset($sponsorArticles) && $sponsorArticles->isNotEmpty()) {
                    $sponsorBanners = $sponsorArticles->values()->map(function ($art, $idx) use ($colClasses, $sponsorDelays) {
                        return [
                            'type' => $art->meta_key ?: 'dana',
                            'col_class' => $colClasses[$idx % count($colClasses)],
                            'badge' => $art->badge_label ?: 'Sponsor Event',
                            'title' => $art->title,
                            'cta' => $art->cta_text ?: 'Lihat Detail Promo',
                            'url' => $art->external_url ?: route('articles.show', $art->slug),
                            'is_external' => !empty($art->external_url),
                            'delay' => $sponsorDelays[$idx % count($sponsorDelays)],
                        ];
                    })->all();
                } else {
                    $sponsorBanners = [
                        [
                            'type' => 'dana',
                            'col_class' => 'col-md-6 col-lg-4',
                            'badge' => 'DANA x Warkopoli',
                            'title' => 'TURNAMEN DANA X WARKOPOLI',
                            'cta' => 'Daftar & Bayar Praktis Pakai DANA',
                            'url' => 'https://www.dana.id',
                            'is_external' => true,
                            'delay' => '0.5s',
                        ],
                        [
                            'type' => 'codashop',
                            'col_class' => 'col-md-6 col-lg-4',
                            'badge' => 'Official Top-Up Partner',
                            'title' => 'TOP UP DIAMOND MLBB KILAT',
                            'cta' => 'Diskon & Cashback Spesial Peserta',
                            'url' => 'https://www.codashop.com/id-id/mobile-legends',
                            'is_external' => true,
                            'delay' => '0.7s',
                        ],
                        [
                            'type' => 'duniagames',
                            'col_class' => 'col-md-12 col-lg-4',
                            'badge' => 'Official Gaming Partner',
                            'title' => 'MABAR ANTI LAG & GEAR PRO',
                            'cta' => 'Cek Promo Paket Gaming & Aksesoris',
                            'url' => 'https://duniagames.co.id',
                            'is_external' => true,
                            'delay' => '0.9s',
                        ],
                    ];
                }
            @endphp
            <div class="row g-4">
                @foreach ($sponsorBanners as $banner)
                    <div class="{{ $banner['col_class'] }}">
                        <a href="{{ $banner['url'] }}"@if (!empty($banner['is_external'])) target="_blank" rel="noopener noreferrer"@endif
                            class="sponsor-banner-card sponsor-banner-card--{{ $banner['type'] }} h-100 wow fadeInUp"
                            data-wow-delay="{{ $banner['delay'] }}"
                            aria-label="{{ $banner['title'] }} - Buka situs eksternal di tab baru">
                            <div class="sponsor-banner-top">
                                <span class="theme2-bg fs-13 d-inline-block rounded-pill py-1 px-3 text-black fw-semibold">
                                    {{ $banner['badge'] }}
                                </span>
                                <span class="sponsor-ext-indicator" title="Buka situs eksternal di tab baru">
                                    <span>Kunjungi</span>
                                    <i class="fa-solid fa-arrow-up-right-from-square fs-11" aria-hidden="true"></i>
                                </span>
                            </div>
                            <div class="sponsor-banner-body">
                                <div class="sponsor-banner-copy">
                                    <h3 class="sponsor-banner-title text-uppercase heading-font-bhalo fw-bold">
                                        {{ $banner['title'] }}
                                    </h3>
                                    <span class="sponsor-banner-cta">
                                        {{ $banner['cta'] }}
                                        <i class="fa-solid fa-arrow-right fs-13" aria-hidden="true"></i>
                                    </span>
                                </div>
                                <div class="sponsor-banner-visual">
                                    @include('landing.partials.sponsor-banner-illustration', [
                                        'type' => $banner['type'],
                                    ])
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Event Turnamen Mobile Legends Unggulan Section Start -->
    <section class="restaurant-section position-relative pb-80 fix">
        <div class="container">
            <div class="d-flex align-items-end justify-content-between gap-3 flex-wrap mb-30 pb-xl-0 pb-2">
                <div class="section-title-style1 wow fadeInRight" data-wow-delay="0.5s">
                    <div class="d-flex flex-column gap-2">
                        <h3 class="white-clr text-black fs-30 lh-1 fw-semibold">
                            Event Mobile Legends Unggulan
                        </h3>
                        <span class="w-32px section-badge1"></span>
                    </div>
                </div>
                <a href="{{ route('tournaments') }}" class="theme-btn btn-outline-blak heading-font">
                    Lihat Semua Event <i class="fa-solid fa-arrow-right"></i>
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
                            $maxTeams = $tour->max_teams ?: 100;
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
                                    {{ \Illuminate\Support\Str::limit($tour->prize_info ?: 'Trophy & Hadiah Utama', 26) }}
                                </div>
                                <div class="cont py-3 px-xxl-4 px-3">
                                    <div class="d-flex gap-2 align-items-center mb-1">
                                        <div class="d-flex align-items-center gap-1 fs-14 text-clr">
                                            <div class="theme2-bg rounded-1 d-center fs-10 text-white w-16px h-16px">
                                                <i class="fa-solid fa-users"></i>
                                            </div>
                                            <span>
                                                <span class="text-black">{{ $approvedCount }}</span>/{{ $maxTeams }} Tim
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
                                    <p class="d-block text-clr fs-14 mb-2 lh-base">
                                        Mobile Legends: Bang Bang &bull; 10 Wave (10 Tim/Wave)
                                    </p>
                                    <div class="d-flex align-items-center gap-2 fs-14 text-clr">
                                        <i class="fa-regular fa-clock"></i> Batas Daftar: {{ $deadline }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <!-- Data Fallback Event Mobile Legends (Berbeda Nama, Prize Pool & Tanggal) -->
                    @php
                        $fallbackTournaments = [
                            [
                                'name' => 'Arena MLBB Championship S4',
                                'format' => 'MLBB 5v5 • 10 Wave (10 Tim/Wave)',
                                'status' => 'Open Registration',
                                'prize' => 'Prize Pool Rp 15.000.000',
                                'slot' => '74/100 Tim',
                                'date' => '20 Mei 2026',
                                'deadline' => '18 Mei 2026',
                                'img' => 'assets/landing/img/home-1/restaurant-thumb1.jpg',
                                'delay' => '0.3s',
                            ],
                            [
                                'name' => 'MLBB Campus Masters 2026',
                                'format' => 'MLBB 5v5 • Fase Playoff 10 Wave',
                                'status' => 'Sedang Berlangsung',
                                'prize' => 'Prize Pool Rp 10.000.000',
                                'slot' => '100/100 Tim',
                                'date' => '12 Mei 2026',
                                'deadline' => '10 Mei 2026',
                                'img' => 'assets/landing/img/home-1/restaurant-thumb2.jpg',
                                'delay' => '0.5s',
                            ],
                            [
                                'name' => 'Nusantara MLBB Open Cup',
                                'format' => 'MLBB 5v5 • 10 Wave (10 Tim/Wave)',
                                'status' => 'Open Registration',
                                'prize' => 'Prize Pool Rp 20.000.000',
                                'slot' => '40/100 Tim',
                                'date' => '05 Jun 2026',
                                'deadline' => '02 Jun 2026',
                                'img' => 'assets/landing/img/home-1/restaurant-thumb3.jpg',
                                'delay' => '0.6s',
                            ],
                            [
                                'name' => 'Golden Ticket MLBB Invitational',
                                'format' => 'MLBB 5v5 • 10 Wave (10 Tim/Wave)',
                                'status' => 'Open Registration',
                                'prize' => 'Prize Pool Rp 8.000.000',
                                'slot' => '52/100 Tim',
                                'date' => '18 Jun 2026',
                                'deadline' => '15 Jun 2026',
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
                                    <p class="d-block text-clr fs-14 mb-2 lh-base">{{ $item['format'] }}</p>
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

    <!-- Jadwal Pertandingan Wave & Playoff Slider Section Start -->
    <section class="restaurant-section position-relative pb-80 fix">
        <div class="container">
            <div class="d-flex align-items-end justify-content-between gap-3 flex-wrap mb-30 pb-xl-0 pb-2">
                <div class="section-title-style1">
                    <div class="d-flex flex-column gap-2">
                        <h3 class="wow fadeInRight white-clr text-black fs-30 lh-1 fw-semibold" data-wow-delay=".3s">
                            Jadwal Pertandingan Wave &amp; Playoff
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
                                $fmt = $match->format_meta ?? [
                                    'stage_label' => 'Playoff Ronde ' . ($match->round ?? 1),
                                    'bo_label' => 'Best of 3 (BO3)',
                                ];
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
                                            {{ $fmt['bo_label'] }}
                                        </div>
                                    </div>
                                    <div
                                        class="position-absolute z-1 top-0 mt-xxl-4 mt-3 badge-offer bg-gradient fs-12 py-1 lh-base px-2 text-white heading-font fw-500 d-inline-flex align-items-center gap-1">
                                        <img src="{{ asset('assets/landing/img/icons/badge-off.svg') }}" alt="stage">
                                        {{ $fmt['stage_label'] }}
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
                                            {{ $match->tournament->name ?? 'Event Mobile Legends' }}
                                        </p>
                                        <div class="d-flex align-items-center gap-2 fs-14 text-clr">
                                            <i class="fa-solid fa-gamepad"></i>
                                            Mobile Legends: Bang Bang (5v5)
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        @php
                            $fallbackMatches = [
                                [
                                    'teams' => 'RRQ Academy vs ONIC Prodigy',
                                    'stage' => 'Wave 1 (Perebutan Tiket Playoff)',
                                    'bo' => 'Best of 1 (BO1)',
                                    'time' => '20 Mei 2026 • 19:00 WIB',
                                    'tour' => 'Arena MLBB Championship S4',
                                    'img' => 'assets/landing/img/home-1/super-deals1.jpg',
                                    'delay' => '0.3s',
                                ],
                                [
                                    'teams' => 'EVOS Legends ID vs Alter Ego X',
                                    'stage' => 'Semifinal Playoff',
                                    'bo' => 'Best of 5 (BO5)',
                                    'time' => '22 Mei 2026 • 17:00 WIB',
                                    'tour' => 'MLBB Campus Masters 2026',
                                    'img' => 'assets/landing/img/home-1/super-deals2.jpg',
                                    'delay' => '0.4s',
                                ],
                                [
                                    'teams' => 'Bigetron Alpha vs Geek Fam ID',
                                    'stage' => 'Grand Final',
                                    'bo' => 'Best of 7 (BO7)',
                                    'time' => '23 Mei 2026 • 19:30 WIB',
                                    'tour' => 'MLBB Campus Masters 2026',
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
                                            {{ $fm['bo'] }}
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
                                            <i class="fa-solid fa-gamepad"></i> Mobile Legends: Bang Bang (5v5)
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

    <!-- Artikel Terbaru Section Start -->
    <section class="blog-section section-bg2 pt-80 pb-80">
        <div class="container">
            <div class="d-flex align-items-end justify-content-between gap-3 flex-wrap mb-40">
                <div class="section-title-style1">
                    <div class="d-flex flex-column gap-2">
                        <h3 class="wow fadeInUp white-clr text-black fs-30 lh-1 fw-semibold" data-wow-delay=".3s">
                            Artikel &amp; Pengumuman Event MLBB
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
                                'title' => 'Regulasi Sistem 10 Wave (10 Tim/Wave, BO1) & Perebutan Tiket Playoff MLBB',
                                'date' => '12 Apr 2026 / Panitia Arena',
                                'img' => 'assets/landing/img/home-1/blog1.png',
                                'delay' => '.4s',
                            ],
                            [
                                'title' => 'Jadwal Jeda 1 Hari & Skema Playoff BO3, Semifinal BO5, hingga Grand Final BO7',
                                'date' => '08 Apr 2026 / Admin Turnamen',
                                'img' => 'assets/landing/img/home-1/blog2.jpg',
                                'delay' => '.6s',
                            ],
                            [
                                'title' => 'Panduan Roster 5 Pemain MLBB, Walkover (WO), dan Title Podium Event',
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
