@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Dashboard Admin</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Admin</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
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
                        <h6 class="text-uppercase font-size-12 text-muted mb-2">Total Peserta</h6>
                        <span class="h3 mb-0">{{ $stats['total_users'] }}</span>
                    </div>
                    <div class="col-auto">
                        <span class="badge badge-soft-primary p-2"><i class="feather-user font-size-18"></i></span>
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
                        <h6 class="text-uppercase font-size-12 text-muted mb-2">Total Tim</h6>
                        <span class="h3 mb-0">{{ $stats['total_teams'] }}</span>
                    </div>
                    <div class="col-auto">
                        <span class="badge badge-soft-info p-2"><i class="feather-users font-size-18"></i></span>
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
                        <h6 class="text-uppercase font-size-12 text-muted mb-2">Turnamen Aktif</h6>
                        <span class="h3 mb-0">{{ $stats['active_tournaments'] }}</span>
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
                    </div>
                    <div class="col-auto">
                        <span class="badge badge-soft-warning p-2"><i class="feather-clock font-size-18"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Ringkasan Turnamen & Pendaftaran Terbaru -->
<div class="row">
    <div class="col-xl-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title mb-0">Turnamen Terbaru</h4>
                    <a href="{{ route('admin.tournaments.index') }}" class="btn btn-sm btn-outline-primary">Kelola Turnamen</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-centered table-striped mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Turnamen</th>
                                <th>Game</th>
                                <th>Tim Approved</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($activeTournaments as $tournament)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.tournaments.show', $tournament) }}" class="font-weight-semibold text-body">
                                            {{ $tournament->name }}
                                        </a>
                                    </td>
                                    <td>{{ $tournament->game->name }}</td>
                                    <td>{{ $tournament->approved_registrations_count }} / {{ $tournament->max_teams }}</td>
                                    <td>
                                        <span class="badge badge-soft-primary text-uppercase">{{ $tournament->status }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Belum ada data turnamen.</td>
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
                    <h4 class="card-title mb-0">Pendaftaran Tim Terbaru</h4>
                    <a href="{{ route('admin.registrations.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-centered table-striped mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Tim</th>
                                <th>Kapten</th>
                                <th>Turnamen</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentRegistrations as $reg)
                                <tr>
                                    <td class="font-weight-semibold">{{ $reg->team->name }}</td>
                                    <td>{{ $reg->team->captain->name }}</td>
                                    <td>{{ $reg->tournament->name }}</td>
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
                                    <td colspan="4" class="text-center text-muted">Belum ada pendaftaran tim.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
