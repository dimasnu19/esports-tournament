@extends('landing.layouts.app')

@section('title', 'Hasil Pertandingan MLBB | Arena E-Sports')

@section('content')
    <!-- Hero / Breadcrumb Section Start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('assets/landing/img/hero/breadcrumb-banner.jpg') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Hasil &amp; Skor Pertandingan Mobile Legends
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
            <!-- Info Skema Skor Kemenangan -->
            <div class="details-common-box white-bg rounded-4 mb-4 wow fadeInUp" data-wow-delay=".15s">
                <div class="fs-14 text-clr">
                    <strong class="text-black">Target Skor Kemenangan:</strong>
                    Babak Wave <strong>BO1</strong> (1 Kemenangan) &bull;
                    Babak Playoff <strong>BO3</strong> (2 Kemenangan) &bull;
                    Semifinal <strong>BO5</strong> (3 Kemenangan) &bull;
                    Grand Final <strong>BO7</strong> (4 Kemenangan).
                </div>
            </div>

            <!-- Filter Hasil -->
            <div class="details-common-box white-bg rounded-4 mb-5 wow fadeInUp" data-wow-delay=".2s">
                <form action="{{ route('results') }}" method="GET" class="row g-3 align-items-center">
                    <div class="col-lg-4 col-md-6">
                        <div class="search-area bg-gray-10 rounded-pill d-flex align-items-center py-2 px-3">
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Cari tim atau nama event MLBB..." class="w-100 border-0 bg-transparent">
                            <button type="submit" class="border-0 bg-transparent">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <select name="tournament"
                            class="form-select bg-gray-10 rounded-pill py-2 px-4 border-0 fs-16 text-clr">
                            <option value="">Semua Event MLBB</option>
                            @if (isset($tournaments) && count($tournaments) > 0)
                                @foreach ($tournaments as $tour)
                                    <option value="{{ $tour->id }}" {{ request('tournament') == $tour->id ? 'selected' : '' }}>
                                        {{ $tour->name }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <select name="phase"
                            class="form-select bg-gray-10 rounded-pill py-2 px-4 border-0 fs-16 text-clr">
                            <option value="">Semua Babak &amp; Skema</option>
                            <option value="wave" {{ request('phase') == 'wave' ? 'selected' : '' }}>Babak Wave (BO1)</option>
                            <option value="playoff" {{ request('phase') == 'playoff' ? 'selected' : '' }}>Playoff (BO3)</option>
                            <option value="semifinal" {{ request('phase') == 'semifinal' ? 'selected' : '' }}>Semifinal (BO5)</option>
                            <option value="final" {{ request('phase') == 'final' ? 'selected' : '' }}>Grand Final (BO7)</option>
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
                        <span class="fs-14 text-clr">Mobile Legends: Bang Bang (5v5) &bull; Skor akhir serta kemenangan Walkover (WO)</span>
                    </div>
                    <a href="{{ route('leaderboard') }}" class="theme-btn py-2 px-3 fs-14 rounded-pill">
                        Lihat Podium Juara <i class="fa-solid fa-trophy ms-1"></i>
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="black-bg text-white">
                            <tr>
                                <th class="py-3 px-3 fs-15 fw-semibold">Event MLBB</th>
                                <th class="py-3 px-3 fs-15 fw-semibold">Babak &amp; Skema</th>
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
                                        $fmt = $match->format_meta ?? [
                                            'stage_label' => 'Playoff Ronde ' . ($match->round ?? 1),
                                            'bo_code' => 'BO3',
                                        ];
                                    @endphp
                                    <tr>
                                        <td class="py-3 px-3">
                                            <span class="fw-semibold text-black d-block">{{ $match->tournament->name ?? '-' }}</span>
                                            <span class="fs-13 text-clr">Mobile Legends: Bang Bang</span>
                                        </td>
                                        <td class="py-3 px-3">
                                            <span class="badge bg-dark rounded-pill px-3 py-1 me-1">{{ $fmt['stage_label'] }}</span>
                                            <span class="badge theme-bg text-white rounded-pill px-2 py-1">{{ $fmt['bo_code'] }}</span>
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
