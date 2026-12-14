@extends('landing.layouts.app')

@section('title', ($tournament->name ?? 'Detail Event Mobile Legends') . ' | Arena E-Sports')

@section('content')
    @php
        $statusLabels = [
            'open' => 'Open Registration',
            'closed' => 'Pendaftaran Ditutup',
            'ongoing' => 'Sedang Berlangsung',
            'completed' => 'Selesai',
        ];
        $statusLabel = $statusLabels[$tournament->status] ?? ucfirst($tournament->status);
        $heroThumb = !empty($tournament->game?->logo)
            ? asset('storage/' . $tournament->game->logo)
            : asset('assets/landing/img/inner/restaurant-hero.jpg');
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
            ? (Route::has('user.tournaments') ? route('user.tournaments') : route('dashboard'))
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
        style="background-image: url({{ asset('assets/landing/img/hero/breadcrumb-banner.jpg') }});">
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
                                    <span class="fs-12 text-success d-block">Pendaftaran Gratis (Rp0)</span>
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
                                            <div class="mt-3 pt-3 border-top">
                                                <span class="fs-13 fw-semibold text-black d-block mb-2">
                                                    Pertandingan {{ $wave->label }} (Best of 1):
                                                </span>
                                                <div class="row g-2">
                                                    @foreach ($thisWaveMatches as $wm)
                                                        <div class="col-md-6">
                                                            <div class="bg-white border rounded-3 p-2 fs-13 d-flex justify-content-between align-items-center">
                                                                <span>{{ $wm->team1->name ?? 'TBD' }} vs {{ $wm->team2->name ?? 'BYE' }}</span>
                                                                <span class="fw-bold theme-clr">{{ $wm->score1 ?? '-' }} : {{ $wm->score2 ?? '-' }}</span>
                                                            </div>
                                                        </div>
                                                    @endforeach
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
                            <div class="row g-4">
                                @foreach ($matchesByRound as $round => $roundMatches)
                                    @php
                                        $sampleFmt = $roundMatches->first()->format_meta ?? [
                                            'stage_label' => 'Playoff Ronde ' . $round,
                                            'bo_label' => 'Best of 3 (BO3)',
                                            'bo_code' => 'BO3',
                                            'win_target' => 2,
                                        ];
                                    @endphp
                                    <div class="col-12">
                                        <div class="d-flex flex-wrap align-items-center justify-content-between border-bottom pb-2 mb-3">
                                            <h6 class="text-uppercase fw-bold theme-clr mb-0">
                                                {{ $sampleFmt['stage_label'] }}
                                            </h6>
                                            <span class="badge bg-dark rounded-pill px-3 py-1 fs-12">
                                                {{ $sampleFmt['bo_label'] }} &bull; Target {{ $sampleFmt['win_target'] }} Kemenangan
                                            </span>
                                        </div>
                                        <div class="row g-3">
                                            @foreach ($roundMatches as $match)
                                                @php
                                                    $t1Name = $match->team1->name ?? ($match->status === 'bye' ? 'BYE' : 'Pemenang Wave / TBD');
                                                    $t2Name = $match->team2->name ?? ($match->status === 'bye' ? 'BYE' : 'Pemenang Wave / TBD');
                                                    $mFmt = $match->format_meta ?? $sampleFmt;
                                                    $mStatusLabels = [
                                                        'pending' => 'Menunggu',
                                                        'scheduled' => 'Terjadwal',
                                                        'completed' => 'Selesai',
                                                        'bye' => 'Bye (Lolos Otomatis)',
                                                        'walkover' => 'Walkover (WO)',
                                                    ];
                                                @endphp
                                                <div class="col-md-6">
                                                    <div class="border rounded-3 p-3 bg-gray-10 h-100">
                                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                                            <span class="fs-12 fw-semibold text-clr">
                                                                Match #{{ $match->match_number }} ({{ $mFmt['bo_code'] }})
                                                                @if ($match->scheduled_at)
                                                                    &bull; {{ \Carbon\Carbon::parse($match->scheduled_at)->translatedFormat('d M, H:i') }}
                                                                @endif
                                                            </span>
                                                            <span class="badge bg-dark fs-11">
                                                                {{ $mStatusLabels[$match->status] ?? ucfirst($match->status) }}
                                                            </span>
                                                        </div>
                                                        <div class="d-flex justify-content-between align-items-center py-1 px-2 rounded-2 mb-1 {{ $match->winner_id && $match->winner_id == $match->team1_id ? 'bg-white border border-success' : 'bg-white' }}">
                                                            <span class="fs-14 fw-semibold text-black">{{ $t1Name }}</span>
                                                            <span class="fs-14 fw-bold theme-clr">{{ $match->score1 ?? '-' }}</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between align-items-center py-1 px-2 rounded-2 {{ $match->winner_id && $match->winner_id == $match->team2_id ? 'bg-white border border-success' : 'bg-white' }}">
                                                            <span class="fs-14 fw-semibold text-black">{{ $t2Name }}</span>
                                                            <span class="fs-14 fw-bold theme-clr">{{ $match->score2 ?? '-' }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach

                                @if ($thirdPlaceMatch)
                                    @php
                                        $tpFmt = $thirdPlaceMatch->format_meta ?? [
                                            'bo_label' => 'Best of 5 (BO5)',
                                            'bo_code' => 'BO5',
                                        ];
                                    @endphp
                                    <div class="col-12">
                                        <div class="d-flex flex-wrap align-items-center justify-content-between border-bottom pb-2 mb-3">
                                            <h6 class="text-uppercase fw-bold text-black mb-0">
                                                Perebutan Juara 3 (Third Place)
                                            </h6>
                                            <span class="badge bg-dark rounded-pill px-3 py-1 fs-12">
                                                {{ $tpFmt['bo_label'] }}
                                            </span>
                                        </div>
                                        <div class="border rounded-3 p-3 bg-gray-10">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="fs-12 fw-semibold text-clr">
                                                    Third Place ({{ $tpFmt['bo_code'] }})
                                                    @if ($thirdPlaceMatch->scheduled_at)
                                                        &bull; {{ \Carbon\Carbon::parse($thirdPlaceMatch->scheduled_at)->translatedFormat('d M, H:i') }}
                                                    @endif
                                                </span>
                                                <span class="badge bg-dark fs-11">
                                                    {{ ucfirst($thirdPlaceMatch->status) }}
                                                </span>
                                            </div>
                                            <div class="row g-2">
                                                <div class="col-sm-6">
                                                    <div class="d-flex justify-content-between align-items-center py-2 px-3 rounded-2 {{ $thirdPlaceMatch->winner_id && $thirdPlaceMatch->winner_id == $thirdPlaceMatch->team1_id ? 'bg-white border border-success' : 'bg-white' }}">
                                                        <span class="fs-14 fw-semibold text-black">{{ $thirdPlaceMatch->team1->name ?? 'Kalah Semifinal 1' }}</span>
                                                        <span class="fs-14 fw-bold theme-clr">{{ $thirdPlaceMatch->score1 ?? '-' }}</span>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="d-flex justify-content-between align-items-center py-2 px-3 rounded-2 {{ $thirdPlaceMatch->winner_id && $thirdPlaceMatch->winner_id == $thirdPlaceMatch->team2_id ? 'bg-white border border-success' : 'bg-white' }}">
                                                        <span class="fs-14 fw-semibold text-black">{{ $thirdPlaceMatch->team2->name ?? 'Kalah Semifinal 2' }}</span>
                                                        <span class="fs-14 fw-bold theme-clr">{{ $thirdPlaceMatch->score2 ?? '-' }}</span>
                                                    </div>
                                                </div>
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
                                    <a href="{{ route('history') }}" class="d-block text-center fs-13 theme-clr fw-semibold mt-2">
                                        Lihat Semua Riwayat &amp; Title &rarr;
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
                                <a href="{{ $registerUrl }}"
                                    class="theme-btn rounded-pill w-100 justify-content-center">
                                    @guest
                                        Login untuk Daftar Event
                                    @else
                                        Daftar di Dashboard Peserta
                                    @endguest
                                </a>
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
