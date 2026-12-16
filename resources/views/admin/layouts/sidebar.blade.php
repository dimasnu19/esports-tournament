<div class="vertical-menu">
    <div data-simplebar class="h-100">
        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">
                @if (auth()->check() && auth()->user()->role === 'admin')
                    <li class="menu-title">Panel Admin / Panitia</li>

                    <li class="{{ request()->routeIs('admin.dashboard') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.dashboard') }}" class="waves-effect">
                            <i class="feather-airplay"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="{{ request()->routeIs('admin.profile.*') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.profile.edit') }}" class="waves-effect">
                            <i class="feather-user"></i>
                            <span>Profil Admin</span>
                        </a>
                    </li>

                    <li class="menu-title">Master Data &amp; Konten</li>

                    <li class="{{ request()->routeIs('admin.articles.*') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.articles.index') }}" class="waves-effect">
                            <i class="feather-file-text"></i>
                            <span>Artikel &amp; Berita</span>
                        </a>
                    </li>

                    <li class="{{ request()->routeIs('admin.tournaments.*') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.tournaments.index') }}" class="waves-effect">
                            <i class="mdi mdi-trophy-outline"></i>
                            <span>Turnamen</span>
                        </a>
                    </li>

                    <li class="menu-title">Peserta & Evaluasi</li>

                    <li class="{{ request()->routeIs('admin.registrations.*') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.registrations.index') }}" class="waves-effect">
                            <i class="feather-check-square"></i>
                            <span>Pendaftaran</span>
                        </a>
                    </li>

                    <li class="{{ request()->routeIs('admin.payments.*') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.payments.index') }}" class="waves-effect">
                            <i class="mdi mdi-credit-card-outline"></i>
                            <span>Pembayaran</span>
                        </a>
                    </li>

                    <li class="{{ request()->routeIs('admin.teams.*') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.teams.index') }}" class="waves-effect">
                            <i class="feather-users"></i>
                            <span>Tim &amp; Blacklist</span>
                        </a>
                    </li>

                    <li class="menu-title">Pertandingan</li>

                    <li class="{{ request()->routeIs('admin.brackets.*') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.brackets.show') }}" class="waves-effect">
                            <i class="mdi mdi-tournament"></i>
                            <span>Bracket Turnamen</span>
                        </a>
                    </li>

                    <li class="{{ request()->routeIs('admin.matches.results') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.matches.results') }}" class="waves-effect">
                            <i class="feather-award"></i>
                            <span>Input Skor &amp; Hasil</span>
                        </a>
                    </li>

                    <li class="{{ request()->routeIs('admin.schedule-thumbnails.*') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.schedule-thumbnails.index') }}" class="waves-effect">
                            <i class="feather-image"></i>
                            <span>Thumbnail Jadwal</span>
                        </a>
                    </li>
                @endif
            </ul>
        </div>
        <!-- Sidebar -->
    </div>
</div>
