@extends('landing.layouts.app')

@section('title', 'Hasil Pertandingan | Arena E-Sports')

@section('content')
    <!-- Hero / Breadcrumb Section Start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('assets/landing/img/hero/breadcrumb-banner.jpg') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Hasil & Skor Pertandingan
                </h2>
                <ul class="breadcrumb align-items-center justify-content-center flex-wrap gap-3">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><i class="fa-solid fa-angle-right"></i></li>
                    <li>Hasil Pertandingan</li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('assets/landing/img/home-1/home-shape-start.png') }}" alt="shape"
            class="bread-shape-start position-absolute">
        <img src="{{ asset('assets/landing/img/home-1/home-shape-end.png') }}" alt="shape"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- Results Table Section Start -->
    <section class="teams-section fix section-padding position-relative">
        <div class="container">
            <!-- Filter Hasil -->
            <div class="details-common-box white-bg rounded-4 mb-5 wow fadeInUp" data-wow-delay=".2s">
                <form action="{{ route('results') }}" method="GET" class="row g-3 align-items-center">
                    <div class="col-lg-4 col-md-6">
                        <div class="search-area bg-gray-10 rounded-pill d-flex align-items-center py-2 px-3">
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Cari tim atau turnamen..." class="w-100 border-0 bg-transparent">
                            <button type="submit" class="border-0 bg-transparent">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <select name="game"
                            class="form-select bg-gray-10 rounded-pill py-2 px-4 border-0 fs-16 text-clr">
                            <option value="">Semua Divisi Game</option>
                            @if (isset($games) && count($games) > 0)
                                @foreach ($games as $game)
                                    <option value="{{ $game->id }}" {{ request('game') == $game->id ? 'selected' : '' }}>
                                        {{ $game->name }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <select name="tournament"
                            class="form-select bg-gray-10 rounded-pill py-2 px-4 border-0 fs-16 text-clr">
                            <option value="">Semua Turnamen</option>
                            @if (isset($tournaments) && count($tournaments) > 0)
                                @foreach ($tournaments as $tour)
                                    <option value="{{ $tour->id }}" {{ request('tournament') == $tour->id ? 'selected' : '' }}>
                                        {{ $tour->name }}
                                    </option>
                                @endforeach
                            @endif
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

            <div class="details-common-box white-bg rounded-4 wow fadeInUp" data-wow-delay=".3s">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
                    <div>
                        <h4 class="text-black fw-semibold mb-1">Rekap Hasil Pertandingan</h4>
                        <span class="fs-14 text-clr">Skor akhir (non-seri) serta kemenangan Walkover (WO) dari setiap babak</span>
                    </div>
                    <a href="{{ route('leaderboard') }}" class="theme-btn py-2 px-3 fs-14 rounded-pill">
                        Lihat Podium Juara <i class="fa-solid fa-trophy ms-1"></i>
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="black-bg text-white">
                            <tr>
                                <th class="py-3 px-3 fs-15 fw-semibold">Turnamen & Game</th>
                                <th class="py-3 px-3 fs-15 fw-semibold">Babak</th>
                                <th class="py-3 px-3 fs-15 fw-semibold text-end">Tim 1</th>
                                <th class="py-3 px-3 fs-15 fw-semibold text-center">Skor</th>
                                <th class="py-3 px-3 fs-15 fw-semibold">Tim 2</th>
                                <th class="py-3 px-3 fs-15 fw-semibold">Pemenang</th>
                                <th class="py-3 px-3 fs-15 fw-semibold text-end">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (isset($results) && count($results) > 0)
                                @foreach ($results as $match)
                                    @php
                                        $stageLabel = match ($match->match_type) {
                                            'final' => 'Grand Final',
                                            'third_place' => 'Perebutan Juara 3',
                                            default => 'Ronde ' . $match->round . ' (#' . $match->match_number . ')',
                                        };
                                    @endphp
                                    <tr>
                                        <td class="py-3 px-3">
                                            <span class="fw-semibold text-black d-block">{{ $match->tournament->name ?? '-' }}</span>
                                            <span class="fs-13 text-clr">{{ $match->tournament->game->name ?? '-' }}</span>
                                        </td>
                                        <td class="py-3 px-3">
                                            <span class="badge bg-dark rounded-pill px-3 py-2">{{ $stageLabel }}</span>
                                        </td>
                                        <td class="py-3 px-3 text-end {{ $match->winner_id == $match->team1_id ? 'fw-bold theme-clr' : 'text-black' }}">
                                            {{ $match->team1->name ?? 'TBD' }}
                                        </td>
                                        <td class="py-3 px-3 text-center">
                                            <span class="theme-bg text-white fw-bold px-3 py-1 rounded-2 fs-15">
                                                {{ $match->score1 ?? 0 }} - {{ $match->score2 ?? 0 }}
                                            </span>
                                        </td>
                                        <td class="py-3 px-3 {{ $match->winner_id == $match->team2_id ? 'fw-bold theme-clr' : 'text-black' }}">
                                            {{ $match->team2->name ?? 'TBD' }}
                                        </td>
                                        <td class="py-3 px-3 fw-semibold text-success">
                                            <i class="fa-solid fa-trophy me-1"></i>
                                            {{ $match->winner->name ?? '-' }}
                                        </td>
                                        <td class="py-3 px-3 text-end">
                                            @if ($match->status === 'walkover')
                                                <span class="badge bg-warning text-dark">Walkover (WO)</span>
                                            @else
                                                <span class="badge bg-success">Completed</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-clr">
                                        <i class="fa-solid fa-trophy fs-30 d-block mb-2"></i>
                                        Belum ada hasil pertandingan yang selesai saat ini.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                @if (isset($results) && method_exists($results, 'links'))
                    <div class="mt-4 d-flex justify-content-center">
                        {{ $results->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
