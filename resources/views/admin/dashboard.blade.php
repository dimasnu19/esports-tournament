@extends('admin.layouts.app')

@section('title', auth()->check() && auth()->user()->role === 'admin' ? 'Dashboard Admin' : 'Dashboard Peserta')

@section('content')
@if (auth()->check() && auth()->user()->role === 'admin')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Dashboard Panitia Turnamen MLBB</h4>
            <div class="page-title-right">
                <a href="{{ route('admin.tournaments.create') }}" class="btn btn-sm btn-primary mr-1">
                    <i class="mdi mdi-plus mr-1"></i> Buat Event MLBB
                </a>
                <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                    <i class="feather-external-link mr-1"></i> Lihat Landing Page
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Alur Standar Kompetisi PRD Terbaru -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card bg-soft-primary border-0 mb-0">
            <div class="card-body py-3">
                <div class="d-flex flex-wrap align-items-center justify-content-between">
                    <div>
                        <span class="badge badge-primary mb-1">STANDAR KOMPETISI MLBB 5v5</span>
                        <h6 class="mb-1 text-primary font-weight-bold">
                            10 Wave (10 Tim/Wave &bull; BO1) &rarr; Jeda 1 Hari &rarr; Playoff 10 Juara Wave (Playoff BO3 &bull; Semifinal &amp; Juara 3 BO5 &bull; Grand Final BO7)
                        </h6>
                        <small class="text-muted">
                            Setiap juara Wave otomatis meraih <strong>1 Tiket Playoff</strong>. Setelah Grand Final (BO7) &amp; Juara 3 (BO5) tuntas, Title Juara 1/2/3 otomatis tercatat di riwayat akun pemain.
                        </small>
                    </div>
                    <div class="mt-2 mt-lg-0">
                        <a href="{{ route('admin.registrations.index') }}" class="btn btn-sm btn-primary mr-1">Verifikasi Wave</a>
                        <a href="{{ route('admin.brackets.show') }}" class="btn btn-sm btn-info">Kelola Bracket</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistik Utama -->
<div class="row">
    <div class="col-md-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <h6 class="text-uppercase font-size-12 text-muted mb-2">Peserta &amp; Tim MLBB</h6>
                        <span class="h3 mb-0">{{ $stats['total_users'] }}</span>
                        <small class="text-muted d-block mt-1">{{ $stats['total_teams'] }} Tim Terbentuk (5v5)</small>
                    </div>
                    <div class="col-auto">
                        <span class="badge badge-soft-primary p-2"><i class="feather-users font-size-18"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <h6 class="text-uppercase font-size-12 text-muted mb-2">Event MLBB Aktif</h6>
                        <span class="h3 mb-0">{{ $stats['active_tournaments'] }}</span>
                        <small class="text-muted d-block mt-1">{{ $stats['completed_tournaments'] ?? 0 }} Event Selesai</small>
                    </div>
                    <div class="col-auto">
                        <span class="badge badge-soft-success p-2"><i class="mdi mdi-trophy-outline font-size-18"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <h6 class="text-uppercase font-size-12 text-muted mb-2">Pendaftar Pending</h6>
                        <span class="h3 mb-0">{{ $stats['pending_registrations'] }}</span>
                        <small class="text-muted d-block mt-1">{{ $stats['approved_registrations'] ?? 0 }} Tim Approved di Wave</small>
                    </div>
                    <div class="col-auto">
                        <span class="badge badge-soft-warning p-2"><i class="feather-clock font-size-18"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <h6 class="text-uppercase font-size-12 text-muted mb-2">Tiket Playoff &amp; Jadwal</h6>
                        <span class="h3 mb-0">{{ $stats['playoff_tickets'] ?? 0 }}</span>
                        <small class="text-muted d-block mt-1">{{ $stats['scheduled_matches'] ?? 0 }} Match Terjadwal</small>
                    </div>
                    <div class="col-auto">
                        <span class="badge badge-soft-info p-2"><i class="mdi mdi-tournament font-size-18"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Monitoring Event 10 Wave / Playoff & Pendaftaran Terbaru -->
