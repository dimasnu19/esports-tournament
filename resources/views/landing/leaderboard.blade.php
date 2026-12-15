@extends('landing.layouts.app')

@section('title', 'Leaderboard Juara | Arena E-Sports')

@section('content')
    <!-- Hero / Breadcrumb Section Start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('assets/landing/img/hero/breadcrumb-banner.png') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Leaderboard Podium Event Mobile Legends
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
                        Leaderboard
                    </li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('assets/landing/img/home-1/home-shape-start.png') }}" alt="shape"
            class="bread-shape-start position-absolute">
        <img src="{{ asset('assets/landing/img/home-1/home-shape-end.png') }}" alt="shape"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- Leaderboard Podium Section Start -->
    <section class="teams-section fix section-padding position-relative">
        <div class="container position-relative z-1">
            <!-- Filter Event MLBB Selesai -->
            <div class="details-common-box white-bg rounded-4 mb-5 wow fadeInUp" data-wow-delay=".2s">
                <form action="{{ route('leaderboard') }}" method="GET" class="row g-3 align-items-center">
                    <div class="col-lg-5 col-md-6">
                        <div class="search-area bg-gray-10 rounded-pill d-flex align-items-center py-2 px-3">
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Cari nama event Mobile Legends..." class="w-100 border-0 bg-transparent">
                            <button type="submit" class="border-0 bg-transparent">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-lg-5 col-md-6">
                        <select name="tournament"
                            class="form-select bg-gray-10 rounded-pill py-2 px-4 border-0 fs-16 text-clr">
                            <option value="">Semua Event MLBB Selesai</option>
                            @if (isset($completedTournaments) && count($completedTournaments) > 0)
                                @foreach ($completedTournaments as $ct)
                                    <option value="{{ $ct->id }}" {{ request('tournament') == $ct->id ? 'selected' : '' }}>
                                        {{ $ct->name }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-12 d-flex gap-2 justify-content-lg-end">
                        <button type="submit"
                            class="theme-btn fw-normal text-capitalize rounded-pill fs-16 w-100 justify-content-center">
                            Filter
                        </button>
                    </div>
                </form>
            </div>

            @if (isset($podiums) && count($podiums) > 0)
                @foreach ($podiums as $pIndex => $podium)
                    @php
                        $tour = $podium->tournament;
                        $places = [
                            [
                                'rank' => 'Juara 1',
                                'badge_class' => 'theme-bg',
                                'icon' => 'fa-crown',
                                'team' => $podium->champion,
                                'fallback_img' => 'assets/landing/img/home-2/chef_01.jpg',
                                'order_class' => 'order-md-2',
                                'col_class' => 'col-md-4',
                            ],
                            [
                                'rank' => 'Juara 2',
                                'badge_class' => 'bg-dark',
                                'icon' => 'fa-medal',
                                'team' => $podium->runner_up,
                                'fallback_img' => 'assets/landing/img/home-2/chef_02.jpg',
                                'order_class' => 'order-md-1',
                                'col_class' => 'col-md-4',
                            ],
                            [
                                'rank' => 'Juara 3',
                                'badge_class' => 'theme2-bg text-dark',
                                'icon' => 'fa-award',
                                'team' => $podium->third_place,
                                'fallback_img' => 'assets/landing/img/home-2/chef_03.jpg',
                                'order_class' => 'order-md-3',
                                'col_class' => 'col-md-4',
                            ],
                        ];
                    @endphp

                    <div class="details-common-box white-bg rounded-4 mb-5 wow fadeInUp" data-wow-delay=".3s">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4 pb-3 border-bottom">
                            <div>
                                <span class="fs-14 theme-clr fw-semibold text-uppercase d-block">
                                    Mobile Legends: Bang Bang &bull; 10 Wave + Playoff Selesai
                                </span>
                                <h3 class="text-black fw-semibold mb-0">
                                    <a href="{{ route('tournaments.show', $tour->id) }}" class="text-black link-effect">
                                        {{ $tour->name }}
                                    </a>
                                </h3>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                @if (!empty($tour->prize_info))
                                    <span class="theme-bg text-white fs-14 fw-semibold px-3 py-1 rounded-pill">
                                        {{ $tour->prize_info }}
                                    </span>
                                @endif
                                <a href="{{ route('tournaments.show', $tour->id) }}"
                                    class="theme-btn btn-outline-blak py-2 px-3 fs-14 rounded-pill">
                                    Lihat Bracket
                                </a>
                            </div>
                        </div>

                        <!-- Podium Juara 1, 2, dan 3 -->
                        <div class="row g-4 align-items-end">
                            @foreach ($places as $place)
                                @php
                                    $team = $place['team'];
                                    $teamImg = !empty($team?->logo)
                                        ? asset('storage/' . $team->logo)
                                        : asset($place['fallback_img']);
                                @endphp
                                <div class="{{ $place['col_class'] }} {{ $place['order_class'] }}">
                                    <div class="chef-single-item card-effect position-relative rounded-16 overflow-hidden">
                                        <div class="thumb d-block w-100 overflow-hidden">
                                            <img src="{{ $teamImg }}" alt="{{ $team->name ?? $place['rank'] }}"
                                                class="w-100 overflow-hidden">
                                        </div>
                                        <div class="content position-absolute bottom-0 z-1 bg-white rounded-2 px-3 pb-3 mb-3 text-center pt-0"
                                            style="width: 90%; left: 50%; transform: translateX(-50%);">
                                            <div class="d-inline-flex align-items-center justify-content-center gap-2 {{ $place['badge_class'] }} rounded-2 py-1 px-3 position-relative"
                                                style="top: -15px;">
                                                <i class="fa-solid {{ $place['icon'] }} fs-14"></i>
                                                <span class="fs-14 fw-semibold">{{ $place['rank'] }}</span>
                                            </div>
                                            <div>
                                                <h5 class="heading-font-cormorant mb-1 fw-bold text-black">
                                                    {{ $team->name ?? 'Belum Ditentukan' }}
                                                </h5>
                                                <span class="body-font fs-13 d-block theme-clr fw-semibold mb-1">
                                                    Title: {{ $place['rank'] }} &mdash; {{ \Illuminate\Support\Str::limit($tour->name, 26) }}
                                                </span>
                                                @if (!empty($team?->captain))
                                                    <a href="{{ route('player.history', $team->captain->nickname ?: $team->captain->id) }}"
                                                        class="body-font fs-12 d-inline-block text-clr text-decoration-underline">
                                                        Kapten: {{ $team->captain->nickname ?? $team->captain->name }} (Riwayat)
                                                    </a>
                                                @else
                                                    <span class="body-font fs-13 d-block text-clr">
                                                        {{ $tour->game->name ?? 'E-Sports Division' }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if ($podium->final_match || $podium->third_match)
                            <div class="row g-3 mt-3 pt-3 border-top">
                                @if ($podium->final_match)
                                    <div class="col-md-6">
                                        <div class="bg-gray-10 rounded-3 p-3 d-flex align-items-center justify-content-between">
                                            <span class="fs-14 fw-semibold text-black">Skor Grand Final (BO7):</span>
                                            <span class="fs-14 text-clr fw-semibold">
                                                {{ $podium->final_match->team1->name ?? 'Tim 1' }}
                                                ({{ $podium->final_match->score1 ?? 0 }} - {{ $podium->final_match->score2 ?? 0 }})
                                                {{ $podium->final_match->team2->name ?? 'Tim 2' }}
                                            </span>
                                        </div>
                                    </div>
                                @endif
                                @if ($podium->third_match)
                                    <div class="col-md-6">
                                        <div class="bg-gray-10 rounded-3 p-3 d-flex align-items-center justify-content-between">
                                            <span class="fs-14 fw-semibold text-black">Skor Juara 3 (BO5):</span>
                                            <span class="fs-14 text-clr fw-semibold">
                                                {{ $podium->third_match->team1->name ?? 'Tim 1' }}
                                                ({{ $podium->third_match->score1 ?? 0 }} - {{ $podium->third_match->score2 ?? 0 }})
                                                {{ $podium->third_match->team2->name ?? 'Tim 2' }}
                                            </span>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            @elseif (request()->filled('search') || request()->filled('tournament'))
                <div class="details-common-box white-bg rounded-4 text-center py-5">
                    <h4 class="text-black fw-semibold mb-2">Data podium tidak ditemukan</h4>
                    <p class="text-clr fs-16 mb-4">Belum ada turnamen selesai yang sesuai dengan filter Anda.</p>
                    <a href="{{ route('leaderboard') }}" class="theme-btn rounded-pill">
                        Reset Filter
                    </a>
                </div>
            @else
                <!-- Fallback Podium Juara 1, 2, dan 3 (saat belum ada turnamen berstatus completed) -->
                <div class="details-common-box white-bg rounded-4 mb-5 wow fadeInUp" data-wow-delay=".3s">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4 pb-3 border-bottom">
                        <div>
                            <span class="fs-14 theme-clr fw-semibold text-uppercase d-block">
                                Mobile Legends &bull; Contoh Podium Turnamen Selesai
                            </span>
                            <h3 class="text-black fw-semibold mb-0">Arena MLBB Championship Season 3</h3>
                        </div>
                        <span class="theme-bg text-white fs-14 fw-semibold px-3 py-1 rounded-pill">
                            Prize Pool Rp 15.000.000
                        </span>
                    </div>

                    <div class="row g-4 align-items-end">
                        <div class="col-md-4 order-md-1">
                            <div class="chef-single-item card-effect position-relative rounded-16 overflow-hidden">
                                <div class="thumb d-block w-100 overflow-hidden">
                                    <img src="{{ asset('assets/landing/img/home-2/chef_02.jpg') }}" alt="Juara 2"
                                        class="w-100 overflow-hidden">
                                </div>
                                <div class="content position-absolute bottom-0 z-1 bg-white rounded-2 px-3 pb-3 mb-3 text-center pt-0"
                                    style="width: 90%; left: 50%; transform: translateX(-50%);">
                                    <div class="d-inline-flex align-items-center justify-content-center gap-2 bg-dark rounded-2 py-1 px-3 position-relative"
                                        style="top: -15px;">
                                        <i class="fa-solid fa-medal fs-14 text-white"></i>
                                        <span class="fs-14 fw-semibold text-white">Juara 2</span>
                                    </div>
                                    <h5 class="heading-font-cormorant mb-1 fw-bold text-black">RRQ Hoshi</h5>
                                    <span class="body-font fs-14 d-block text-clr">Finalist (Runner-Up)</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 order-md-2">
                            <div class="chef-single-item card-effect position-relative rounded-16 overflow-hidden">
                                <div class="thumb d-block w-100 overflow-hidden">
                                    <img src="{{ asset('assets/landing/img/home-2/chef_01.jpg') }}" alt="Juara 1"
                                        class="w-100 overflow-hidden">
                                </div>
                                <div class="content position-absolute bottom-0 z-1 bg-white rounded-2 px-3 pb-3 mb-3 text-center pt-0"
                                    style="width: 90%; left: 50%; transform: translateX(-50%);">
                                    <div class="d-inline-flex align-items-center justify-content-center gap-2 theme-bg rounded-2 py-1 px-3 position-relative"
                                        style="top: -15px;">
                                        <i class="fa-solid fa-crown fs-14 text-white"></i>
                                        <span class="fs-14 fw-semibold text-white">Juara 1</span>
                                    </div>
                                    <h5 class="heading-font-cormorant mb-1 fw-bold text-black">EVOS Glory</h5>
                                    <span class="body-font fs-14 d-block text-clr">Champion (Final Winner)</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 order-md-3">
                            <div class="chef-single-item card-effect position-relative rounded-16 overflow-hidden">
                                <div class="thumb d-block w-100 overflow-hidden">
                                    <img src="{{ asset('assets/landing/img/home-2/chef_03.jpg') }}" alt="Juara 3"
                                        class="w-100 overflow-hidden">
                                </div>
                                <div class="content position-absolute bottom-0 z-1 bg-white rounded-2 px-3 pb-3 mb-3 text-center pt-0"
                                    style="width: 90%; left: 50%; transform: translateX(-50%);">
                                    <div class="d-inline-flex align-items-center justify-content-center gap-2 theme2-bg rounded-2 py-1 px-3 position-relative"
                                        style="top: -15px;">
                                        <i class="fa-solid fa-award fs-14 text-black"></i>
                                        <span class="fs-14 fw-semibold text-black">Juara 3</span>
                                    </div>
                                    <h5 class="heading-font-cormorant mb-1 fw-bold text-black">ONIC Esports</h5>
                                    <span class="body-font fs-14 d-block text-clr">Third Place Match Winner</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Tabel Rekap Podium Semua Turnamen Selesai -->
            <div class="details-common-box white-bg rounded-4 wow fadeInUp" data-wow-delay=".4s">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
                    <div>
                        <h4 class="text-black fw-semibold mb-1">Rekap Juara Turnamen Selesai</h4>
                        <span class="fs-14 text-clr">Penetapan otomatis dari pemenang Final dan Perebutan Juara 3</span>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="black-bg text-white">
                            <tr>
                                <th class="py-3 px-3 fs-15 fw-semibold">Event MLBB</th>
                                <th class="py-3 px-3 fs-15 fw-semibold">Tanggal</th>
                                <th class="py-3 px-3 fs-15 fw-semibold">Juara 1</th>
                                <th class="py-3 px-3 fs-15 fw-semibold">Juara 2</th>
                                <th class="py-3 px-3 fs-15 fw-semibold">Juara 3</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (isset($podiums) && count($podiums) > 0)
                                @foreach ($podiums as $podium)
                                    <tr>
                                        <td class="py-3 px-3 fw-semibold text-black">
                                            <a href="{{ route('tournaments.show', $podium->tournament->id) }}"
                                                class="text-black link-effect">
                                                {{ $podium->tournament->name }}
                                            </a>
                                        </td>
                                        <td class="py-3 px-3 text-clr">
                                            {{ $podium->tournament->start_date ? \Carbon\Carbon::parse($podium->tournament->start_date)->translatedFormat('d M Y') : '-' }}
                                        </td>
                                        <td class="py-3 px-3 fw-semibold theme-clr">
                                            <i class="fa-solid fa-crown me-1"></i>
                                            {{ $podium->champion->name ?? '-' }}
                                        </td>
                                        <td class="py-3 px-3 fw-semibold text-black">
                                            {{ $podium->runner_up->name ?? '-' }}
                                        </td>
                                        <td class="py-3 px-3 fw-semibold text-clr">
                                            {{ $podium->third_place->name ?? '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td class="py-3 px-3 fw-semibold text-black">Arena MLBB Championship Season 3</td>
                                    <td class="py-3 px-3 text-clr">10 Apr 2026</td>
                                    <td class="py-3 px-3 fw-semibold theme-clr"><i class="fa-solid fa-crown me-1"></i> EVOS Glory</td>
                                    <td class="py-3 px-3 fw-semibold text-black">RRQ Hoshi</td>
                                    <td class="py-3 px-3 fw-semibold text-clr">ONIC Esports</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <img src="{{ asset('assets/landing/img/restaurant-ex.png') }}" alt="shape"
            class="position-absolute top-40 end-0 float-bob-y floating-mlbb-shape z-0 d-sm-block d-none">
        <img src="{{ asset('assets/landing/img/inner-global-left.png') }}" alt="shape"
            class="position-absolute bottom-0 start-0 float-bob-y pt-5 z-n1 d-sm-block d-none">
    </section>
@endsection
