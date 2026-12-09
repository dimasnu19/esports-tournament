@extends('landing.layouts.app')

@section('title', ($tournament->name ?? 'Detail Turnamen') . ' | Arena E-Sports')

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
        $startDate = $tournament->start_date
            ? \Carbon\Carbon::parse($tournament->start_date)->translatedFormat('d F Y')
            : '-';
        $deadline = $tournament->registration_deadline
            ? \Carbon\Carbon::parse($tournament->registration_deadline)->translatedFormat('d F Y')
            : '-';
        $approvedCount = $approvedRegistrations->count();
        $registerUrl = auth()->check()
            ? (Route::has('user.tournaments') ? route('user.tournaments') : route('dashboard'))
            : route('login');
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
                        <a href="{{ route('tournaments') }}">Turnamen</a>
                    </li>
                    <li><i class="fa-solid fa-angle-right"></i></li>
                    <li>Detail Turnamen</li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('assets/landing/img/home-1/home-shape-start.png') }}" alt="shape"
            class="bread-shape-start position-absolute">
        <img src="{{ asset('assets/landing/img/home-1/home-shape-end.png') }}" alt="shape"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- Detail Turnamen Start -->
    <section class="restaurant-hero fix section-padding position-relative">
        <div class="container">
            <div class="row g-4">
                <!-- Informasi Utama Turnamen -->
                <div class="col-lg-8">
                    <div class="details-common-box white-bg rounded-4 mb-4 wow fadeInUp" data-wow-delay="0.2s">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                            <span class="theme-bg text-white fs-14 fw-semibold px-3 py-1 rounded-pill">
                                {{ $statusLabel }}
                            </span>
                            <span class="fs-14 text-clr fw-semibold">
                                Format: Single Elimination Bracket
                            </span>
                        </div>

                        <h3 class="text-black fw-semibold mb-3">{{ $tournament->name }}</h3>

                        <div class="row g-3 mb-4">
                            <div class="col-sm-6 col-md-4">
                                <div class="bg-gray-10 rounded-3 p-3 h-100">
                                    <span class="fs-12 text-clr d-block">Divisi Game</span>
                                    <span class="fs-16 fw-semibold text-black">
                                        {{ $tournament->game->name ?? '-' }}
                                    </span>
                                    <span class="fs-12 theme-clr d-block">
                                        Wajib {{ $tournament->game->team_size ?? 5 }} Anggota/Tim
                                    </span>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-4">
                                <div class="bg-gray-10 rounded-3 p-3 h-100">
                                    <span class="fs-12 text-clr d-block">Kuota Tim Lolos</span>
                                    <span class="fs-16 fw-semibold text-black">
                                        {{ $approvedCount }} / {{ $tournament->max_teams }} Tim
                                    </span>
                                    <span class="fs-12 text-clr d-block">
                                        Minimal {{ $tournament->min_teams ?? 4 }} Tim
                                    </span>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-4">
                                <div class="bg-gray-10 rounded-3 p-3 h-100">
                                    <span class="fs-12 text-clr d-block">Biaya & Hadiah</span>
                                    <span class="fs-16 fw-semibold text-black">
                                        {{ $tournament->prize_info ?: 'Trophy & Sertifikat' }}
                                    </span>
                                    <span class="fs-12 text-success d-block">Pendaftaran Gratis (Rp0)</span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="bg-gray-10 rounded-3 p-3">
                                    <span class="fs-12 text-clr d-block">Batas Akhir Pendaftaran</span>
                                    <span class="fs-15 fw-semibold text-black">
                                        <i class="fa-regular fa-clock me-1"></i> {{ $deadline }}
                                    </span>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="bg-gray-10 rounded-3 p-3">
                                    <span class="fs-12 text-clr d-block">Tanggal Mulai Pertandingan</span>
                                    <span class="fs-15 fw-semibold text-black">
                                        <i class="fa-regular fa-calendar me-1"></i> {{ $startDate }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <h5 class="text-black fw-semibold mb-2">Deskripsi & Ketentuan Turnamen</h5>
                        <p class="black2-clr fs-16 mb-0">
                            {!! nl2br(e($tournament->description ?: 'Turnamen resmi menggunakan sistem gugur (Single Elimination). Pastikan seluruh anggota tim sudah berstatus accepted sesuai ukuran roster game sebelum kapten mendaftarkan tim.')) !!}
                        </p>
                    </div>

                    <!-- Bracket Pertandingan (Hanya jika is_bracket_published == true) -->
                    <div class="details-common-box white-bg rounded-4 wow fadeInUp" data-wow-delay="0.4s">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
                            <div>
                                <h4 class="text-black fw-semibold mb-1">Bracket Single Elimination</h4>
                                <span class="fs-14 text-clr">
                                    Progres bagan pertandingan dan perebutan juara ketiga
                                </span>
                            </div>
                            @if ($tournament->is_bracket_published)
                                <span class="badge bg-success fs-13 px-3 py-2 rounded-pill">Dipublikasikan</span>
                            @else
                                <span class="badge bg-secondary fs-13 px-3 py-2 rounded-pill">Belum Dipublikasikan</span>
                            @endif
                        </div>

                        @if ($tournament->is_bracket_published && $matchesByRound->count() > 0)
                            <div class="row g-4">
                                @foreach ($matchesByRound as $round => $roundMatches)
                                    @php
                                        $totalRounds = $matchesByRound->keys()->max();
                                        $roundLabel = $round == $totalRounds
                                            ? 'Grand Final'
                                            : ($round == $totalRounds - 1 ? 'Semifinal' : 'Ronde ' . $round);
                                    @endphp
                                    <div class="col-12">
                                        <h6 class="text-uppercase fw-bold theme-clr mb-3 border-bottom pb-2">
                                            {{ $roundLabel }}
                                        </h6>
                                        <div class="row g-3">
                                            @foreach ($roundMatches as $match)
                                                @php
                                                    $t1Name = $match->team1->name ?? ($match->status === 'bye' ? 'BYE' : 'TBD');
                                                    $t2Name = $match->team2->name ?? ($match->status === 'bye' ? 'BYE' : 'TBD');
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
                                                                Match #{{ $match->match_number }}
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
                                    <div class="col-12">
                                        <h6 class="text-uppercase fw-bold text-black mb-3 border-bottom pb-2">
                                            Perebutan Juara 3 (Third Place)
                                        </h6>
                                        <div class="border rounded-3 p-3 bg-gray-10">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="fs-12 fw-semibold text-clr">
                                                    Third Place Match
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
                                <p class="text-clr fs-16 mb-0">
                                    Bracket pertandingan akan tampil di sini setelah pendaftaran ditutup dan panitia mempublikasikan bagan resmi.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Sidebar Kanan: Aksi Daftar & Daftar Tim Lolos -->
                <div class="col-lg-4">
                    <div class="d-flex flex-column gap-4">
                        <!-- Card Aksi Pendaftaran -->
                        <div class="details-common-box white-bg rounded-4 wow fadeInUp" data-wow-delay="0.3s">
                            <div class="thumb rounded-3 overflow-hidden mb-3">
                                <img src="{{ $heroThumb }}" alt="{{ $tournament->name }}" class="w-100 rounded-3">
                            </div>
                            <h5 class="text-black fw-semibold mb-2">Pendaftaran Tim</h5>
                            <p class="fs-14 text-clr mb-3">
                                @guest
                                    Silakan login terlebih dahulu sebagai peserta. Hanya kapten tim yang dapat mendaftarkan tim pada turnamen berstatus Open Registration.
                                @else
                                    Pastikan tim Anda sesuai dengan divisi game dan jumlah anggota aktif ({{ $tournament->game->team_size ?? 5 }} pemain).
                                @endguest
                            </p>
                            @if ($tournament->status === 'open')
                                <a href="{{ $registerUrl }}"
                                    class="theme-btn rounded-pill w-100 justify-content-center">
                                    @guest
                                        Login untuk Daftar Turnamen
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

                        <!-- Daftar Tim Lolos (Approved) -->
                        <div class="details-common-box white-bg rounded-4 wow fadeInUp" data-wow-delay="0.5s">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h5 class="text-black fw-semibold mb-0">Tim Terdaftar (Lolos)</h5>
                                <span class="theme-bg text-white fs-12 fw-semibold px-2 py-1 rounded-pill">
                                    {{ $approvedCount }} Tim
                                </span>
                            </div>

                            @if ($approvedRegistrations->count() > 0)
                                <ul class="d-flex flex-column gap-2">
                                    @foreach ($approvedRegistrations as $idx => $reg)
                                        <li class="d-flex align-items-center justify-content-between bg-gray-10 rounded-3 px-3 py-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="fw-bold theme-clr fs-14">#{{ $idx + 1 }}</span>
                                                <div>
                                                    <span class="fw-semibold text-black fs-15 d-block">
                                                        {{ $reg->team->name ?? 'Tim #' . ($idx + 1) }}
                                                    </span>
                                                    <span class="fs-12 text-clr">
                                                        Kapten: {{ $reg->team->captain->nickname ?? ($reg->team->captain->name ?? '-') }}
                                                    </span>
                                                </div>
                                            </div>
                                            <span class="badge bg-success fs-11">Approved</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="fs-14 text-clr mb-0">Belum ada tim yang disetujui pada turnamen ini.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
