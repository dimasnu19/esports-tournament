<!DOCTYPE html>
<html lang="id">

@include('admin.layouts.head')

<body>

    <!-- Begin page -->
    <div id="layout-wrapper">

        <header id="page-topbar">
            <div class="navbar-header">
                <!-- LOGO -->
                <div class="navbar-brand-box d-flex align-items-left">
                    <a href="{{ auth()->check() && auth()->user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}" class="logo">
                        <i class="mdi mdi-trophy-variant"></i>
                        <span>
                            {{ auth()->check() && auth()->user()->role === 'admin' ? 'ADMIN' : 'PESERTA' }}
                        </span>
                    </a>

                    <button type="button" class="btn btn-sm mr-2 d-lg-none px-3 font-size-16 header-item waves-effect waves-light" id="vertical-menu-btn">
                        <i class="fa fa-fw fa-bars"></i>
                    </button>
                </div>

                <div class="d-flex align-items-center">
                    @auth
                    @php
                        $topbarNotifications = collect();
                        if (auth()->user()->role === 'admin') {
                            $pendingRegs = \App\Models\Registration::with(['team', 'tournament'])
                                ->where('status', 'pending')
                                ->latest()
                                ->take(5)
                                ->get();
                            foreach ($pendingRegs as $reg) {
                                $topbarNotifications->push([
                                    'title' => 'Pendaftar Baru: ' . ($reg->team->name ?? 'Tim'),
                                    'desc' => ($reg->tournament->name ?? 'Turnamen') . ($reg->wave_number ? ' (Wave ' . $reg->wave_number . ')' : ''),
                                    'time' => $reg->created_at?->diffForHumans() ?? 'Baru saja',
                                    'url' => route('admin.registrations.index', ['status' => 'pending']),
                                    'icon' => 'mdi mdi-account-clock',
                                    'bg' => 'bg-warning',
                                ]);
                            }

                            $unscheduledCount = \App\Models\TournamentMatch::whereNull('scheduled_at')
                                ->whereNotIn('status', ['bye', 'completed', 'walkover'])
                                ->whereNotNull('team1_id')
                                ->whereNotNull('team2_id')
                                ->count();
                            if ($unscheduledCount > 0) {
                                $topbarNotifications->push([
                                    'title' => "{$unscheduledCount} Match Belum Dijadwalkan",
                                    'desc' => 'Segera atur tanggal dan jam pertandingan.',
                                    'time' => 'Jadwal',
                                    'url' => route('admin.matches.index'),
                                    'icon' => 'mdi mdi-calendar-clock',
                                    'bg' => 'bg-info',
                                ]);
                            }
                        } else {
                            $pendingInvites = \App\Models\TeamMember::with('team')
                                ->where('user_id', auth()->id())
                                ->where('status', 'pending')
                                ->latest()
                                ->take(5)
                                ->get();
                            foreach ($pendingInvites as $invite) {
                                $topbarNotifications->push([
                                    'title' => 'Undangan Tim: ' . ($invite->team->name ?? 'Tim'),
                                    'desc' => 'Anda diundang bergabung ke dalam tim.',
                                    'time' => $invite->created_at?->diffForHumans() ?? 'Baru saja',
                                    'url' => \Illuminate\Support\Facades\Route::has('user.teams.index') ? route('user.teams.index') : '#',
                                    'icon' => 'mdi mdi-account-plus',
                                    'bg' => 'bg-primary',
                                ]);
                            }
                        }
                    @endphp

                    <!-- Notifikasi Lonceng -->
                    <div class="dropdown d-inline-block">
                        <button type="button" class="btn header-item noti-icon waves-effect waves-light" id="page-header-notifications-dropdown"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="mdi mdi-bell"></i>
                            @if ($topbarNotifications->count() > 0)
                                <span class="badge badge-danger badge-pill">{{ $topbarNotifications->count() }}</span>
                            @endif
                        </button>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right p-0"
                            aria-labelledby="page-header-notifications-dropdown">
                            <div class="p-3">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <h6 class="m-0">Notifikasi</h6>
                                    </div>
                                    <div class="col-auto">
                                        <span class="badge badge-soft-primary">{{ $topbarNotifications->count() }} Baru</span>
                                    </div>
                                </div>
                            </div>
                            <div data-simplebar style="max-height: 230px;">
                                @forelse ($topbarNotifications as $notif)
                                    <a href="{{ $notif['url'] }}" class="text-reset notification-item">
                                        <div class="media">
                                            <div class="avatar-xs mr-3">
                                                <span class="avatar-title {{ $notif['bg'] }} rounded-circle">
                                                    <i class="{{ $notif['icon'] }}"></i>
                                                </span>
                                            </div>
                                            <div class="media-body">
                                                <h6 class="mt-0 mb-1">{{ $notif['title'] }}</h6>
                                                <p class="font-size-12 mb-1">{{ $notif['desc'] }}</p>
                                                <p class="font-size-12 mb-0 text-muted"><i class="mdi mdi-clock-outline"></i> {{ $notif['time'] }}</p>
                                            </div>
                                        </div>
                                    </a>
                                @empty
                                    <div class="p-3 text-center text-muted font-size-13">
                                        Belum ada notifikasi baru.
                                    </div>
                                @endforelse
                            </div>
                            @if (auth()->user()->role === 'admin')
                                <div class="p-2 border-top">
                                    <a class="btn btn-sm btn-light btn-block text-center" href="{{ route('admin.registrations.index') }}">
                                        <i class="mdi mdi-arrow-right-circle mr-1"></i> Lihat Pendaftaran
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="dropdown d-inline-block ml-2">
                        <button type="button" class="btn header-item waves-effect waves-light" id="page-header-user-dropdown"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <img class="rounded-circle header-profile-user" src="{{ auth()->user()->avatarUrl() ?? asset('images/admin-avatar.jpg') }}"
                                style="object-fit: cover;" alt="Header Avatar">
                            <span class="d-none d-sm-inline-block ml-1">{{ auth()->user()->name }}</span>
                            <span class="badge badge-soft-primary ml-1 d-none d-md-inline-block text-uppercase">{{ auth()->user()->role }}</span>
                            <i class="mdi mdi-chevron-down d-none d-sm-inline-block"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right">
                            <div class="dropdown-header noti-title">
                                <h6 class="text-overflow m-0">{{ auth()->user()->nickname ?? auth()->user()->email }}</h6>
                            </div>
                            <a class="dropdown-item d-flex align-items-center justify-content-between" href="{{ route('admin.profile.edit') }}">
                                <span>Profil Admin</span>
                                <i class="feather-user"></i>
                            </a>
                            <div class="dropdown-divider"></div>
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item d-flex align-items-center justify-content-between text-danger">
                                    <span>Log Out</span>
                                    <i class="feather-log-out"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    @endauth
                </div>
            </div>
        </header>

        <!-- ========== Left Sidebar Start ========== -->
        @include('admin.layouts.sidebar')
        <!-- Left Sidebar End -->

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">

                    @yield('content')

                </div>
            </div>

            @include('admin.layouts.footer')
        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->

    <!-- Overlay-->
    <div class="menu-overlay"></div>

    <!-- jQuery  -->
    @include('admin.layouts.scripts')
    @include('partials.flash-alert')

</body>

</html>
