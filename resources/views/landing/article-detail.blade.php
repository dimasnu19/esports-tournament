@extends('landing.layouts.app')

@section('title', ($article->title ?? ($roleGuide['title'] ?? 'Detail Artikel')) . ' | Arena E-Sports')

@section('content')
    @php
        $title = $article->title ?? ($roleGuide['title'] ?? 'Regulasi Sistem 10 Wave (10 Tim/Wave, BO1) & Skema Playoff MLBB');
        $thumbnail = !empty($article->thumbnail)
            ? asset('storage/' . $article->thumbnail)
            : asset('assets/landing/img/inner/blog-detail-big1.jpg');
        $authorName = $article->author->name ?? ($roleGuide['author'] ?? 'Panitia Arena');
        $pubDate = $article->published_at ?? ($article->created_at ?? null);
        $publishedDate = $pubDate
            ? \Carbon\Carbon::parse($pubDate)->translatedFormat('d F Y')
            : ($roleGuide['published_date'] ?? '12 April 2026');
    @endphp

    <!-- Hero / Breadcrumb Section Start -->
    <section class="breadcrumb-section position-relative fix bg-cover"
        style="background-image: url({{ asset('assets/landing/img/hero/breadcrumb-banner.png') }});">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white-clr fw-semibold text-center heading-font mb-2">
                    Detail Artikel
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
                        <a href="{{ route('articles') }}">
                            Artikel
                        </a>
                    </li>
                    <li>
                        <i class="fa-solid fa-angle-right"></i>
                    </li>
                    <li>
                        {{ \Illuminate\Support\Str::limit($title, 35) }}
                    </li>
                </ul>
            </div>
        </div>
        <img src="{{ asset('assets/landing/img/home-1/home-shape-start.png') }}" alt="shape"
            class="bread-shape-start position-absolute">
        <img src="{{ asset('assets/landing/img/home-1/home-shape-end.png') }}" alt="shape"
            class="bread-shape-end position-absolute d-sm-block d-none">
    </section>

    <!-- Blog Detail Section Start -->
    <section class="blogs-section position-relative fix section-padding">
        <div class="container position-relative z-1">
            <div class="row g-4">
                <!-- Kolom Konten Detail Artikel -->
                <div class="col-lg-8">
                    <div class="same-space40">
                        <div class="blog-single-item pb-xl-3 card-effect white-bg overflow-hidden wow fadeInUp"
                            data-wow-delay=".4s" style="box-shadow: none;">
                            @if (!empty($roleGuide) && empty($article?->thumbnail))
                                <div class="mb-4 rounded-4 p-4 p-lg-5 text-white position-relative overflow-hidden"
                                    style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 65%, #334155 100%);">
                                    <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-4 position-relative z-1">
                                        <div class="w-90px h-90px rounded-circle bg-dark d-center flex-shrink-0 shadow overflow-hidden border border-2 border-warning">
                                            @include('landing.partials.mlbb-role-icon', [
                                                'role' => $roleGuide['key'],
                                                'size' => 90,
                                                'class' => '',
                                            ])
                                        </div>
                                        <div>
                                            <span class="theme2-bg text-black fs-13 fw-semibold rounded-pill px-3 py-1 d-inline-block mb-2">
                                                {{ $roleGuide['short_badge'] }}
                                            </span>
                                            <h3 class="text-white fw-bold mb-1 fs-28">
                                                Role {{ $roleGuide['label'] }} — Mobile Legends: Bang Bang
                                            </h3>
                                            <p class="text-white-50 mb-0 fs-15">
                                                {{ $roleGuide['subtitle'] }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="thumb d-block mb-4 rounded-4 w-100 overflow-hidden">
                                    <img src="{{ $thumbnail }}" alt="{{ $title }}"
                                        class="w-100 overflow-hidden rounded-4">
                                </div>
                            @endif

                            <div class="content">
                                <!-- Metadata Penulis & Tanggal -->
                                <div class="d-flex align-items-center flex-wrap gap-xxl-5 gap-xl-4 gap-lg-3 gap-2 mb-3">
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

                                <!-- Judul Artikel -->
                                <h3 class="mb-lg-4 mb-3 fs-32 fw-semibold text-black">
                                    {{ $title }}
                                </h3>

                                <!-- Isi Lengkap Artikel -->
                                <div class="black2-clr fs-16 mb-4">
                                    @if (!empty($article->content))
                                        {!! nl2br(e($article->content)) !!}
                                    @elseif (!empty($roleGuide))
                                        <p class="black2-clr fs-16 mb-4">
                                            {{ $roleGuide['summary'] }}
                                        </p>

                                        <div class="mb-4">
                                            <h4 class="text-black fw-semibold mb-3">
                                                Tugas &amp; Peran Utama {{ $roleGuide['label'] }}
                                            </h4>
                                            <ul class="d-flex flex-column gap-2 ps-3 mb-0" style="list-style: disc;">
                                                @foreach ($roleGuide['duties'] as $duty)
                                                    <li class="black2-clr fs-15">{{ $duty }}</li>
                                                @endforeach
                                            </ul>
                                        </div>

                                        <div class="bg-gray-10 p-4 rounded-4 mb-4">
                                            <h5 class="text-black fw-semibold mb-2">
                                                Tipe &amp; Rekomendasi Hero {{ $roleGuide['label'] }}
                                            </h5>
                                            <p class="fs-15 text-clr mb-3">
                                                Kategori: <strong class="text-black">{{ $roleGuide['hero_types'] }}</strong>
                                            </p>
                                            <div class="d-flex flex-wrap gap-2">
                                                @foreach ($roleGuide['hero_examples'] as $hero)
                                                    <span class="bg-white border rounded-pill px-3 py-1 fs-14 fw-semibold text-black">
                                                        {{ $hero }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <h4 class="text-black fw-semibold mb-3">
                                                Indikator Statistik Individu (Evaluasi &amp; Open Recruitment)
                                            </h4>
                                            <div class="row g-3">
                                                @foreach ($roleGuide['stats_focus'] as $stat)
                                                    <div class="col-md-6">
                                                        <div class="border rounded-4 p-3 h-100 bg-white">
                                                            <div class="d-flex align-items-center justify-content-between gap-2 mb-1">
                                                                <span class="fw-semibold text-black fs-15">{{ $stat['label'] }}</span>
                                                                <span class="theme2-bg text-black fs-12 fw-semibold rounded-pill px-2 py-1 text-nowrap">
                                                                    {{ $stat['target'] }}
                                                                </span>
                                                            </div>
                                                            <p class="fs-14 text-clr mb-0">{{ $stat['desc'] }}</p>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>

                                        <div class="bg-gray-10 p-4 rounded-4 mb-4">
                                            <h5 class="text-black fw-semibold mb-3">
                                                Kriteria Cari Tim / Open Recruitment ({{ $roleGuide['label'] }})
                                            </h5>
                                            <ul class="d-flex flex-column gap-2 mb-0 ps-0" style="list-style: none;">
                                                @foreach ($roleGuide['recruitment_criteria'] as $criteria)
                                                    <li class="d-flex align-items-start gap-2 fs-15 black2-clr">
                                                        <i class="fa-solid fa-circle-check text-success mt-1"></i>
                                                        <span>{{ $criteria }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>

                                        @if (!empty($allRoleGuides))
                                            <div class="border-top pt-4 mt-4">
                                                <h5 class="text-black fw-semibold mb-3">
                                                    Jelajahi Role / Posisi MLBB Lainnya
                                                </h5>
                                                <div class="row g-3">
                                                    @foreach ($allRoleGuides as $otherRole)
                                                        @php
                                                            $isCurrentRole = $otherRole['slug'] === $roleGuide['slug'];
                                                        @endphp
                                                        <div class="col-sm-6 col-md-4">
                                                            <a href="{{ route('articles.show', $otherRole['slug']) }}"
                                                                class="d-flex align-items-center gap-3 p-3 rounded-4 border h-100 {{ $isCurrentRole ? 'border-warning bg-light' : 'bg-white' }}">
                                                                <div class="flex-shrink-0 rounded-circle overflow-hidden border border-warning" style="width: 44px; height: 44px;">
                                                                    @include('landing.partials.mlbb-role-icon', [
                                                                        'role' => $otherRole['key'],
                                                                        'size' => 44,
                                                                        'class' => '',
                                                                    ])
                                                                </div>
                                                                <div>
                                                                    <span class="d-block fw-semibold text-black fs-15">
                                                                        {{ $otherRole['label'] }}
                                                                    </span>
                                                                    <span class="fs-12 text-clr">
                                                                        {{ $isCurrentRole ? 'Sedang Dibaca' : 'Baca Panduan' }}
                                                                    </span>
                                                                </div>
                                                            </a>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    @else
                                        <p class="black2-clr fs-16 mb-3">
                                            Seluruh event pada platform <strong>Arena E-Sports</strong> mempertandingkan
                                            <strong>Mobile Legends: Bang Bang (5v5)</strong>. Setiap event memiliki nama turnamen,
                                            total hadiah (<em>prize pool</em>), dan jadwal pelaksanaan yang berbeda, namun mengikuti
                                            standar kompetisi resmi dua tahap: <strong>Babak Kualifikasi 10 Wave</strong> dan <strong>Babak Playoff</strong>.
                                        </p>
                                        <p class="black2-clr fs-16 mb-4">
                                            Pada tahap awal, 1 event terbagi menjadi <strong>10 Wave</strong> yang masing-masing dihuni oleh
                                            <strong>10 tim</strong> dengan skema <strong>Best of 1 (BO1)</strong> (skor 1 kemenangan langsung lolos).
                                            Tim yang menjuarai Wave-nya otomatis mendapatkan <strong>Tiket Playoff</strong>.
                                            Setelah seluruh Wave tuntas, diberlakukan <strong>jeda 1 hari</strong> sebelum ke-10 pemenang Wave
                                            bertarung di <strong>Playoff (BO3)</strong>, <strong>Semifinal (BO5)</strong>, dan <strong>Grand Final (BO7)</strong>.
                                        </p>
                                        <div class="bg-gray-10 p-4 rounded-4 mb-4">
                                            <p class="fs-16 fw-semibold text-black mb-1">
                                                "Setiap peserta hanya dapat tergabung dalam satu tim aktif, dan roster terkunci otomatis ketika tim berstatus Approved pada turnamen yang sedang berlangsung."
                                            </p>
                                            <span class="fs-14 text-clr">— Panitia Pelaksana Arena E-Sports</span>
                                        </div>
                                    @endif
                                </div>

                                <!-- Tombol Kembali -->
                                <div class="border-top pt-4 mt-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
                                    <a href="{{ route('articles') }}"
                                        class="theme-btn fw-normal text-capitalize gap-2 rounded-2 fs-16">
                                        <i class="fa-solid fa-arrow-left"></i>
                                        Semua Artikel
                                    </a>
                                    <a href="{{ route('tournaments') }}"
                                        class="theme-btn btn-outline-blak fw-normal text-capitalize gap-2 rounded-2 fs-16">
                                        Lihat Turnamen <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Artikel Terkait -->
                        <div class="details-common-box mt-4 wow fadeInUp" data-wow-delay=".6s">
                            <h4 class="text-black fw-semibold mb-4">Artikel Lainnya</h4>
                            <div class="row g-4">
                                @if (isset($relatedArticles) && count($relatedArticles) > 0)
                                    @foreach ($relatedArticles as $idx => $related)
                                        @php
                                            $relUrl = route('articles.show', $related->slug ?? $related->id);
                                            $relThumb = !empty($related->thumbnail)
                                                ? asset('storage/' . $related->thumbnail)
                                                : asset('assets/landing/img/inner/blog-detail-big' . (($idx % 2) + 2) . ($idx % 2 === 1 ? '.png' : '.jpg'));
                                            $rDate = $related->published_at ?? $related->created_at;
                                            $relDate = $rDate
                                                ? \Carbon\Carbon::parse($rDate)->translatedFormat('d M Y')
                                                : '-';
                                        @endphp
                                        <div class="col-md-6">
                                            <div class="blog-single-item card-effect white-bg overflow-hidden"
                                                style="box-shadow: none;">
                                                <a href="{{ $relUrl }}"
                                                    class="thumb d-block mb-3 rounded-4 w-100 overflow-hidden">
                                                    <img src="{{ $relThumb }}" alt="{{ $related->title }}"
                                                        class="w-100 overflow-hidden rounded-4">
                                                </a>
                                                <div class="content">
                                                    <span class="fs-14 text-clr d-block mb-1">{{ $relDate }}</span>
                                                    <h5 class="fw-semibold">
                                                        <a href="{{ $relUrl }}">{{ $related->title }}</a>
                                                    </h5>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="col-md-6">
                                        <div class="blog-single-item card-effect white-bg overflow-hidden"
                                            style="box-shadow: none;">
                                            <a href="{{ route('articles') }}"
                                                class="thumb d-block mb-3 rounded-4 w-100 overflow-hidden">
                                                <img src="{{ asset('assets/landing/img/inner/blog-detail-big2.jpg') }}"
                                                    alt="Panduan Tim" class="w-100 overflow-hidden rounded-4">
                                            </a>
                                            <div class="content">
                                                <span class="fs-14 text-clr d-block mb-1">08 Apr 2026</span>
                                                <h5 class="fw-semibold">
                                                    <a href="{{ route('articles') }}">
                                                        Panduan Pembentukan Tim & Verifikasi Roster Kapten
                                                    </a>
                                                </h5>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="blog-single-item card-effect white-bg overflow-hidden"
                                            style="box-shadow: none;">
                                            <a href="{{ route('articles') }}"
                                                class="thumb d-block mb-3 rounded-4 w-100 overflow-hidden">
                                                <img src="{{ asset('assets/landing/img/inner/blog-detail-big3.png') }}"
                                                    alt="Aturan WO" class="w-100 overflow-hidden rounded-4">
                                            </a>
                                            <div class="content">
                                                <span class="fs-14 text-clr d-block mb-1">02 Apr 2026</span>
                                                <h5 class="fw-semibold">
                                                    <a href="{{ route('articles') }}">
                                                        Ketentuan Diskualifikasi & Walkover (WO)
                                                    </a>
                                                </h5>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kolom Sidebar Kanan -->
                <div class="col-lg-4 ps-xl-5">
                    <div class="d-flex flex-column gap-xl-4 gap-3">
                        <div class="details-common-box wow fadeInUp" data-wow-delay=".5s">
                            <h4 class="text-black fw-semibold mb-3">Cari Artikel</h4>
                            <form action="{{ route('articles') }}" method="GET"
                                class="search-area bg-gray-10 rounded-pill d-flex align-items-center py-2 px-3">
                                <input type="text" name="search" value="{{ request('search') }}"
                                    placeholder="Cari artikel...">
                                <button type="submit">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                </button>
                            </form>
                        </div>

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
                                    <a href="{{ route('articles') }}"
                                        class="recent-ads-item card-effect d-flex align-items-center gap-xl-3 gap-2">
                                        <img src="{{ asset('assets/landing/img/inner/blog-recent1.jpg') }}"
                                            alt="Recent 1" class="rounded-3">
                                        <div class="content">
                                            <span class="fs-14 text-clr mb-0 lh-1 d-block">12 Apr, 2026</span>
                                            <span class="fs-16 fw-semibold text-black">Jadwal Resmi & Format Bracket</span>
                                        </div>
                                    </a>
                                @endif
                            </div>
                        </div>

                        <div class="details-common-box wow fadeInUp" data-wow-delay=".8s">
                            <h4 class="text-black fw-semibold mb-3">Akses Cepat</h4>
                            <div class="d-flex flex-column gap-2">
                                <a href="{{ route('tournaments') }}" class="theme-btn rounded-pill justify-content-center">
                                    Daftar Turnamen
                                </a>
                                <a href="{{ route('leaderboard') }}" class="theme-btn btn-outline-blak rounded-pill justify-content-center">
                                    Lihat Leaderboard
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
