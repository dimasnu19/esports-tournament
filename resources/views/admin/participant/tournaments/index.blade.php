@extends('admin.layouts.app')

@section('title', 'Daftar Turnamen')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Daftar Event Mobile Legends</h4>
            <a href="{{ route('user.registrations.index') }}" class="btn btn-outline-primary btn-sm">
                Status Pendaftaran Tim
            </a>
        </div>
    </div>
</div>

@if (!$captainedTeam)
    <div class="alert alert-warning">
        Anda belum menjadi <strong>Kapten Tim</strong>. Hanya Kapten Tim (dengan 5 anggota aktif) yang dapat mendaftarkan tim ke turnamen.
        <a href="{{ route('user.teams.index') }}" class="font-weight-bold ml-1">Ke Tim Saya</a>
    </div>
@else
    <div class="alert alert-info">
        Tim Anda: <strong>{{ $captainedTeam->name }}</strong> |
        Roster Aktif: <strong>{{ $captainedTeam->acceptedMembers->count() }} / {{ $captainedTeam->game->team_size ?? 5 }}</strong> pemain.
    </div>
@endif

<div class="row">
    @forelse ($tournaments as $tour)
        @php
            $regStatus = $registeredTournamentIds->get($tour->id);
        @endphp
        <div class="col-md-6 col-xl-4 mb-3">
            <div class="card h-100">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge badge-{{ $tour->status === 'open' ? 'success' : 'secondary' }} text-uppercase">
                                {{ $tour->status }}
                            </span>
                            <span class="text-muted small">
                                {{ $tour->approved_registrations_count }} / {{ $tour->max_teams }} Tim
                            </span>
                        </div>
                        <h5 class="card-title mb-1">{{ $tour->name }}</h5>
                        <p class="text-muted small mb-2">
                            Mobile Legends: Bang Bang (5v5) &bull; 10 Wave (BO1) &rarr; Playoff (BO3/BO5/BO7)
                        </p>
                        <ul class="list-unstyled small text-muted mb-3">
                            <li>Batas Daftar: <strong>{{ $tour->registration_deadline->format('d M Y') }}</strong></li>
                            <li>Mulai Wave: <strong>{{ $tour->start_date->format('d M Y') }}</strong></li>
                            @if ($tour->playoff_date)
                                <li>Mulai Playoff: <strong>{{ $tour->playoff_date->format('d M Y') }}</strong></li>
                            @endif
                            @if ($tour->prize_info)
                                <li>Hadiah: <strong>{{ $tour->prize_info }}</strong></li>
                            @endif
                        </ul>
                    </div>

                    <div>
                        @if ($regStatus)
                            <span class="badge badge-info d-block py-2 text-uppercase">
                                Sudah Terdaftar ({{ $regStatus }})
                            </span>
                        @elseif ($tour->status === 'open' && $captainedTeam)
                            <form action="{{ route('user.registrations.store', $tour) }}" method="POST">
                                @csrf
                                <div class="form-group mb-2">
                                    <select name="wave_number" class="form-control form-control-sm">
                                        <option value="">Auto Pilih Wave Tersedia</option>
                                        @for ($w = 1; $w <= 10; $w++)
                                            @php
                                                $wCount = $tour->approvedRegistrations->where('wave_number', $w)->count();
                                            @endphp
                                            <option value="{{ $w }}" {{ $wCount >= 10 ? 'disabled' : '' }}>
                                                Wave {{ $w }} ({{ $wCount }}/10 Tim)
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary btn-block btn-sm"
                                        onclick="return confirm('Daftarkan tim {{ $captainedTeam->name }} ke {{ $tour->name }}?')">
                                    Daftarkan Tim (Gratis Rp0)
                                </button>
                            </form>
                        @else
                            <a href="{{ route('tournaments.show', $tour->id) }}" class="btn btn-outline-secondary btn-block btn-sm" target="_blank">
                                Lihat Detail Event
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-4 text-muted">
                    Belum ada event turnamen yang dibuka saat ini.
                </div>
            </div>
        </div>
    @endforelse
</div>
@endsection
