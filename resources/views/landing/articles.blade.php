@extends('landing.layouts.app')

@section('title', 'Artikel & Berita | Arena E-Sports')

@section('content')
    <!-- Hero / Breadcrumb Section Start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('assets/landing/img/hero/breadcrumb-banner.png') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Artikel &amp; Berita Mobile Legends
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
                        Artikel
                    </li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('assets/landing/img/home-1/home-shape-start.png') }}" alt="shape"
            class="bread-shape-start position-absolute">
        <img src="{{ asset('assets/landing/img/home-1/home-shape-end.png') }}" alt="shape"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- Blog / Articles Section Start -->
    <section class="blogs-section position-relative fix section-padding">
        <div class="container position-relative z-1">
            <div class="row g-4">
                <!-- Kolom Daftar Artikel Utama -->
                <div class="col-lg-8">
                    @if (!empty($roleGuides) && count($roleGuides) > 0)
                        <div class="details-common-box mb-5 wow fadeInUp" data-wow-delay=".3s">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                <div>
                                    <span class="theme2-bg text-black fs-13 fw-semibold rounded-pill px-3 py-1 d-inline-block mb-2">
                                        Open Recruitment &amp; Statistik Pemain
                                    </span>
                                    <h3 class="text-black fw-semibold mb-1 fs-26">
                                        Panduan Role / Posisi MLBB
                                    </h3>
                                    <p class="text-clr fs-15 mb-0">
                                        Pelajari tugas utama, statistik evaluasi, dan kriteria tim untuk masing-masing role Mobile Legends.
                                    </p>
                                </div>
                            </div>
                            <div class="row g-3 mt-1">
                                @foreach ($roleGuides as $rg)
                                    <div class="col-sm-6">
                                        <a href="{{ route('articles.show', $rg['slug']) }}"
                                            class="d-flex align-items-start gap-3 p-3 rounded-4 border bg-white h-100 card-effect">
                                            <div class="w-60px h-60px rounded-circle bg-dark d-center flex-shrink-0 border border-warning overflow-hidden">
                                                @include('landing.partials.mlbb-role-icon', [
                                                    'role' => $rg['key'],
                                                    'size' => 60,
                                                    'class' => 'icon',
                                                ])
                                            </div>
                                            <div>
                                                <span class="fs-12 fw-semibold text-clr d-block">{{ $rg['short_badge'] }}</span>
                                                <h5 class="fw-semibold text-black mb-1 fs-18">{{ $rg['label'] }}</h5>
                                                <p class="fs-14 text-clr mb-0">
                                                    {{ \Illuminate\Support\Str::limit($rg['subtitle'], 78) }}
                                                </p>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="same-space40">
                        @if (isset($articles) && count($articles) > 0)
                            @foreach ($articles as $index => $item)
                                @php
                                    $detailUrl = route('articles.show', $item->slug ?? $item->id);
                                    $thumbnail = !empty($item->thumbnail)
                                        ? asset('storage/' . $item->thumbnail)
                                        : asset('assets/landing/img/inner/blog-detail-big' . (($index % 3) + 1) . ($index % 3 === 2 ? '.png' : '.jpg'));
                                    $authorName = $item->author->name ?? 'Admin Arena';
                                    $pubDate = $item->published_at ?? $item->created_at;
                                    $publishedDate = $pubDate
                                        ? \Carbon\Carbon::parse($pubDate)->translatedFormat('d F Y')
                                        : '-';
                                @endphp
                                <div class="blog-single-item pb-xl-3 mb-60 card-effect white-bg overflow-hidden wow fadeInUp"
                                    data-wow-delay=".{{ min(($index + 2) * 2, 8) }}s" style="box-shadow: none;">
                                    <a href="{{ $detailUrl }}"
                                        class="thumb d-block mb-4 rounded-4 w-100 overflow-hidden">
                                        <img src="{{ $thumbnail }}" alt="{{ $item->title }}"
                                            class="w-100 overflow-hidden rounded-4">
                                    </a>
                                    <div class="content">
                                        <div
                                            class="d-flex align-items-center flex-wrap gap-xxl-5 gap-xl-4 gap-lg-3 gap-2 mb-3">
                                            <div class="recent-ads-item card-effect d-flex align-items-center gap-xl-3 gap-2">
                                                <img src="{{ asset('assets/landing/img/inner/blog-author.png') }}"
                                                    alt="author" class="rounded-circle">
                                                <div class="content">
                                                    <span class="fs-14 text-clr mb-0 lh-1 d-block">Penulis</span>
                                                    <span class="fs-16 fw-semibold text-black">{{ $authorName }}</span>
                                                </div>
                                            </div>
                                            <div class="content">
                                                <span class="fs-14 text-clr mb-0 lh-1 d-block">Dipublikasikan</span>
                                                <span class="fs-16 fw-semibold text-black">{{ $publishedDate }}</span>
                                            </div>
                                        </div>
                                        <h3 class="mb-lg-3 mb-2 fs-32">
                                            <a href="{{ $detailUrl }}" class="fw-semibold fs-32">
                                                {{ $item->title }}
                                            </a>
                                        </h3>
                                        <p class="black2-clr fs-16 mb-4 pb-xxl-1">
                                            {{ \Illuminate\Support\Str::limit(strip_tags($item->content ?? ''), 220) }}
                                        </p>
                                        <a href="{{ $detailUrl }}"
                                            class="theme-btn fw-normal text-capitalize gap-2 rounded-2 fs-16">
                                            Baca Selengkapnya
                                        </a>
                                    </div>
                                </div>
                            @endforeach

                            @if (method_exists($articles, 'links'))
                                <div class="mt-4">
                                    {{ $articles->links() }}
                                </div>
                            @endif
                        @elseif (request()->filled('search') && empty($roleGuides))
                            <div class="details-common-box text-center py-5">
                                <h4 class="text-black fw-semibold mb-2">Artikel tidak ditemukan</h4>
                                <p class="text-clr fs-16 mb-4">
                                    Tidak ada artikel yang cocok dengan kata kunci "{{ request('search') }}".
                                </p>
                                <a href="{{ route('articles') }}" class="theme-btn rounded-pill">
                                    Reset Pencarian
                                </a>
                            </div>
                        @elseif (request()->filled('search'))
                            <div class="text-end">
                                <a href="{{ route('articles') }}" class="theme-btn rounded-pill">
                                    Lihat Semua Artikel &amp; Role
                                </a>
                            </div>
                        @else
                            <!-- Data Contoh jika tabel articles belum terisi -->
                            @php
                                $fallbackArticles = [
                                    [
                                        'title' => 'Regulasi Sistem 10 Wave (10 Tim/Wave, BO1) & Tiket Playoff MLBB',
                                        'author' => 'Panitia Arena',
                                        'date' => '12 April 2026',
                                        'img' => 'assets/landing/img/inner/blog-detail-big1.jpg',
                                        'excerpt' => 'Setiap event turnamen Mobile Legends: Bang Bang dibagi ke dalam 10 Wave berisi masing-masing 10 tim dengan skema Best of 1 (BO1). Juara dari tiap wave otomatis mengamankan 1 tiket menuju babak Playoff.',
                                        'delay' => '.4s',
                                    ],
                                    [
                                        'title' => 'Aturan Jeda 1 Hari & Skema Playoff BO3, Semifinal BO5, Final BO7',
                                        'author' => 'Admin Turnamen',
                                        'date' => '08 April 2026',
                                        'img' => 'assets/landing/img/inner/blog-detail-big2.jpg',
                                        'excerpt' => 'Setelah 10 pemenang wave terpilih, pertandingan diliburkan 1 hari sebelum memasuki Playoff (BO3), Semifinal (BO5), hingga partai puncak Grand Final dengan skema Best of 7 (BO7).',
                                        'delay' => '.6s',
                                    ],
                                    [
                                        'title' => 'Ketentuan Roster 5 Pemain MLBB, Walkover (WO) & Title Podium',
                                        'author' => 'Koordinator Pertandingan',
                                        'date' => '02 April 2026',
                                        'img' => 'assets/landing/img/inner/blog-detail-big3.png',
                                        'excerpt' => 'Setiap tim wajib memiliki 5 anggota berstatus accepted. Pemenang Juara 1, 2, dan 3 pada setiap event selesai otomatis memperoleh Title resmi pada riwayat akun masing-masing.',
                                        'delay' => '.8s',
                                    ],
                                ];
                            @endphp
                            @foreach ($fallbackArticles as $fa)
                                <div class="blog-single-item pb-xl-3 mb-60 card-effect white-bg overflow-hidden wow fadeInUp"
                                    data-wow-delay="{{ $fa['delay'] }}" style="box-shadow: none;">
                                    <a href="{{ route('articles.show', 'detail') }}"
                                        class="thumb d-block mb-4 rounded-4 w-100 overflow-hidden">
                                        <img src="{{ asset($fa['img']) }}" alt="{{ $fa['title'] }}"
                                            class="w-100 overflow-hidden rounded-4">
                                    </a>
                                    <div class="content">
                                        <div class="d-flex align-items-center gap-xxl-5 gap-xl-4 gap-lg-3 gap-2 mb-3">
                                            <div class="recent-ads-item card-effect d-flex align-items-center gap-xl-3 gap-2">
                                                <img src="{{ asset('assets/landing/img/inner/blog-author.png') }}"
                                                    alt="author" class="rounded-circle">
                                                <div class="content">
                                                    <span class="fs-14 text-clr mb-0 lh-1 d-block">Penulis</span>
                                                    <span class="fs-16 fw-semibold text-black">{{ $fa['author'] }}</span>
                                                </div>
                                            </div>
                                            <div class="content">
                                                <span class="fs-14 text-clr mb-0 lh-1 d-block">Dipublikasikan</span>
                                                <span class="fs-16 fw-semibold text-black">{{ $fa['date'] }}</span>
                                            </div>
                                        </div>
                                        <h3 class="mb-lg-3 mb-2 fs-32">
                                            <a href="{{ route('articles.show', 'detail') }}" class="fw-semibold fs-32">
                                                {{ $fa['title'] }}
                                            </a>
                                        </h3>
                                        <p class="black2-clr fs-16 mb-4 pb-xxl-1">{{ $fa['excerpt'] }}</p>
                                        <a href="{{ route('articles.show', 'detail') }}"
                                            class="theme-btn fw-normal text-capitalize gap-2 rounded-2 fs-16">
                                            Baca Selengkapnya
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                <!-- Kolom Sidebar Kanan -->
                <div class="col-lg-4 ps-xl-5">
                    <div class="d-flex flex-column gap-xl-4 gap-3">
                        <!-- Pencarian Artikel -->
                        <div class="details-common-box wow fadeInUp" data-wow-delay=".5s">
                            <h4 class="text-black fw-semibold mb-3">Cari Artikel</h4>
                            <form action="{{ route('articles') }}" method="GET"
                                class="search-area bg-gray-10 rounded-pill d-flex align-items-center py-2 px-3">
                                <input type="text" name="search" value="{{ request('search') }}"
                                    placeholder="Cari judul atau topik...">
                                <button type="submit">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                </button>
                            </form>
                        </div>

                        <!-- Artikel Terbaru -->
                        <div class="details-common-box wow fadeInUp" data-wow-delay=".6s">
                            <h4 class="text-black fw-semibold mb-lg-3 mb-3">Artikel Terbaru</h4>
                            <div class="recente-ads-inner d-flex flex-column gap-xxl-4 gap-3">
                                @if (isset($recentArticles) && count($recentArticles) > 0)
                                    @foreach ($recentArticles as $idx => $recent)
                                        @php
                                            $recentUrl = route('articles.show', $recent->slug ?? $recent->id);
                                            $recentThumb = !empty($recent->thumbnail)
                                                ? asset('storage/' . $recent->thumbnail)
                                                : asset('assets/landing/img/inner/blog-recent' . (($idx % 3) + 1) . '.jpg');
                                            $rDate = $recent->published_at ?? $recent->created_at;
                                            $recentDate = $rDate
                                                ? \Carbon\Carbon::parse($rDate)->translatedFormat('d M, Y')
                                                : '-';
                                        @endphp
                                        <a href="{{ $recentUrl }}"
                                            class="recent-ads-item card-effect d-flex align-items-center gap-xl-3 gap-2">
                                            <img src="{{ $recentThumb }}" alt="{{ $recent->title }}"
                                                class="rounded-3">
                                            <div class="content">
                                                <span class="fs-14 text-clr mb-0 lh-1 d-block">{{ $recentDate }}</span>
                                                <span class="fs-16 fw-semibold text-black">{{ \Illuminate\Support\Str::limit($recent->title, 52) }}</span>
                                            </div>
                                        </a>
                                        @if (!$loop->last)
                                            <div class="border-bottom"></div>
                                        @endif
                                    @endforeach
                                @else
                                    <a href="{{ route('articles.show', 'detail') }}"
                                        class="recent-ads-item card-effect d-flex align-items-center gap-xl-3 gap-2">
                                        <img src="{{ asset('assets/landing/img/inner/blog-recent1.jpg') }}"
                                            alt="Recent 1" class="rounded-3">
                                        <div class="content">
                                            <span class="fs-14 text-clr mb-0 lh-1 d-block">12 Apr, 2026</span>
                                            <span class="fs-16 fw-semibold text-black">Jadwal Resmi & Format Single Elimination</span>
                                        </div>
                                    </a>
                                    <div class="border-bottom"></div>
                                    <a href="{{ route('articles.show', 'detail') }}"
                                        class="recent-ads-item card-effect d-flex align-items-center gap-xl-3 gap-2">
                                        <img src="{{ asset('assets/landing/img/inner/blog-recent2.jpg') }}"
                                            alt="Recent 2" class="rounded-3">
                                        <div class="content">
                                            <span class="fs-14 text-clr mb-0 lh-1 d-block">08 Apr, 2026</span>
                                            <span class="fs-16 fw-semibold text-black">Panduan Pembentukan Tim & Verifikasi Roster</span>
                                        </div>
                                    </a>
                                @endif
                            </div>
                        </div>

                        <!-- Turnamen Tersedia -->
                        <div class="details-common-box wow fadeInUp" data-wow-delay=".8s">
                            <h4 class="text-black fw-semibold mb-lg-3 mb-3">Turnamen Aktif</h4>
                            <ul class="cate-listing d-flex flex-column gap-xl-3 gap-2">
                                @if (isset($openTournaments) && count($openTournaments) > 0)
                                    @foreach ($openTournaments as $idx => $ot)
                                        <li>
                                            <a href="{{ route('tournaments.show', $ot->id) }}"
                                                class="d-flex cate-item align-items-center border rounded-pill justify-content-between gap-2 p-2">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="icon w-44px h-44px rounded-circle d-center">
                                                        <img src="{{ !empty($ot->game?->logo) ? asset('storage/' . $ot->game->logo) : asset('assets/landing/img/inner/cate' . (($idx % 5) + 1) . '.jpg') }}"
                                                            alt="{{ $ot->name }}" class="rounded-circle">
                                                    </div>
                                                    <div>
                                                        <span class="fs-15 fw-semibold text-black d-block">{{ \Illuminate\Support\Str::limit($ot->name, 22) }}</span>
                                                        <span class="fs-12 text-clr">Mobile Legends: Bang Bang</span>
                                                    </div>
                                                </div>
                                                <img src="{{ asset('assets/landing/img/icons/right-arrow.png') }}"
                                                    alt="arrow" class="pe-3">
                                            </a>
                                        </li>
                                    @endforeach
                                @else
                                    <li>
                                        <a href="{{ route('tournaments') }}"
                                            class="d-flex cate-item align-items-center border rounded-pill justify-content-between gap-2 p-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="icon w-44px h-44px rounded-circle d-center">
                                                    <img src="{{ asset('assets/landing/img/inner/cate1.jpg') }}"
                                                        alt="Turnamen" class="rounded-circle">
                                                </div>
                                                <span class="fs-16 text-uppercase text-clr">Lihat Semua Turnamen</span>
                                            </div>
                                            <img src="{{ asset('assets/landing/img/icons/right-arrow.png') }}"
                                                alt="arrow" class="pe-3">
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>

                        <!-- Banner Pendaftaran Turnamen -->
                        <div class="details-common-box p-0 wow fadeInUp" data-wow-delay="1s">
                            <div class="offer-card fix h-100 rounded-4 position-relative wow fadeInUp"
                                data-wow-delay="0.3s">
                                <a href="{{ route('tournaments') }}" class="w-100">
                                    <img src="{{ asset('assets/landing/img/home-1/offer-bg1.jpg') }}"
                                        alt="Daftar Turnamen" class="w-100">
                                </a>
                                <a href="{{ route('tournaments') }}"
                                    class="theme-btn bg-white position-absolute bottom-0 mb-lg-3 mb-2 start-50 rounded-pill text-nowrap"
                                    style="transform: translateX(-50%);">
                                    Lihat Turnamen
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <img src="{{ asset('assets/landing/img/restaurant-ex.png') }}" alt="shape"
            class="position-absolute top-0 pt-100 mt-5 end-0 float-bob-y floating-mlbb-shape z-0 d-sm-block d-none">
    </section>
@endsection
