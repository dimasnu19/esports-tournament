<footer class="footer-section fix black-bg">
    <div class="container">
        <div class="footer-widget-wrapper pt-md-0">
            <div class="row g-4">
                <!-- Identitas & Kontak Sekretariat Panitia -->
                <div class="col-xl-3 col-lg-3 col-md-5 col-sm-6 wow fadeInUp" data-wow-delay=".2s">
                    <div class="single-footer-widget pt-0 pb-0">
                        <div class="widget-head">
                            <a href="{{ route('home') }}">
                                <img src="{{ asset('assets/landing/img/logo/logo-theme.png') }}"
                                    alt="Logo Turnamen E-Sports">
                            </a>
                        </div>
                        <div class="footer-content">
                            <p class="fs-16 white-clr opacity-75 mb-xl-3 mb-2">
                                Arena E-Sports Hub, Jl. Pemuda No. 142
                                Semarang, Jawa Tengah 50132
                            </p>
                            <h5 class="text-white mb-lg-3 mb-2">+62 812 3456 7890</h5>
                            <p class="fs-16 white-clr opacity-75">panitia@arenaesports.id</p>
                        </div>
                    </div>
                </div>

                <!-- Tautan Cepat -->
                <div class="d-flex justify-content-sm-center col-xl-2 col-lg-2 col-md-5 col-sm-6 wow fadeInUp"
                    data-wow-delay=".4s">
                    <div class="single-footer-widget pt-0 pb-0">
                        <h5 class="widget-head text-white text-uppercase fs-20 white-clr fw-semibold">
                            Tautan Cepat
                        </h5>
                        <ul class="important-link d-grid gap-sm-2 gap-1">
                            <li>
                                <a href="{{ route('home') }}" class="text-white opacity-75 fw-light link-effect">
                                    Beranda
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('tournaments') }}" class="text-white opacity-75 fw-light link-effect">
                                    Daftar Turnamen
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('schedule') }}" class="text-white opacity-75 fw-light link-effect">
                                    Jadwal Pertandingan
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('results') }}" class="text-white opacity-75 fw-light link-effect">
                                    Hasil Pertandingan
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Informasi & Regulasi -->
                <div class="d-flex justify-content-lg-center col-xl-3 col-lg-3 col-md-5 col-sm-6 wow fadeInUp"
                    data-wow-delay=".3s">
                    <div class="single-footer-widget pt-0 pb-0">
                        <div class="widget-head text-white text-uppercase fs-20 white-clr fw-semibold">
                            Informasi
                        </div>
                        <ul class="important-link d-grid gap-sm-2 gap-1">
                            <li>
                                <a href="{{ route('articles') }}" class="text-white opacity-75 fw-light link-effect">
                                    Artikel & Pengumuman
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('leaderboard') }}" class="text-white opacity-75 fw-light link-effect">
                                    Leaderboard Juara
                                </a>
                            </li>
                            @auth
                                <li>
                                    <a href="{{ route('history') }}" class="text-white opacity-75 fw-light link-effect">
                                        Riwayat Event & Title
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('dashboard') }}" class="text-white opacity-75 fw-light link-effect">
                                        Dashboard Saya
                                    </a>
                                </li>
                            @else
                                <li>
                                    <a href="{{ route('login') }}" class="text-white opacity-75 fw-light link-effect">
                                        Login Peserta
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('register') }}" class="text-white opacity-75 fw-light link-effect">
                                        Registrasi Akun
                                    </a>
                                </li>
                            @endauth
                        </ul>
                    </div>
                </div>

                <!-- Berlangganan Notifikasi Turnamen -->
                <div class="d-flex justify-content-sm-center col-xl-4 col-lg-4 col-md-5 col-sm-6 wow fadeInUp"
                    data-wow-delay=".5s">
                    <div class="single-footer-widget pt-0 pb-0">
                        <div class="widget-head text-white text-uppercase fs-20 white-clr fw-semibold">
                            Info Turnamen
                        </div>
                        <p class="mb-4 fs-16 white-clr opacity-75">
                            Daftarkan akun peserta sekarang untuk membentuk tim dan mengikuti turnamen Single Elimination resmi.
                        </p>
                        <div class="d-flex flex-column gap-2">
                            @auth
                                <a href="{{ route('dashboard') }}" class="theme-btn w-100 theme-border d-center gap-2">
                                    Buka Dashboard <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="theme-btn w-100 theme-border d-center gap-2">
                                    Daftar Akun Peserta <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Copyright & Kanal Komunitas E-Sports -->
        <div
            class="footer-bottom d-flex align-items-center justify-content-sm-between justify-content-center flex-wrap gap-2 fs-16 text-center">
            <p class="fs-16 text4-clr">
                Copyright &copy; {{ date('Y') }}
                <a href="{{ route('home') }}" class="theme-clr">Arena E-Sports</a>. All Rights Reserved.
            </p>
            <div class="d-flex align-items-center gap-4">
                <a href="javascript:void(0)" aria-label="Discord Komunitas">
                    <i class="fa-brands fa-discord fs-18 text-white"></i>
                </a>
                <a href="javascript:void(0)" aria-label="YouTube Live Streaming">
                    <i class="fa-brands fa-youtube fs-18 text-white"></i>
                </a>
                <a href="javascript:void(0)" aria-label="Instagram Resmi">
                    <i class="fa-brands fa-instagram fs-18 text-white"></i>
                </a>
                <a href="javascript:void(0)" aria-label="Twitter / X">
                    <i class="fa-brands fa-twitter fs-18 text-white"></i>
                </a>
            </div>
        </div>
    </div>
</footer>