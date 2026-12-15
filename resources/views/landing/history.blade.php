@extends('landing.layouts.app')

@section('title', ($isOwnProfile ? 'Riwayat Event & Title Saya' : 'Riwayat Pemain: ' . ($profileUser->nickname ?? $profileUser->name)) . ' | Arena E-Sports')

@section('content')
    @php
        $displayName = $profileUser->name ?? 'Peserta Arena';
        $displayNick = $profileUser->nickname ?? null;
        $formAction = $isOwnProfile
            ? route('history')
            : route('player.history', $displayNick ?: $profileUser->id);
    @endphp

    <!-- Hero / Breadcrumb Section Start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('assets/landing/img/hero/breadcrumb-banner.png') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    {{ $isOwnProfile ? 'Riwayat Event & Title Juara' : 'Profil & Riwayat Pemain' }}
                </h2>
                <ul class="breadcrumb align-items-center justify-content-center flex-wrap gap-3">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><i class="fa-solid fa-angle-right"></i></li>
                    <li>{{ $isOwnProfile ? 'Riwayat Saya' : ($displayNick ?? $displayName) }}</li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('assets/landing/img/home-1/home-shape-start.png') }}" alt="shape"
            class="bread-shape-start position-absolute">
        <img src="{{ asset('assets/landing/img/home-1/home-shape-end.png') }}" alt="shape"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- Event History & Champion Titles Section Start -->
    <section class="teams-section fix section-padding position-relative">
        <div class="container position-relative z-1">
            @if (session('success'))
                <div class="alert alert-success rounded-3 mb-4" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Identitas Akun & Title Aktif -->
            <div class="details-common-box white-bg rounded-4 mb-4 wow fadeInUp" data-wow-delay=".2s">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="w-64px h-64px rounded-circle theme-bg text-white d-center fs-24 fw-bold">
                            {{ strtoupper(substr($displayNick ?: $displayName, 0, 1)) }}
                        </div>
                        <div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <h3 class="text-black fw-semibold mb-0">{{ $displayName }}</h3>
                                @if ($displayNick)
                                    <span class="badge bg-dark rounded-pill px-3 py-1 fs-13">
                                        {{ '@' . $displayNick }}
                                    </span>
                                @endif
                                @if ($stats['total_titles'] > 0)
                                    <span class="theme-bg text-white rounded-pill px-3 py-1 fs-13 fw-semibold">
                                        <i class="fa-solid fa-crown me-1"></i> {{ $stats['total_titles'] }} Title Juara
                                    </span>
                                @endif
                            </div>
                            <p class="text-clr fs-14 mb-0">
                                {{ $isOwnProfile ? $profileUser->email : 'Rekam jejak keikutsertaan turnamen & pencapaian podium resmi' }}
                            </p>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('tournaments') }}" class="theme-btn rounded-pill py-2 px-4 fs-14">
                            Cari Turnamen <i class="fa-solid fa-arrow-right ms-1"></i>
                        </a>
                        <a href="{{ route('leaderboard') }}" class="theme-btn btn-outline-blak rounded-pill py-2 px-4 fs-14">
                            Lihat Leaderboard
                        </a>
                    </div>
                </div>

                @if ($titles->count() > 0)
                    <div class="mt-4 pt-3 border-top">
                        <span class="fs-13 fw-semibold text-clr text-uppercase d-block mb-2">
                            Koleksi Title Event yang Dimiliki:
                        </span>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($titles as $t)
                                @php
                                    $pillClass = match ($t->placement) {
                                        1 => 'theme-bg text-white',
                                        2 => 'bg-dark text-white',
                                        3 => 'theme2-bg text-black',
                                        default => 'bg-secondary text-white',
                                    };
                                    $iconClass = match ($t->placement) {
                                        1 => 'fa-crown',
                                        2 => 'fa-medal',
                                        default => 'fa-award',
                                    };
                                @endphp
                                <a href="{{ route('tournaments.show', $t->tournament_id) }}"
                                    class="d-inline-flex align-items-center gap-2 rounded-pill px-3 py-1 fs-13 fw-semibold {{ $pillClass }}">
                                    <i class="fa-solid {{ $iconClass }}"></i>
                                    {{ $t->title }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Ringkasan Statistik Keikutsertaan & Juara -->
            <div class="row g-3 mb-4 wow fadeInUp" data-wow-delay=".3s">
                <div class="col-6 col-lg-3">
                    <div class="details-common-box white-bg rounded-4 text-center h-100 py-4">
                        <span class="fs-14 text-clr d-block mb-1">Event Diikuti</span>
                        <h2 class="fw-bold text-black mb-0">{{ $stats['total_events'] }}</h2>
                        <span class="fs-12 text-clr">{{ $stats['approved_events'] }} Terverifikasi</span>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="details-common-box white-bg rounded-4 text-center h-100 py-4">
                        <span class="fs-14 text-clr d-block mb-1">Juara 1</span>
                        <h2 class="fw-bold theme-clr mb-0">{{ $stats['champion_count'] }}</h2>
                        <span class="fs-12 text-clr"><i class="fa-solid fa-crown me-1"></i>Champion</span>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="details-common-box white-bg rounded-4 text-center h-100 py-4">
                        <span class="fs-14 text-clr d-block mb-1">Juara 2</span>
                        <h2 class="fw-bold text-black mb-0">{{ $stats['runner_up_count'] }}</h2>
                        <span class="fs-12 text-clr"><i class="fa-solid fa-medal me-1"></i>Runner-Up</span>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="details-common-box white-bg rounded-4 text-center h-100 py-4">
                        <span class="fs-14 text-clr d-block mb-1">Juara 3</span>
                        <h2 class="fw-bold text-black mb-0">{{ $stats['third_place_count'] }}</h2>
                        <span class="fs-12 text-clr"><i class="fa-solid fa-award me-1"></i>Third Place</span>
                    </div>
                </div>
            </div>

            <!-- Showcase Title Juara 1, 2, 3 -->
            @if ($titles->count() > 0)
                <div class="details-common-box white-bg rounded-4 mb-4 wow fadeInUp" data-wow-delay=".35s">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
                        <div>
                            <h4 class="text-black fw-semibold mb-1">Penghargaan & Title Podium</h4>
                            <span class="fs-14 text-clr">Title resmi yang diraih saat menempati peringkat 1, 2, atau 3 pada event selesai</span>
                        </div>
                    </div>

                    <div class="row g-3">
                        @foreach ($titles as $titleItem)
                            @php
                                $badgeColor = match ($titleItem->placement) {
                                    1 => 'theme-bg text-white',
                                    2 => 'bg-dark text-white',
                                    default => 'theme2-bg text-black',
                                };
                                $rankIcon = match ($titleItem->placement) {
                                    1 => 'fa-crown',
                                    2 => 'fa-medal',
                                    default => 'fa-award',
                                };
                            @endphp
                            <div class="col-md-6 col-lg-4">
                                <div class="border rounded-4 p-4 bg-gray-10 h-100 d-flex flex-column justify-content-between">
                                    <div>
                                        <span class="d-inline-flex align-items-center gap-2 rounded-pill px-3 py-1 fs-13 fw-semibold mb-3 {{ $badgeColor }}">
                                            <i class="fa-solid {{ $rankIcon }}"></i>
                                            {{ $titleItem->short_title }}
                                        </span>
                                        <h5 class="fw-semibold text-black mb-1">
                                            <a href="{{ route('tournaments.show', $titleItem->tournament_id) }}" class="text-black link-effect">
                                                {{ $titleItem->tournament_name }}
                                            </a>
                                        </h5>
                                        <p class="fs-14 text-clr mb-2">
                                            {{ $titleItem->game_name }} &bull; Tim: <strong class="text-black">{{ $titleItem->team_name }}</strong> ({{ $titleItem->team_role }})
                                        </p>
                                    </div>
                                    <div class="pt-2 border-top d-flex align-items-center justify-content-between fs-13">
                                        <span class="text-clr">
                                            {{ $titleItem->start_date ? \Carbon\Carbon::parse($titleItem->start_date)->translatedFormat('d M Y') : '-' }}
                                        </span>
                                        @if ($titleItem->match_score)
                                            <span class="fw-semibold theme-clr">Skor Akhir: {{ $titleItem->match_score }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Tabel Riwayat Lengkap Mengikuti Event -->
            <div class="details-common-box white-bg rounded-4 wow fadeInUp" data-wow-delay=".4s">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                    <div>
                        <h4 class="text-black fw-semibold mb-1">Riwayat Mengikuti Event</h4>
                        <span class="fs-14 text-clr">Seluruh event turnamen yang pernah didaftarkan atau diikuti bersama tim</span>
                    </div>

                    <form action="{{ $formAction }}" method="GET" class="d-flex align-items-center gap-2">
                        <select name="filter" onchange="this.form.submit()"
                            class="form-select bg-gray-10 rounded-pill py-2 px-4 border-0 fs-14 text-clr">
                            <option value="">Semua Riwayat</option>
                            <option value="podium" {{ $filter === 'podium' ? 'selected' : '' }}>Juara 1, 2 & 3 Saja</option>
                            <option value="approved" {{ $filter === 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="pending" {{ $filter === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="completed" {{ $filter === 'completed' ? 'selected' : '' }}>Event Selesai</option>
                            <option value="rejected" {{ $filter === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            <option value="disqualified" {{ $filter === 'disqualified' ? 'selected' : '' }}>Disqualified</option>
                        </select>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="black-bg text-white">
                            <tr>
                                <th class="py-3 px-3 fs-15 fw-semibold">Event / Turnamen</th>
                                <th class="py-3 px-3 fs-15 fw-semibold">Tim & Peran</th>
                                <th class="py-3 px-3 fs-15 fw-semibold">Tanggal Mulai</th>
                                <th class="py-3 px-3 fs-15 fw-semibold">Status Daftar</th>
                                <th class="py-3 px-3 fs-15 fw-semibold">Title / Pencapaian</th>
                                <th class="py-3 px-3 fs-15 fw-semibold text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($histories->count() > 0)
                                @foreach ($histories as $item)
                                    @php
                                        $regBadge = match ($item->registration_status) {
                                            'approved' => 'bg-success',
                                            'pending' => 'bg-warning text-dark',
                                            'rejected' => 'bg-secondary',
                                            'disqualified' => 'bg-danger',
                                            default => 'bg-dark',
                                        };
                                        $regLabel = match ($item->registration_status) {
                                            'approved' => 'Approved',
                                            'pending' => 'Pending',
                                            'rejected' => 'Rejected',
                                            'disqualified' => 'Disqualified',
                                            default => ucfirst($item->registration_status),
                                        };
                                        $tourLabel = match ($item->tournament_status) {
                                            'open' => 'Open Registration',
                                            'closed' => 'Pendaftaran Ditutup',
                                            'ongoing' => 'Sedang Berlangsung',
                                            'completed' => 'Selesai',
                                            default => ucfirst($item->tournament_status),
                                        };
                                    @endphp
                                    <tr>
                                        <td class="py-3 px-3">
                                            <a href="{{ route('tournaments.show', $item->tournament_id) }}"
                                                class="fw-semibold text-black link-effect d-block">
                                                {{ $item->tournament_name }}
                                            </a>
                                            <span class="fs-13 text-clr">{{ $item->game_name }} &bull; {{ $tourLabel }}</span>
                                        </td>
                                        <td class="py-3 px-3">
                                            <span class="fw-semibold text-black d-block">{{ $item->team_name }}</span>
                                            <span class="fs-12 text-clr">Peran: {{ $item->team_role }}</span>
                                        </td>
                                        <td class="py-3 px-3 text-clr">
                                            {{ $item->start_date ? \Carbon\Carbon::parse($item->start_date)->translatedFormat('d M Y') : '-' }}
                                        </td>
                                        <td class="py-3 px-3">
                                            <span class="badge {{ $regBadge }} rounded-pill px-3 py-1">
                                                {{ $regLabel }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-3">
                                            @if ($item->placement === 1)
                                                <span class="badge theme-bg text-white rounded-pill px-3 py-2 fs-12">
                                                    <i class="fa-solid fa-crown me-1"></i> {{ $item->title }}
                                                </span>
                                            @elseif ($item->placement === 2)
                                                <span class="badge bg-dark text-white rounded-pill px-3 py-2 fs-12">
                                                    <i class="fa-solid fa-medal me-1"></i> {{ $item->title }}
                                                </span>
                                            @elseif ($item->placement === 3)
                                                <span class="badge theme2-bg text-black rounded-pill px-3 py-2 fs-12">
                                                    <i class="fa-solid fa-award me-1"></i> {{ $item->title }}
                                                </span>
                                            @elseif ($item->short_title === 'Pernah Mengikuti')
                                                <span class="badge bg-light text-dark border rounded-pill px-3 py-1 fs-12">
                                                    <i class="fa-solid fa-check-circle text-success me-1"></i> Pernah Mengikuti
                                                </span>
                                            @elseif ($item->registration_status === 'approved')
                                                <span class="badge bg-light text-dark border rounded-pill px-3 py-1 fs-12">
                                                    Peserta Aktif
                                                </span>
                                            @else
                                                <span class="text-clr fs-13">-</span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-3 text-end">
                                            <a href="{{ route('tournaments.show', $item->tournament_id) }}"
                                                class="theme-btn btn-outline-blak py-1 px-3 fs-13 rounded-pill">
                                                Detail Event
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-clr">
                                        <i class="fa-solid fa-trophy fs-30 d-block mb-2"></i>
                                        Belum ada riwayat keikutsertaan event untuk akun ini.
                                        <div class="mt-3">
                                            <a href="{{ route('tournaments') }}" class="theme-btn rounded-pill py-2 px-4 fs-14">
                                                Lihat Turnamen Terbuka
                                            </a>
                                        </div>
                                    </td>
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