<div class="row">
    <div class="col-xl-7">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title mb-0">Monitoring Event, 10 Wave &amp; Playoff</h4>
                    <a href="{{ route('admin.tournaments.index') }}" class="btn btn-sm btn-outline-primary">Kelola Event</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-centered table-striped mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Event MLBB</th>
                                <th>Kuota Wave</th>
                                <th>Progres Kompetisi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($activeTournaments as $tournament)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.tournaments.show', $tournament) }}" class="font-weight-semibold text-body">
                                            {{ $tournament->name }}
                                        </a>
                                        <br>
                                        <small class="text-muted">
                                            Wave: {{ $tournament->start_date->format('d M Y') }}
                                            @if ($tournament->playoff_date)
                                                | Playoff: {{ $tournament->playoff_date->format('d M Y') }}
                                            @endif
                                        </small>
                                    </td>
                                    <td>
                                        <span class="font-weight-semibold">{{ $tournament->approved_registrations_count }}</span> / {{ $tournament->max_teams }}
                                        <br><small class="text-muted">10 Wave &times; 10</small>
                                    </td>
                                    <td>
                                        @if (($tournament->playoff_matches_count ?? 0) > 0)
                                            <span class="badge badge-soft-primary">Playoff Aktif (BO3/BO5/BO7)</span>
                                        @elseif (($tournament->wave_matches_count ?? 0) > 0)
                                            <span class="badge badge-soft-info">Wave BO1 ({{ $tournament->wave_winners_count ?? 0 }} Tiket)</span>
                                        @else
                                            <span class="badge badge-soft-secondary">Registrasi / Persiapan</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-soft-primary text-uppercase">{{ $tournament->status }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.brackets.show', $tournament) }}" class="btn btn-sm btn-outline-info" title="Bracket">
                                            <i class="mdi mdi-tournament"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Belum ada data turnamen.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-5">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title mb-0">Pendaftaran Tim Terbaru</h4>
                    <a href="{{ route('admin.registrations.index') }}" class="btn btn-sm btn-outline-primary">Evaluasi</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-centered table-striped mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Tim &amp; Roster</th>
                                <th>Event &amp; Wave</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentRegistrations as $reg)
                                <tr>
                                    <td>
                                        <span class="font-weight-semibold">{{ $reg->team->name }}</span>
                                        <br>
                                        <small class="text-muted">
                                            {{ $reg->team->captain->nickname ?? $reg->team->captain->name }}
                                            ({{ $reg->team->acceptedMembers->count() }}/5)
                                        </small>
                                    </td>
                                    <td>
                                        <span class="d-block">{{ \Illuminate\Support\Str::limit($reg->tournament->name, 22) }}</span>
                                        @if ($reg->wave_number)
                                            <span class="badge badge-soft-info">Wave {{ $reg->wave_number }}</span>
                                        @else
                                            <small class="text-muted">Auto Wave</small>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $badgeMap = [
                                                'pending' => 'warning',
                                                'approved' => 'success',
                                                'rejected' => 'danger',
                                                'disqualified' => 'dark',
                                            ];
                                        @endphp
                                        <span class="badge badge-{{ $badgeMap[$reg->status] ?? 'secondary' }} text-uppercase">
                                            {{ $reg->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Belum ada pendaftaran tim.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@else
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Dashboard Peserta</h4>
            <div class="page-title-right">
                <a href="{{ route('history') }}" class="btn btn-sm btn-outline-primary">
                    <i class="mdi mdi-medal mr-1"></i> Riwayat Event &amp; Title
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Statistik Peserta -->
<div class="row">
    <div class="col-md-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-uppercase font-size-12 text-muted mb-2">Tim Aktif</h6>
                <span class="h5 mb-0">{{ $participantStats['team_name'] ?? '-' }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-uppercase font-size-12 text-muted mb-2">Roster Tim</h6>
                <span class="h3 mb-0">{{ $participantStats['member_count'] ?? 0 }} / 5</span>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-uppercase font-size-12 text-muted mb-2">Event Diikuti</h6>
                <span class="h3 mb-0">{{ $participantStats['total_events'] ?? 0 }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-uppercase font-size-12 text-muted mb-2">Title Juara (1/2/3)</h6>
                <span class="h3 mb-0 text-warning">{{ $participantStats['total_titles'] ?? 0 }}</span>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title mb-0">Jadwal Pertandingan Tim</h4>
                    <a href="{{ route('user.teams.index') }}" class="btn btn-sm btn-outline-primary">Kelola Tim</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-centered table-striped mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Event</th>
                                <th>Lawan / Pasangan</th>
                                <th>Jadwal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse (($upcomingMatches ?? collect()) as $match)
                                <tr>
                                    <td>{{ $match->tournament->name ?? '-' }}</td>
                                    <td>{{ $match->team1->name ?? 'TBD' }} vs {{ $match->team2->name ?? 'TBD' }}</td>
                                    <td>{{ $match->scheduled_at ? $match->scheduled_at->format('d M Y H:i') : '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Belum ada jadwal pertandingan terdekat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title mb-0">Title Prestasi Event</h4>
                    <a href="{{ route('user.tournaments.index') }}" class="btn btn-sm btn-primary">Daftar Turnamen</a>
                </div>
                @if (isset($earnedTitles) && $earnedTitles->isNotEmpty())
                    <ul class="list-group">
                        @foreach ($earnedTitles as $title)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span><i class="mdi mdi-trophy text-warning mr-1"></i> {{ $title->title }}</span>
                                <span class="badge badge-primary">{{ $title->team_name }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted mb-0">Belum ada Title Juara 1, 2, atau 3 yang diraih. Daftarkan tim Anda dan menangkan event MLBB!</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endif
@endsection
