@extends('landing.layouts.app')

@section('title', 'Jadwal Pertandingan MLBB | Arena E-Sports')

@section('content')
    <!-- Hero / Breadcrumb Section Start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('assets/landing/img/hero/breadcrumb-banner.jpg') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Jadwal Pertandingan Mobile Legends
                </h2>
                <ul class="breadcrumb align-items-center justify-content-center flex-wrap gap-3">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><i class="fa-solid fa-angle-right"></i></li>
                    <li>Jadwal Pertandingan</li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('assets/landing/img/home-1/home-shape-start.png') }}" alt="shape"
            class="bread-shape-start position-absolute">
        <img src="{{ asset('assets/landing/img/home-1/home-shape-end.png') }}" alt="shape"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- Schedule Table Section Start -->
    <section class="teams-section fix section-padding position-relative">
        <div class="container">
            <!-- Informasi Jeda 1 Hari & Skema Pertandingan -->
            <div class="details-common-box white-bg rounded-4 mb-4 wow fadeInUp" data-wow-delay=".15s">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div class="fs-14 text-clr">
                        <strong class="text-black">Aturan Jadwal &amp; Skema MLBB:</strong>
                        Babak 10 Wave (10 Tim/Wave) menggunakan <strong>BO1</strong> &bull;
                        Setelah seluruh Wave selesai berlaku <strong>Jeda 1 Hari</strong> sebelum Babak Playoff dimulai
                        (<strong>Playoff BO3</strong> &bull; <strong>Semifinal BO5</strong> &bull; <strong>Grand Final BO7</strong>).
                    </div>
                </div>
            </div>

            <!-- Filter Jadwal -->
            <div class="details-common-box white-bg rounded-4 mb-5 wow fadeInUp" data-wow-delay=".2s">
                <form action="{{ route('schedule') }}" method="GET" class="row g-3 align-items-center">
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
                            <option value="">Semua Event Aktif</option>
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
                        <h4 class="text-black fw-semibold mb-1">Daftar Jadwal Pertandingan Resmi</h4>
                        <span class="fs-14 text-clr">Mobile Legends: Bang Bang (5v5) &bull; Jadwal Wave &amp; Playoff terpublikasi</span>
                    </div>
                    <a href="{{ route('results') }}" class="theme-btn btn-outline-blak py-2 px-3 fs-14 rounded-pill">
                        Lihat Hasil Skor <i class="fa-solid fa-arrow-right ms-1"></i>
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="black-bg text-white">
                            <tr>
                                <th class="py-3 px-3 fs-15 fw-semibold">Waktu Pertandingan</th>
                                <th class="py-3 px-3 fs-15 fw-semibold">Event MLBB</th>
                                <th class="py-3 px-3 fs-15 fw-semibold">Babak &amp; Skema</th>
                                <th class="py-3 px-3 fs-15 fw-semibold text-center">Pertandingan (Tim 1 vs Tim 2)</th>
                                <th class="py-3 px-3 fs-15 fw-semibold text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (isset($schedules) && count($schedules) > 0)
                                @foreach ($schedules as $match)
                                    @php
                                        $fmt = $match->format_meta ?? [
                                            'stage_label' => 'Playoff Ronde ' . ($match->round ?? 1),
                                            'bo_code' => 'BO3',
                                            'win_target' => 2,
                                        ];
                                    @endphp
                                    <tr>
                                        <td class="py-3 px-3 fw-semibold text-black">
                                            @if ($match->scheduled_at)
                                                <i class="fa-regular fa-calendar theme-clr me-1"></i>
                                                {{ \Carbon\Carbon::parse($match->scheduled_at)->translatedFormat('d M Y, H:i') }} WIB
                                            @else
                                                Menunggu Konfirmasi
                                            @endif
                                        </td>
                                        <td class="py-3 px-3">
                                            <span class="fw-semibold text-black d-block">{{ $match->tournament->name ?? '-' }}</span>
                                            <span class="fs-13 text-clr">Mobile Legends: Bang Bang</span>
                                        </td>
                                        <td class="py-3 px-3">
                                            <span class="badge bg-dark rounded-pill px-3 py-1 me-1">
                                                {{ $fmt['stage_label'] }}
                                            </span>
                                            <span class="badge theme-bg text-white rounded-pill px-2 py-1">
                                                {{ $fmt['bo_code'] }} ({{ $fmt['win_target'] }} Win)
                                            </span>
                                        </td>
                                        <td class="py-3 px-3 text-center fw-semibold text-black">
                                            {{ $match->team1->name ?? 'TBD' }}
                                            <span class="theme-clr mx-2">VS</span>
                                            {{ $match->team2->name ?? 'TBD' }}
                                        </td>
                                        <td class="py-3 px-3 text-end">
                                            @if ($match->tournament)
                                                <a href="{{ route('tournaments.show', $match->tournament->id) }}"
                                                    class="theme-btn btn-outline-blak py-1 px-3 fs-13 rounded-pill">
                                                    Detail Event
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-clr">
                                        <i class="fa-regular fa-calendar-xmark fs-30 d-block mb-2"></i>
                                        Belum ada jadwal pertandingan terjadwal saat ini.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                @if (isset($schedules) && method_exists($schedules, 'links'))
                    <div class="mt-4 d-flex justify-content-center">
                        {{ $schedules->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
