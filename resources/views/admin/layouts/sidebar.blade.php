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

                    <li class="menu-title">Master Data & Konten</li>

                    <li class="{{ request()->routeIs('admin.articles.*') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.articles.index') }}" class="waves-effect">
                            <i class="feather-file-text"></i>
                            <span>Artikel & Berita</span>
                        </a>
                    </li>

                    <li class="{{ request()->routeIs('admin.games.*') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.games.index') }}" class="waves-effect">
                            <i class="mdi mdi-gamepad-variant-outline"></i>
                            <span>Master Game</span>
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
                            <span>Pendaftaran &amp; DQ</span>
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

                    <li class="{{ request()->routeIs('admin.matches.index') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.matches.index') }}" class="waves-effect">
                            <i class="feather-calendar"></i>
                            <span>Jadwal Pertandingan</span>
                        </a>
                    </li>

                    <li class="{{ request()->routeIs('admin.matches.results') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.matches.results') }}" class="waves-effect">
                            <i class="feather-award"></i>
                            <span>Input Skor &amp; Hasil</span>
                        </a>
                    </li>
                @else
                    <li class="menu-title">Menu Peserta</li>

                    <li class="{{ request()->routeIs('user.dashboard') ? 'mm-active' : '' }}">
                        <a href="{{ Route::has('user.dashboard') ? route('user.dashboard') : route('dashboard') }}" class="waves-effect">
                            <i class="feather-airplay"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="{{ request()->routeIs('user.profile.*') ? 'mm-active' : '' }}">
                        <a href="{{ Route::has('user.profile.edit') ? route('user.profile.edit') : '#' }}" class="waves-effect">
                            <i class="feather-user"></i>
                            <span>Profil Saya</span>
                        </a>
                    </li>

                    <li class="{{ request()->routeIs('user.teams.*') ? 'mm-active' : '' }}">
                        <a href="{{ Route::has('user.teams.index') ? route('user.teams.index') : '#' }}" class="waves-effect">
                            <i class="feather-users"></i>
                            <span>Tim Saya</span>
                        </a>
                    </li>

                    <li class="{{ request()->routeIs('user.tournaments.*') ? 'mm-active' : '' }}">
                        <a href="{{ Route::has('user.tournaments.index') ? route('user.tournaments.index') : '#' }}" class="waves-effect">
                            <i class="mdi mdi-trophy-outline"></i>
                            <span>Daftar Turnamen</span>
                        </a>
                    </li>

                    <li class="{{ request()->routeIs('user.registrations.*') ? 'mm-active' : '' }}">
                        <a href="{{ Route::has('user.registrations.index') ? route('user.registrations.index') : '#' }}" class="waves-effect">
                            <i class="feather-clipboard"></i>
                            <span>Status Pendaftaran</span>
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('history') }}" class="waves-effect">
                            <i class="feather-award"></i>
                            <span>Riwayat Event &amp; Title</span>
                        </a>
                    </li>
                @endif
            </ul>
        </div>
        <!-- Sidebar -->
    </div>
</div>
