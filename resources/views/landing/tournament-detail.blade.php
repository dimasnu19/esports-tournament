@extends('landing.layouts.app')

@section('title', ($tournament->name ?? 'Detail Event Mobile Legends') . ' | Arena E-Sports')

@section('content')
    <style>
        /* Visual Pohon Bracket Turnamen MLBB (Pure CSS Flexbox Connector Tree) */
        .mlbb-arena-wrap {
            background: linear-gradient(145deg, #0f172a 0%, #1e293b 60%, #111827 100%);
            border-radius: 14px;
            padding: 20px;
            color: #f8fafc;
            overflow-x: auto;
            border: 1px solid rgba(245, 158, 11, 0.28);
            box-shadow: inset 0 0 40px rgba(0, 0, 0, 0.35);
        }
        .mlbb-tree {
            display: flex;
            align-items: stretch;
            min-width: max-content;
            padding-bottom: 6px;
        }
        .mlbb-col {
            display: flex;
            flex-direction: column;
            width: 244px;
            margin-right: 42px;
            flex-shrink: 0;
        }
        .mlbb-col--champion {
            width: 216px;
            margin-right: 0;
        }
        .mlbb-col-head {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(245, 158, 11, 0.35);
            border-radius: 8px;
            padding: 8px 12px;
            margin-bottom: 16px;
            text-align: center;
            min-height: 54px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .mlbb-col-head-title {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.7px;
            text-transform: uppercase;
            color: #fbbf24;
            line-height: 1.2;
        }
        .mlbb-col-head-sub {
            font-size: 11px;
            color: #cbd5e1;
            margin-top: 2px;
        }
        .mlbb-col-body {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-around;
        }
        .mlbb-pair {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-around;
            position: relative;
        }
        .mlbb-slot {
            flex: 1;
            display: flex;
            align-items: center;
            position: relative;
            padding: 8px 0;
        }
        .mlbb-slot.has-in::before {
            content: "";
            position: absolute;
            left: -21px;
            top: 50%;
            width: 21px;
            border-top: 2px solid rgba(245, 158, 11, 0.75);
        }
        .mlbb-slot--top::after {
            content: "";
            position: absolute;
            right: -21px;
            top: 50%;
            bottom: 0;
            width: 21px;
            border-top: 2px solid rgba(245, 158, 11, 0.75);
            border-right: 2px solid rgba(245, 158, 11, 0.75);
            border-top-right-radius: 6px;
        }
        .mlbb-slot--bottom::after {
            content: "";
            position: absolute;
            right: -21px;
            top: 0;
            bottom: 50%;
            width: 21px;
            border-bottom: 2px solid rgba(245, 158, 11, 0.75);
            border-right: 2px solid rgba(245, 158, 11, 0.75);
            border-bottom-right-radius: 6px;
        }
        .mlbb-slot--final::after {
            content: "";
            position: absolute;
            right: -21px;
            top: 50%;
            width: 21px;
            border-top: 2px solid #fbbf24;
        }
        .mlbb-card {
            width: 100%;
            background: #1e293b;
            border: 1px solid rgba(148, 163, 184, 0.28);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
            transition: border-color 0.2s ease;
        }
        .mlbb-card:hover {
            border-color: #fbbf24;
        }
        .mlbb-card--bye {
            border-style: dashed;
            border-color: rgba(148, 163, 184, 0.35);
            background: rgba(30, 41, 59, 0.72);
        }
        .mlbb-card--grandfinal {
            border-color: rgba(251, 191, 36, 0.78);
            box-shadow: 0 0 20px rgba(245, 158, 11, 0.18);
        }
        .mlbb-card-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 5px 10px;
            background: rgba(15, 23, 42, 0.78);
            font-size: 11px;
            color: #94a3b8;
            border-bottom: 1px solid rgba(148, 163, 184, 0.15);
        }
        .mlbb-bo-pill {
            background: rgba(245, 158, 11, 0.18);
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.4);
            border-radius: 4px;
            padding: 1px 6px;
            font-size: 10px;
            font-weight: 700;
        }
        .mlbb-team-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 7px 10px;
            font-size: 12.5px;
            color: #e2e8f0;
            border-bottom: 1px solid rgba(148, 163, 184, 0.12);
        }
        .mlbb-team-row:last-child {
            border-bottom: none;
        }
        .mlbb-team-row.is-winner {
            background: linear-gradient(90deg, rgba(16, 185, 129, 0.22) 0%, rgba(16, 185, 129, 0.04) 100%);
            color: #ffffff;
            font-weight: 700;
            border-left: 3px solid #10b981;
        }
        .mlbb-team-row.is-loser {
            opacity: 0.58;
        }
        .mlbb-team-info {
            display: flex;
            align-items: center;
            gap: 7px;
            min-width: 0;
            flex: 1;
        }
        .mlbb-team-tag {
            width: 22px;
            height: 22px;
            border-radius: 5px;
            background: #334155;
            color: #fbbf24;
            font-size: 10px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .mlbb-team-name {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .mlbb-team-score {
            min-width: 24px;
            height: 22px;
            border-radius: 4px;
            background: rgba(15, 23, 42, 0.78);
            color: #f8fafc;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 6px;
            margin-left: 8px;
        }
        .mlbb-team-row.is-winner .mlbb-team-score {
            background: #10b981;
            color: #052e16;
        }
        .mlbb-card-foot {
            padding: 4px 10px;
            background: rgba(15, 23, 42, 0.48);
            font-size: 10.5px;
            color: #94a3b8;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .mlbb-champion-box {
            width: 100%;
            background: linear-gradient(145deg, rgba(245, 158, 11, 0.22) 0%, rgba(15, 23, 42, 0.92) 100%);
            border: 2px solid #fbbf24;
            border-radius: 10px;
            padding: 16px 12px;
            text-align: center;
            box-shadow: 0 0 24px rgba(245, 158, 11, 0.22);
        }
        .mlbb-third-wrap {
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px dashed rgba(148, 163, 184, 0.25);
            display: flex;
            justify-content: flex-end;
        }
        .mlbb-third-box {
            width: 276px;
        }
    </style>

    @php
        $resolveWaveRoundTitle = function (int $round, int $totalRounds): string {
            if ($round >= $totalRounds) {
                return 'Final Wave (Tiket Playoff)';
            }
            $diff = $totalRounds - $round;
            return match ($diff) {
                1 => 'Semifinal',
                2 => 'Quarterfinal (8 Besar)',
                3 => 'Play-In (16 Besar)',
                default => 'Eliminasi R' . $round,
            };
        };
        $statusLabels = [
            'open' => 'Open Registration',
            'closed' => 'Pendaftaran Ditutup',
            'ongoing' => 'Sedang Berlangsung',
            'completed' => 'Selesai',
        ];
        $statusLabel = $statusLabels[$tournament->status] ?? ucfirst($tournament->status);
        $heroThumb = !empty($tournament->thumbnail)
            ? $tournament->thumbnailUrl()
            : (!empty($tournament->game?->logo)
            ? asset('storage/' . $tournament->game->logo)
            : asset('assets/landing/img/inner/restaurant-hero.jpg'));
        $startCarbon = $tournament->start_date ? \Carbon\Carbon::parse($tournament->start_date) : null;
        $startDate = $startCarbon ? $startCarbon->translatedFormat('d F Y') : '-';
        $restDayDate = $startCarbon ? $startCarbon->copy()->addDay()->translatedFormat('d F Y') : 'H+1 Wave Selesai';
        $playoffStartDate = !empty($tournament->playoff_date)
            ? \Carbon\Carbon::parse($tournament->playoff_date)->translatedFormat('d F Y')
            : ($startCarbon ? $startCarbon->copy()->addDays(2)->translatedFormat('d F Y') : 'Setelah Jeda 1 Hari');
        $deadline = $tournament->registration_deadline
            ? \Carbon\Carbon::parse($tournament->registration_deadline)->translatedFormat('d F Y')
            : '-';
        $approvedCount = $approvedRegistrations->count();
        $maxTeams = $tournament->max_teams ?: 100;
        $registerUrl = auth()->check()
            ? (Route::has('user.tournaments.index') ? route('user.tournaments.index') : route('dashboard'))
            : route('login');
        $wavesList = isset($waves) && $waves->count() > 0
            ? $waves
            : collect(range(1, 10))->map(fn ($w) => (object) [
                'wave_number' => $w,
                'label' => "Wave {$w}",
                'max_teams' => 10,
                'bo_code' => 'BO1',
                'win_target' => 1,
                'registrations' => collect(),
                'filled_count' => 0,
                'winner_team' => null,
            ]);
    @endphp

    <!-- Hero / Breadcrumb Section Start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('assets/landing/img/hero/breadcrumb-banner.png') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    {{ $tournament->name }}
                </h2>
                <ul class="breadcrumb align-items-center justify-content-center flex-wrap gap-3">
                    <li>
                        <a href="{{ route('home') }}">Home</a>
                    </li>
                    <li><i class="fa-solid fa-angle-right"></i></li>
                    <li>
                        <a href="{{ route('tournaments') }}">Event MLBB</a>
                    </li>
                    <li><i class="fa-solid fa-angle-right"></i></li>
                    <li>Detail Event</li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('assets/landing/img/home-1/home-shape-start.png') }}" alt="shape"
            class="bread-shape-start position-absolute">
        <img src="{{ asset('assets/landing/img/home-1/home-shape-end.png') }}" alt="shape"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- Detail Event Mobile Legends Start -->
    <section class="restaurant-hero fix section-padding position-relative">
        <div class="container">
            <div class="row g-4">
                <!-- Kolom Utama: Informasi Event, 10 Wave, dan Bracket Playoff -->
                <div class="col-lg-8">
                    <!-- Ringkasan Informasi Event -->
                    <div class="details-common-box white-bg rounded-4 mb-4 wow fadeInUp" data-wow-delay="0.2s">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                            <span class="theme-bg text-white fs-14 fw-semibold px-3 py-1 rounded-pill">
                                {{ $statusLabel }}
                            </span>
                            <span class="fs-14 text-clr fw-semibold">
                                Mobile Legends: Bang Bang &bull; 10 Wave + Playoff
                            </span>
                        </div>

                        <h3 class="text-black fw-semibold mb-3">{{ $tournament->name }}</h3>

                        <div class="row g-3 mb-4">
                            <div class="col-sm-6 col-md-4">
                                <div class="bg-gray-10 rounded-3 p-3 h-100">
                                    <span class="fs-12 text-clr d-block">Game &amp; Roster</span>
                                    <span class="fs-16 fw-semibold text-black">
                                        Mobile Legends: Bang Bang
                                    </span>
                                    <span class="fs-12 theme-clr d-block">
                                        5v5 &bull; Wajib {{ $tournament->game->team_size ?? 5 }} Pemain/Tim
                                    </span>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-4">
                                <div class="bg-gray-10 rounded-3 p-3 h-100">
                                    <span class="fs-12 text-clr d-block">Kapasitas 10 Wave</span>
                                    <span class="fs-16 fw-semibold text-black">
                                        {{ $approvedCount }} / {{ $maxTeams }} Tim
                                    </span>
                                    <span class="fs-12 text-clr d-block">
                                        10 Wave &times; 10 Tim = 10 Tiket Playoff
                                    </span>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-4">
                                <div class="bg-gray-10 rounded-3 p-3 h-100">
                                    <span class="fs-12 text-clr d-block">Prize Pool &amp; Biaya</span>
                                    <span class="fs-16 fw-semibold text-black">
                                        {{ $tournament->prize_info ?: 'Trophy & Hadiah Utama' }}
                                    </span>
                                    @if (($tournament->event_type ?? 'free') === 'paid' && (int) ($tournament->registration_fee ?? 0) > 0)
                                        <span class="fs-12 text-warning fw-bold d-block">
                                            Event Berbayar: Rp {{ number_format((int) $tournament->registration_fee, 0, ',', '.') }} (Sandbox)
                                        </span>
                                    @else
                                        <span class="fs-12 text-success d-block">Event Gratis (Rp0)</span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-4">
                                <div class="bg-gray-10 rounded-3 p-3 h-100">
                                    <span class="fs-12 text-clr d-block">Batas Pendaftaran</span>
                                    <span class="fs-14 fw-semibold text-black">
                                        <i class="fa-regular fa-clock me-1"></i> {{ $deadline }}
                                    </span>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-4">
                                <div class="bg-gray-10 rounded-3 p-3 h-100">
                                    <span class="fs-12 text-clr d-block">Mulai Kualifikasi 10 Wave</span>
                                    <span class="fs-14 fw-semibold text-black">
                                        <i class="fa-regular fa-calendar me-1"></i> {{ $startDate }}
                                    </span>
                                    <span class="fs-11 text-clr d-block">Jeda 1 Hari: {{ $restDayDate }}</span>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-4">
                                <div class="bg-gray-10 rounded-3 p-3 h-100">
                                    <span class="fs-12 text-clr d-block">Mulai Babak Playoff</span>
                                    <span class="fs-14 fw-semibold theme-clr">
                                        <i class="fa-solid fa-trophy me-1"></i> {{ $playoffStartDate }}
                                    </span>
                                    <span class="fs-11 text-clr d-block">10 Pemenang Wave (H+1 Jeda)</span>
                                </div>
                            </div>
                        </div>

                        <!-- Skema Pertandingan Resmi (BO1, BO3, BO5, BO7) -->
                        <h5 class="text-black fw-semibold mb-3">Skema Pertandingan Event</h5>
                        <div class="row g-2 mb-4">
                            <div class="col-6 col-md-3">
                                <div class="border rounded-3 p-3 text-center h-100">
                                    <span class="badge bg-dark rounded-pill mb-1">BO1</span>
                                    <span class="fs-14 fw-bold text-black d-block">Babak Wave 1–10</span>
                                    <span class="fs-12 text-clr">1 Kemenangan (1-0)</span>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="border rounded-3 p-3 text-center h-100">
                                    <span class="badge bg-primary rounded-pill mb-1">BO3</span>
                                    <span class="fs-14 fw-bold text-black d-block">Babak Playoff</span>
                                    <span class="fs-12 text-clr">2 Kemenangan</span>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="border rounded-3 p-3 text-center h-100">
                                    <span class="badge bg-warning text-dark rounded-pill mb-1">BO5</span>
                                    <span class="fs-14 fw-bold text-black d-block">Semifinal</span>
                                    <span class="fs-12 text-clr">3 Kemenangan</span>
                                </div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="border rounded-3 p-3 text-center h-100">
                                    <span class="badge theme-bg text-white rounded-pill mb-1">BO7</span>
                                    <span class="fs-14 fw-bold text-black d-block">Grand Final</span>
                                    <span class="fs-12 text-clr">4 Kemenangan</span>
                                </div>
                            </div>
                        </div>

                        <h5 class="text-black fw-semibold mb-2">Deskripsi &amp; Ketentuan Event</h5>
                        <p class="black2-clr fs-15 mb-0">
                            {!! nl2br(e($tournament->description ?: 'Event resmi Mobile Legends: Bang Bang terbagi ke dalam 10 Wave (10 tim per Wave) menggunakan sistem gugur Best of 1 (BO1). Pemenang masing-masing Wave otomatis mengantongi Tiket Playoff. Setelah jeda 1 hari, ke-10 juara Wave bertanding di babak Playoff (BO3), Semifinal (BO5), hingga Grand Final (BO7) untuk memperebutkan Juara 1.')) !!}
                        </p>
                    </div>

                    <!-- Pembagian 10 Wave (10 Tim per Wave, BO1 -> 1 Tiket Playoff per Wave) -->
                    <div class="details-common-box white-bg rounded-4 mb-4 wow fadeInUp" data-wow-delay="0.3s">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                            <div>
                                <h4 class="text-black fw-semibold mb-1">Babak Kualifikasi 10 Wave (Skema BO1)</h4>
                                <span class="fs-14 text-clr">
                                    Setiap Wave berisi 10 tim &bull; Juara Wave otomatis meraih 1 Tiket Playoff
                                </span>
                            </div>
                            <span class="badge bg-dark fs-12 px-3 py-2 rounded-pill">10 Wave &times; 10 Tim</span>
                        </div>

                        <!-- Navigasi Tab Wave 1 - Wave 10 -->
                        <ul class="nav nav-pills gap-2 mb-3" id="waveTabs" role="tablist">
                            @foreach ($wavesList as $wave)
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link rounded-pill py-1 px-3 fs-13 fw-semibold {{ $loop->first ? 'active' : '' }}"
                                        id="wave-{{ $wave->wave_number }}-tab"
                                        data-bs-toggle="pill"
                                        data-bs-target="#wave-{{ $wave->wave_number }}-pane"
                                        type="button" role="tab">
                                        {{ $wave->label }} ({{ $wave->filled_count }}/10)
                                    </button>
                                </li>
                            @endforeach
                        </ul>

                        <div class="tab-content" id="waveTabsContent">
                            @foreach ($wavesList as $wave)
                                @php
                                    $thisWaveMatches = isset($waveMatchesByWave)
                                        ? ($waveMatchesByWave->get($wave->wave_number) ?? collect())
                                        : collect();
                                @endphp
                                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                                    id="wave-{{ $wave->wave_number }}-pane" role="tabpanel">
                                    <div class="bg-gray-10 rounded-3 p-3">
                                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom">
                                            <div>
                                                <span class="fw-bold text-black fs-15">{{ $wave->label }}</span>
                                                <span class="fs-13 text-clr ms-2">
                                                    Skema: Best of 1 (BO1 &bull; 1 Poin Kemenangan)
                                                </span>
                                            </div>
                                            @if ($wave->winner_team)
                                                <span class="badge bg-success rounded-pill px-3 py-2 fs-12">
                                                    <i class="fa-solid fa-ticket me-1"></i>
                                                    Tiket Playoff: {{ $wave->winner_team->name }}
                                                </span>
                                            @else
                                                <span class="badge theme-bg text-white rounded-pill px-3 py-1 fs-12">
                                                    Memperebutkan 1 Tiket Playoff ({{ $wave->filled_count }}/10 Tim)
                                                </span>
                                            @endif
                                        </div>

                                        @if ($wave->registrations->count() > 0)
                                            <div class="row g-2">
                                                @foreach ($wave->registrations as $tIdx => $reg)
                                                    <div class="col-sm-6">
                                                        <div class="bg-white border rounded-3 px-3 py-2 d-flex align-items-center justify-content-between">
                                                            <div class="d-flex align-items-center gap-2">
                                                                <span class="fw-bold theme-clr fs-13">#{{ $tIdx + 1 }}</span>
                                                                <div>
                                                                    <span class="fw-semibold text-black fs-14 d-block">
                                                                        {{ $reg->team->name ?? 'Tim Peserta' }}
                                                                    </span>
                                                                    <span class="fs-12 text-clr">
                                                                        Kapten:
                                                                        @if (!empty($reg->team->captain))
                                                                            <a href="{{ route('player.history', $reg->team->captain->nickname ?: $reg->team->captain->id) }}"
                                                                                class="theme-clr fw-semibold">
                                                                                {{ $reg->team->captain->nickname ?? $reg->team->captain->name }}
                                                                            </a>
                                                                        @else
                                                                            -
                                                                        @endif
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <span class="badge bg-light text-dark border fs-11">BO1</span>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <p class="fs-14 text-clr mb-0 text-center py-3">
                                                Slot {{ $wave->label }} terbuka (0 / 10 Tim terdaftar).
                                            </p>
                                        @endif

                                        @if ($thisWaveMatches->count() > 0)
                                            @php
                                                $waveRounds = $thisWaveMatches->sortBy('match_number')->groupBy('round')->sortKeys();
                                                $maxWaveRound = (int) $waveRounds->keys()->max();
                                                $waveRoundKeys = $waveRounds->keys()->values();
                                                $waveFinalMatch = $thisWaveMatches->firstWhere('match_type', 'final') ?? $thisWaveMatches->sortByDesc('round')->first();
                                            @endphp
                                            <div class="mt-3 pt-3 border-top">
                                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                                    <span class="fs-13 fw-semibold text-black">
                                                        Pohon Bracket {{ $wave->label }} (Single Elimination &bull; Best of 1):
                                                    </span>
                                                    <span class="fs-12 text-clr">Geser horizontal untuk melihat alur penuh &rarr;</span>
                                                </div>
                                                <div class="mlbb-arena-wrap">
                                                    <div class="mlbb-tree">
                                                        @foreach ($waveRoundKeys as $rIdx => $roundNum)
                                                            @php
                                                                $rMatches = $waveRounds->get($roundNum)->sortBy('match_number')->values();
                                                                $hasPrev = $rIdx > 0;
                                                                $hasNext = $rIdx < ($waveRoundKeys->count() - 1);
                                                                $rTitle = $resolveWaveRoundTitle((int) $roundNum, $maxWaveRound);
                                                            @endphp
                                                            <div class="mlbb-col">
                                                                <div class="mlbb-col-head">
                                                                    <div class="mlbb-col-head-title">{{ $rTitle }}</div>
                                                                    <div class="mlbb-col-head-sub">{{ $wave->label }} &bull; Best of 1 (BO1)</div>
                                                                </div>
                                                                <div class="mlbb-col-body">
                                                                    @if ($hasNext && $rMatches->count() >= 2)
                                                                        @foreach ($rMatches->chunk(2) as $pair)
                                                                            @php $pairItems = $pair->values(); @endphp
                                                                            <div class="mlbb-pair">
                                                                                @foreach ($pairItems as $pIdx => $wm)
                                                                                    @php
                                                                                        $slotConn = $pIdx === 0 ? 'mlbb-slot--top' : 'mlbb-slot--bottom';
                                                                                        $t1Win = $wm->winner_id && (int) $wm->winner_id === (int) $wm->team1_id;
                                                                                        $t2Win = $wm->winner_id && (int) $wm->winner_id === (int) $wm->team2_id;
                                                                                        $t1Name = $wm->team1->name ?? 'TBD';
                                                                                        $t2Name = $wm->team2->name ?? ($wm->status === 'bye' ? 'DIRECT SEED (BYE)' : 'TBD');
                                                                                    @endphp
                                                                                    <div class="mlbb-slot {{ $hasPrev ? 'has-in' : '' }} {{ $slotConn }}">
                                                                                        <div class="mlbb-card {{ $wm->status === 'bye' ? 'mlbb-card--bye' : '' }}">
                                                                                            <div class="mlbb-card-meta">
                                                                                                <span>W{{ $wave->wave_number }} &bull; M#{{ $wm->match_number }}</span>
                                                                                                <span class="mlbb-bo-pill">BO1</span>
                                                                                            </div>
                                                                                            <div class="mlbb-team-row {{ $t1Win ? 'is-winner' : ($t2Win ? 'is-loser' : '') }}">
                                                                                                <div class="mlbb-team-info">
                                                                                                    <span class="mlbb-team-tag">{{ strtoupper(substr($t1Name, 0, 2)) }}</span>
                                                                                                    <span class="mlbb-team-name">{{ $t1Name }}</span>
                                                                                                </div>
                                                                                                <span class="mlbb-team-score">{{ $wm->status === 'bye' && $t1Win ? 'SEED' : ($wm->score1 ?? '-') }}</span>
                                                                                            </div>
                                                                                            <div class="mlbb-team-row {{ $t2Win ? 'is-winner' : ($t1Win ? 'is-loser' : '') }}">
                                                                                                <div class="mlbb-team-info">
                                                                                                    <span class="mlbb-team-tag">{{ $wm->status === 'bye' ? 'BY' : strtoupper(substr($t2Name, 0, 2)) }}</span>
                                                                                                    <span class="mlbb-team-name">{{ $t2Name }}</span>
                                                                                                </div>
                                                                                                <span class="mlbb-team-score">{{ $wm->status === 'bye' ? '-' : ($wm->score2 ?? '-') }}</span>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                @endforeach
                                                                            </div>
                                                                        @endforeach
                                                                    @else
                                                                        @foreach ($rMatches as $wm)
                                                                            @php
                                                                                $t1Win = $wm->winner_id && (int) $wm->winner_id === (int) $wm->team1_id;
                                                                                $t2Win = $wm->winner_id && (int) $wm->winner_id === (int) $wm->team2_id;
                                                                                $t1Name = $wm->team1->name ?? 'TBD';
                                                                                $t2Name = $wm->team2->name ?? ($wm->status === 'bye' ? 'DIRECT SEED (BYE)' : 'TBD');
                                                                            @endphp
                                                                            <div class="mlbb-slot {{ $hasPrev ? 'has-in' : '' }} mlbb-slot--final">
                                                                                <div class="mlbb-card mlbb-card--grandfinal">
                                                                                    <div class="mlbb-card-meta">
                                                                                        <span>FINAL {{ strtoupper($wave->label) }}</span>
                                                                                        <span class="mlbb-bo-pill">BO1</span>
                                                                                    </div>
                                                                                    <div class="mlbb-team-row {{ $t1Win ? 'is-winner' : ($t2Win ? 'is-loser' : '') }}">
                                                                                        <div class="mlbb-team-info">
                                                                                            <span class="mlbb-team-tag">{{ strtoupper(substr($t1Name, 0, 2)) }}</span>
                                                                                            <span class="mlbb-team-name">{{ $t1Name }}</span>
                                                                                        </div>
                                                                                        <span class="mlbb-team-score">{{ $wm->status === 'bye' && $t1Win ? 'SEED' : ($wm->score1 ?? '-') }}</span>
                                                                                    </div>
                                                                                    <div class="mlbb-team-row {{ $t2Win ? 'is-winner' : ($t1Win ? 'is-loser' : '') }}">
                                                                                        <div class="mlbb-team-info">
                                                                                            <span class="mlbb-team-tag">{{ $wm->status === 'bye' ? 'BY' : strtoupper(substr($t2Name, 0, 2)) }}</span>
                                                                                            <span class="mlbb-team-name">{{ $t2Name }}</span>
                                                                                        </div>
                                                                                        <span class="mlbb-team-score">{{ $wm->status === 'bye' ? '-' : ($wm->score2 ?? '-') }}</span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        @endforeach
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        @endforeach

                                                        <div class="mlbb-col mlbb-col--champion">
                                                            <div class="mlbb-col-head">
                                                                <div class="mlbb-col-head-title">TIKET PLAYOFF</div>
                                                                <div class="mlbb-col-head-sub">Juara {{ $wave->label }}</div>
                                                            </div>
                                                            <div class="mlbb-col-body">
                                                                <div class="mlbb-slot has-in">
                                                                    <div class="mlbb-champion-box">
                                                                        <i class="fa-solid fa-ticket text-warning fs-24 mb-1"></i>
                                                                        <div class="fs-11 text-uppercase text-warning fw-bold">Lolos Playoff</div>
                                                                        <div class="fs-14 text-white fw-bold mt-1">
                                                                            {{ $wave->winner_team?->name ?? $waveFinalMatch?->winner?->name ?? 'Menunggu Juara' }}
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Bracket Pertandingan Playoff (10 Pemenang Wave -> BO3, Semifinal BO5, Final BO7) -->
                    <div class="details-common-box white-bg rounded-4 wow fadeInUp" data-wow-delay="0.4s">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
                            <div>
                                <h4 class="text-black fw-semibold mb-1">Bracket Babak Playoff (10 Pemenang Wave)</h4>
                                <span class="fs-14 text-clr">
                                    Dimulai setelah jeda 1 hari &bull; Playoff BO3 &bull; Semifinal BO5 &bull; Grand Final BO7
                                </span>
                            </div>
                            @if ($tournament->is_bracket_published)
                                <span class="badge bg-success fs-13 px-3 py-2 rounded-pill">Dipublikasikan</span>
                            @else
                                <span class="badge bg-secondary fs-13 px-3 py-2 rounded-pill">Menunggu Wave / Publikasi</span>
                            @endif
                        </div>

                        @if ($tournament->is_bracket_published && $matchesByRound->count() > 0)
                            @php
                                $sortedPlayoffRounds = $matchesByRound->sortKeys();
                                $playoffRoundKeys = $sortedPlayoffRounds->keys()->values();
                                $mStatusLabels = [
                                    'pending' => 'WAIT',
                                    'scheduled' => 'JADWAL',
                                    'completed' => 'FINAL',
                                    'bye' => 'BYE',
                                    'walkover' => 'WO',
                                ];
                            @endphp
                            <div class="mlbb-arena-wrap">
                                <div class="mlbb-tree">
                                    @foreach ($playoffRoundKeys as $rIdx => $round)
                                        @php
                                            $roundMatches = $sortedPlayoffRounds->get($round)->sortBy('match_number')->values();
                                            $hasPrev = $rIdx > 0;
                                            $hasNext = $rIdx < ($playoffRoundKeys->count() - 1);
                                            $sampleFmt = $roundMatches->first()->format_meta ?? [
                                                'stage_label' => 'Playoff Ronde ' . $round,
                                                'bo_label' => 'Best of 3 (BO3)',
                                                'bo_code' => 'BO3',
                                                'win_target' => 2,
                                            ];
                                        @endphp
                                        <div class="mlbb-col">
                                            <div class="mlbb-col-head">
                                                <div class="mlbb-col-head-title">{{ $sampleFmt['stage_label'] }}</div>
                                                <div class="mlbb-col-head-sub">{{ $sampleFmt['bo_label'] }} &bull; {{ $sampleFmt['win_target'] }} Win</div>
                                            </div>
                                            <div class="mlbb-col-body">
                                                @if ($hasNext && $roundMatches->count() >= 2)
                                                    @foreach ($roundMatches->chunk(2) as $pair)
                                                        @php $pairItems = $pair->values(); @endphp
                                                        <div class="mlbb-pair">
                                                            @foreach ($pairItems as $pIdx => $match)
                                                                @php
                                                                    $slotConn = $pIdx === 0 ? 'mlbb-slot--top' : 'mlbb-slot--bottom';
                                                                    $mFmt = $match->format_meta ?? $sampleFmt;
                                                                    $t1Win = $match->winner_id && (int) $match->winner_id === (int) $match->team1_id;
                                                                    $t2Win = $match->winner_id && (int) $match->winner_id === (int) $match->team2_id;
                                                                    $t1Name = $match->team1->name ?? 'Pemenang Wave / TBD';
                                                                    $t2Name = $match->team2->name ?? ($match->status === 'bye' ? 'DIRECT SEED (BYE)' : 'Pemenang Wave / TBD');
                                                                @endphp
                                                                <div class="mlbb-slot {{ $hasPrev ? 'has-in' : '' }} {{ $slotConn }}">
                                                                    <div class="mlbb-card {{ $match->status === 'bye' ? 'mlbb-card--bye' : '' }}">
                                                                        <div class="mlbb-card-meta">
                                                                            <span>M#{{ $match->match_number }} &bull; {{ $mStatusLabels[$match->status] ?? strtoupper($match->status) }}</span>
                                                                            <span class="mlbb-bo-pill">{{ $mFmt['bo_code'] }}</span>
                                                                        </div>
                                                                        <div class="mlbb-team-row {{ $t1Win ? 'is-winner' : ($t2Win ? 'is-loser' : '') }}">
                                                                            <div class="mlbb-team-info">
                                                                                <span class="mlbb-team-tag">{{ strtoupper(substr($t1Name, 0, 2)) }}</span>
                                                                                <span class="mlbb-team-name">{{ $t1Name }}</span>
                                                                            </div>
                                                                            <span class="mlbb-team-score">{{ $match->status === 'bye' && $t1Win ? 'SEED' : ($match->status === 'walkover' && $t1Win ? 'WO' : ($match->score1 ?? '-')) }}</span>
                                                                        </div>
                                                                        <div class="mlbb-team-row {{ $t2Win ? 'is-winner' : ($t1Win ? 'is-loser' : '') }}">
                                                                            <div class="mlbb-team-info">
                                                                                <span class="mlbb-team-tag">{{ $match->status === 'bye' ? 'BY' : strtoupper(substr($t2Name, 0, 2)) }}</span>
                                                                                <span class="mlbb-team-name">{{ $t2Name }}</span>
                                                                            </div>
                                                                            <span class="mlbb-team-score">{{ $match->status === 'bye' ? '-' : ($match->status === 'walkover' && $t2Win ? 'WO' : ($match->score2 ?? '-')) }}</span>
                                                                        </div>
                                                                        @if ($match->scheduled_at)
                                                                            <div class="mlbb-card-foot">
                                                                                <span><i class="fa-regular fa-clock me-1"></i>{{ \Carbon\Carbon::parse($match->scheduled_at)->translatedFormat('d M Y, H:i') }}</span>
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endforeach
                                                @else
                                                    @foreach ($roundMatches as $match)
                                                        @php
                                                            $mFmt = $match->format_meta ?? $sampleFmt;
                                                            $t1Win = $match->winner_id && (int) $match->winner_id === (int) $match->team1_id;
                                                            $t2Win = $match->winner_id && (int) $match->winner_id === (int) $match->team2_id;
                                                            $t1Name = $match->team1->name ?? 'Pemenang SF 1';
                                                            $t2Name = $match->team2->name ?? 'Pemenang SF 2';
                                                        @endphp
                                                        <div class="mlbb-slot {{ $hasPrev ? 'has-in' : '' }} mlbb-slot--final">
                                                            <div class="mlbb-card mlbb-card--grandfinal">
                                                                <div class="mlbb-card-meta">
                                                                    <span class="text-warning fw-bold"><i class="fa-solid fa-trophy me-1"></i>GRAND FINAL</span>
                                                                    <span class="mlbb-bo-pill">{{ $mFmt['bo_code'] }}</span>
                                                                </div>
                                                                <div class="mlbb-team-row {{ $t1Win ? 'is-winner' : ($t2Win ? 'is-loser' : '') }}">
                                                                    <div class="mlbb-team-info">
                                                                        <span class="mlbb-team-tag">{{ strtoupper(substr($t1Name, 0, 2)) }}</span>
                                                                        <span class="mlbb-team-name">{{ $t1Name }}</span>
                                                                    </div>
                                                                    <span class="mlbb-team-score">{{ $match->score1 ?? '-' }}</span>
                                                                </div>
                                                                <div class="mlbb-team-row {{ $t2Win ? 'is-winner' : ($t1Win ? 'is-loser' : '') }}">
                                                                    <div class="mlbb-team-info">
                                                                        <span class="mlbb-team-tag">{{ strtoupper(substr($t2Name, 0, 2)) }}</span>
                                                                        <span class="mlbb-team-name">{{ $t2Name }}</span>
                                                                    </div>
                                                                    <span class="mlbb-team-score">{{ $match->score2 ?? '-' }}</span>
                                                                </div>
                                                                @if ($match->scheduled_at)
                                                                    <div class="mlbb-card-foot">
                                                                        <span><i class="fa-regular fa-clock me-1"></i>{{ \Carbon\Carbon::parse($match->scheduled_at)->translatedFormat('d M Y, H:i') }}</span>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach

                                    <!-- Kolom Champion / Juara 1 Event -->
                                    <div class="mlbb-col mlbb-col--champion">
                                        <div class="mlbb-col-head">
                                            <div class="mlbb-col-head-title">CHAMPION</div>
                                            <div class="mlbb-col-head-sub">Juara 1 Event MLBB</div>
                                        </div>
                                        <div class="mlbb-col-body">
                                            <div class="mlbb-slot has-in">
                                                <div class="mlbb-champion-box">
                                                    <i class="fa-solid fa-crown text-warning fs-28 mb-1"></i>
                                                    <div class="fs-11 text-uppercase text-warning fw-bold">Champion / Juara 1</div>
                                                    <div class="fs-16 text-white fw-bold mt-1 mb-1">
                                                        {{ $finalMatch?->winner?->name ?? 'Menunggu Grand Final' }}
                                                    </div>
                                                    <span class="fs-11 text-light opacity-75">{{ $tournament->name }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @if ($thirdPlaceMatch)
                                    @php
                                        $tpFmt = $thirdPlaceMatch->format_meta ?? [
                                            'bo_label' => 'Best of 5 (BO5)',
                                            'bo_code' => 'BO5',
                                        ];
                                        $tp1Win = $thirdPlaceMatch->winner_id && (int) $thirdPlaceMatch->winner_id === (int) $thirdPlaceMatch->team1_id;
                                        $tp2Win = $thirdPlaceMatch->winner_id && (int) $thirdPlaceMatch->winner_id === (int) $thirdPlaceMatch->team2_id;
                                        $tp1Name = $thirdPlaceMatch->team1->name ?? 'Kalah Semifinal 1';
                                        $tp2Name = $thirdPlaceMatch->team2->name ?? 'Kalah Semifinal 2';
                                    @endphp
                                    <div class="mlbb-third-wrap">
                                        <div class="mlbb-third-box">
                                            <div class="mlbb-card">
                                                <div class="mlbb-card-meta">
                                                    <span class="text-info fw-bold"><i class="fa-solid fa-medal me-1"></i>PEREBUTAN JUARA 3 &bull; {{ $tpFmt['bo_label'] }}</span>
                                                    <span class="mlbb-bo-pill">{{ $tpFmt['bo_code'] }}</span>
                                                </div>
                                                <div class="mlbb-team-row {{ $tp1Win ? 'is-winner' : ($tp2Win ? 'is-loser' : '') }}">
                                                    <div class="mlbb-team-info">
                                                        <span class="mlbb-team-tag">{{ strtoupper(substr($tp1Name, 0, 2)) }}</span>
                                                        <span class="mlbb-team-name">{{ $tp1Name }}</span>
                                                    </div>
                                                    <span class="mlbb-team-score">{{ $thirdPlaceMatch->score1 ?? '-' }}</span>
                                                </div>
                                                <div class="mlbb-team-row {{ $tp2Win ? 'is-winner' : ($tp1Win ? 'is-loser' : '') }}">
                                                    <div class="mlbb-team-info">
                                                        <span class="mlbb-team-tag">{{ strtoupper(substr($tp2Name, 0, 2)) }}</span>
                                                        <span class="mlbb-team-name">{{ $tp2Name }}</span>
                                                    </div>
                                                    <span class="mlbb-team-score">{{ $thirdPlaceMatch->score2 ?? '-' }}</span>
                                                </div>
                                                @if ($thirdPlaceMatch->scheduled_at)
                                                    <div class="mlbb-card-foot">
                                                        <span><i class="fa-regular fa-clock me-1"></i>{{ \Carbon\Carbon::parse($thirdPlaceMatch->scheduled_at)->translatedFormat('d M Y, H:i') }}</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="bg-gray-10 rounded-3 p-4 text-center">
                                <i class="fa-solid fa-sitemap fs-30 text-clr mb-2 d-block"></i>
                                <p class="text-clr fs-15 mb-0">
                                    Bracket Playoff (10 pemenang Wave &bull; Playoff BO3, Semifinal BO5, Final BO7) akan tampil di sini setelah bagan dipublikasikan oleh panitia.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Sidebar Kanan: Status Akun, Aksi Daftar & Ringkasan Tiket Playoff -->
                <div class="col-lg-4">
                    <div class="d-flex flex-column gap-4">
                        <!-- Card Pendaftaran & Status Anda -->
                        <div class="details-common-box white-bg rounded-4 wow fadeInUp" data-wow-delay="0.3s">
                            <div class="thumb rounded-3 overflow-hidden mb-3">
                                <img src="{{ $heroThumb }}" alt="{{ $tournament->name }}" class="w-100 rounded-3">
                            </div>
                            <h5 class="text-black fw-semibold mb-2">Pendaftaran &amp; Status Anda</h5>
                            @if (!empty($userTournamentEntry))
                                <div class="bg-gray-10 rounded-3 p-3 mb-3 border">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="fs-13 text-clr">Tim Anda:</span>
                                        <span class="fs-14 fw-semibold text-black">{{ $userTournamentEntry->team_name }} ({{ $userTournamentEntry->team_role }})</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fs-13 text-clr">Status Daftar:</span>
                                        <span class="badge bg-dark rounded-pill">{{ ucfirst($userTournamentEntry->registration_status) }}</span>
                                    </div>
                                    @if ($userTournamentEntry->title)
                                        <div class="pt-2 border-top text-center">
                                            <span class="badge {{ $userTournamentEntry->is_podium ? 'theme-bg text-white' : 'bg-light text-dark border' }} rounded-pill px-3 py-2 fs-12">
                                                @if ($userTournamentEntry->is_podium)
                                                    <i class="fa-solid fa-crown me-1"></i>
                                                @endif
                                                Title: {{ $userTournamentEntry->title }}
                                            </span>
                                        </div>
                                    @endif
                                    <a href="{{ auth()->check() && auth()->user()->role === 'admin' ? route('admin.dashboard') : (Route::has('user.profile.edit') ? route('user.profile.edit') . '#riwayat' : route('dashboard')) }}" class="d-block text-center fs-13 theme-clr fw-semibold mt-2">
                                        Lihat Semua Riwayat &amp; Title di Profil &rarr;
                                    </a>
                                </div>
                            @endif
                            <p class="fs-14 text-clr mb-3">
                                @guest
                                    Silakan login sebagai peserta. Kapten tim dapat mendaftarkan tim MLBB (5 pemain accepted) untuk menempati slot Wave.
                                @else
                                    Pastikan roster tim Mobile Legends Anda berjumlah 5 anggota aktif (accepted) sebelum mendaftar ke Wave event ini.
                                @endguest
                            </p>
                            @if ($tournament->status === 'open')
                                @auth
                                    @php
                                        $detailCapTeam = auth()->user()->role === 'user'
                                            ? \App\Models\Team::where('captain_id', auth()->id())->first()
                                            : null;
                                        $existingCapReg = $detailCapTeam
                                            ? \App\Models\Registration::with('payment')
                                                ->where('tournament_id', $tournament->id)
                                                ->where('team_id', $detailCapTeam->id)
                                                ->first()
                                            : null;
                                    @endphp
                                    @if (!empty($eventBlacklistWarning))
                                        @php
                                            $warnMeta = $eventBlacklistWarning->severityMeta();
                                        @endphp
                                        <div class="alert {{ $warnMeta['landing_class'] ?? 'alert-danger' }} border rounded-3 mb-2 text-start fs-13">
                                            <strong class="d-block mb-1">{{ $warnMeta['short'] ?? 'Blacklist Event' }}</strong>
                                            <span class="d-block">{{ $eventBlacklistWarning->warning_message }}</span>
                                        </div>
                                        <button type="button" disabled
                                            class="btn btn-secondary rounded-pill w-100 justify-content-center opacity-75">
                                            Akun Diblokir dari Event Ini
                                        </button>
                                    @elseif ($detailCapTeam && empty($userTournamentEntry))
                                        <form action="{{ route('user.registrations.store', $tournament->id) }}" method="POST">
                                            @csrf
                                            <div class="mb-2">
                                                <select name="wave_number" class="form-select form-select-sm rounded-pill">
                                                    <option value="">Auto Pilih Wave Tersedia</option>
                                                    @foreach ($wavesList as $wave)
                                                        <option value="{{ $wave->wave_number }}" {{ $wave->filled_count >= 10 ? 'disabled' : '' }}>
                                                            {{ $wave->label }} ({{ $wave->filled_count }}/10 Tim)
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <button type="submit" class="theme-btn rounded-pill w-100 justify-content-center"
                                                onclick="return confirm('Daftarkan tim {{ $detailCapTeam->name }} ke {{ $tournament->name }}?')">
                                                @if (($tournament->event_type ?? 'free') === 'paid' && (int) ($tournament->registration_fee ?? 0) > 0)
                                                    Daftar &amp; Bayar (Rp {{ number_format((int) $tournament->registration_fee, 0, ',', '.') }})
                                                @else
                                                    Daftarkan Tim Sekarang
                                                @endif
                                            </button>
                                        </form>
                                    @elseif ($existingCapReg && $tournament->isPaid() && $existingCapReg->payment && $existingCapReg->payment->status !== 'paid')
                                        <a href="{{ route('user.payments.show', $existingCapReg->payment) }}"
                                            class="btn btn-warning text-dark fw-bold rounded-pill w-100 py-2 mb-2">
                                            Lanjutkan Pembayaran Sandbox ({{ strtoupper($existingCapReg->payment->status) }})
                                        </a>
                                        <a href="{{ $registerUrl }}" class="btn btn-sm btn-outline-dark rounded-pill w-100">
                                            Lihat di Menu Turnamen
                                        </a>
                                    @else
                                        <a href="{{ $registerUrl }}" class="theme-btn rounded-pill w-100 justify-content-center">
                                            @if (auth()->user()->role === 'admin')
                                                Kelola Event di Admin
                                            @elseif (!empty($userTournamentEntry))
                                                Lihat Status di Menu Turnamen
                                            @else
                                                Buat Tim di Menu Kelola Tim
                                            @endif
                                        </a>
                                    @endif
                                @else
                                    <a href="{{ $registerUrl }}" class="theme-btn rounded-pill w-100 justify-content-center">
                                        Login untuk Daftar Event
                                    </a>
                                @endauth
                            @else
                                <button type="button" disabled
                                    class="theme-btn btn-outline-blak rounded-pill w-100 justify-content-center opacity-75">
                                    Pendaftaran {{ $statusLabel }}
                                </button>
                            @endif
                        </div>

                        <!-- Ringkasan Status 10 Wave & Tiket Playoff -->
                        <div class="details-common-box white-bg rounded-4 wow fadeInUp" data-wow-delay="0.5s">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h5 class="text-black fw-semibold mb-0">Kuota 10 Wave &amp; Tiket Playoff</h5>
                                <span class="theme-bg text-white fs-12 fw-semibold px-2 py-1 rounded-pill">
                                    {{ $approvedCount }}/{{ $maxTeams }} Tim
                                </span>
                            </div>

                            <ul class="d-flex flex-column gap-2">
                                @foreach ($wavesList as $wave)
                                    <li class="d-flex align-items-center justify-content-between bg-gray-10 rounded-3 px-3 py-2">
                                        <div>
                                            <span class="fw-semibold text-black fs-14 d-block">
                                                {{ $wave->label }} <span class="fs-12 text-clr">(BO1)</span>
                                            </span>
                                            @if ($wave->winner_team)
                                                <span class="fs-12 text-success fw-semibold">
                                                    Tiket Playoff: {{ $wave->winner_team->name }}
                                                </span>
                                            @else
                                                <span class="fs-12 text-clr">
                                                    Terisi {{ $wave->filled_count }} / 10 Tim
                                                </span>
                                            @endif
                                        </div>
                                        @if ($wave->winner_team)
                                            <span class="badge bg-success fs-11">Lolos</span>
                                        @elseif ($wave->filled_count >= 10)
                                            <span class="badge bg-dark fs-11">Penuh</span>
                                        @else
                                            <span class="badge bg-warning text-dark fs-11">{{ 10 - $wave->filled_count }} Slot</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
