@extends('admin.layouts.app')

@section('title', 'Detail Turnamen')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Detail Turnamen: {{ $tournament->name }}</h4>
            <div class="page-title-right">
                <a href="{{ route('admin.brackets.show', $tournament) }}" class="btn btn-primary mr-1">
                    <i class="mdi mdi-tournament mr-1"></i> Kelola Bracket
                </a>
                <a href="{{ route('admin.tournaments.index') }}" class="btn btn-light">Kembali</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-3">Informasi Turnamen</h4>
                <table class="table table-sm mb-0">
                    <tr>
                        <th width="160">Game</th>
                        <td>{{ $tournament->game->name }} ({{ $tournament->game->team_size }} pemain/tim)</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td><span class="badge badge-primary text-uppercase">{{ $tournament->status }}</span></td>
                    </tr>
                    <tr>
                        <th>Batas Pendaftaran</th>
                        <td>{{ $tournament->registration_deadline->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Mulai Wave</th>
                        <td>{{ $tournament->start_date->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Playoff (Jeda 1 Hari)</th>
                        <td>{{ $tournament->playoff_date ? $tournament->playoff_date->format('d M Y') : 'Otomatis H+2 dari jadwal Wave' }}</td>
                    </tr>
                    <tr>
                        <th>Format Kompetisi</th>
                        <td>10 Wave (10 Tim/Wave &bull; BO1) &rarr; Playoff (BO3 / SF BO5 / Final BO7)</td>
                    </tr>
                    <tr>
                        <th>Kuota Tim</th>
                        <td>Min {{ $tournament->min_teams }} / Max {{ $tournament->max_teams }}</td>
                    </tr>
                    <tr>
                        <th>Jenis &amp; Biaya Pendaftaran</th>
                        <td>
                            @if ($tournament->isPaid())
                                <span class="badge badge-warning text-dark">Event Berbayar</span>
                                <strong class="ml-1">{{ $tournament->formattedFee() }}</strong>
                                <small class="text-muted d-block">Via Payment Gateway Sandbox Simulator</small>
                            @else
                                <span class="badge badge-success">Event Gratis (Rp0)</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Hadiah</th>
                        <td>{{ $tournament->prize_info ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th>Publikasi Bracket</th>
                        <td>
                            <span class="badge badge-{{ $tournament->is_bracket_published ? 'success' : 'secondary' }}">
                                {{ $tournament->is_bracket_published ? 'Dipublikasikan' : 'Belum Dipublikasikan' }}
                            </span>
                        </td>
                    </tr>
                </table>

                <hr>
                <h6>Distribusi Tim Approved per Wave (10 Wave &times; 10 Tim):</h6>
                <div class="d-flex flex-wrap">
                    @for ($w = 1; $w <= 10; $w++)
                        @php
                            $wCount = $tournament->registrations->where('status', 'approved')->where('wave_number', $w)->count();
                        @endphp
                        <span class="badge badge-{{ $wCount >= 10 ? 'primary' : ($wCount > 0 ? 'soft-info' : 'light') }} mr-1 mb-1 p-2">
                            Wave {{ $w }}: {{ $wCount }}/10
                        </span>
                    @endfor
                </div>

                @if ($tournament->description)
                    <hr>
                    <h6>Deskripsi:</h6>
                    <p class="text-muted mb-0">{{ $tournament->description }}</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title mb-0">Daftar Tim Pendaftar ({{ $tournament->registrations->count() }})</h4>
                    <a href="{{ route('admin.registrations.index', ['tournament_id' => $tournament->id]) }}" class="btn btn-sm btn-outline-primary">
                        Verifikasi Pendaftaran
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-centered table-striped mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Nama Tim</th>
                                <th>Kapten</th>
                                <th>Wave</th>
                                <th>Pembayaran</th>
                                <th>Anggota Aktif</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($tournament->registrations as $reg)
                                <tr>
                                    <td class="font-weight-semibold">{{ $reg->team->name }}</td>
                                    <td>{{ $reg->team->captain->name }}</td>
                                    <td>
                                        @if ($reg->wave_number)
                                            <span class="badge badge-soft-info">Wave {{ $reg->wave_number }}</span>
                                        @else
                                            <span class="text-muted">Auto</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if (!$tournament->isPaid())
                                            <span class="badge badge-soft-success">Gratis</span>
                                        @elseif ($reg->payment)
                                            <span class="badge badge-{{ $reg->payment->status === 'paid' ? 'success' : ($reg->payment->status === 'pending' ? 'info' : 'warning') }} text-uppercase">
                                                {{ $reg->payment->status }}
                                            </span>
                                            <small class="d-block text-muted">{{ $reg->payment->invoice_code }}</small>
                                        @else
                                            <span class="badge badge-secondary">Belum Ada Invoice</span>
                                        @endif
                                    </td>
                                    <td>{{ $reg->team->acceptedMembers->count() }} / {{ $tournament->game->team_size }}</td>
                                    <td><span class="badge badge-soft-primary text-uppercase">{{ $reg->status }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-3">Belum ada tim yang mendaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Jadwal Pertandingan Langsung pada Turnamen Ini -->
<div class="row mt-3">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title mb-0">Jadwal Pertandingan Turnamen ({{ $tournament->matches->count() }})</h4>
                    <a href="{{ route('admin.matches.results', ['tournament_id' => $tournament->id]) }}" class="btn btn-sm btn-outline-info">
                        Ke Input Skor
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-centered table-striped mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Tahap &amp; Ronde</th>
                                <th>Tim 1 vs Tim 2</th>
                                <th>Status</th>
                                <th>Waktu Terjadwal</th>
                                <th width="320">Atur Jadwal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($tournament->matches->sortBy('round')->sortBy('match_number') as $match)
                                <tr>
                                    <td>
                                        <span class="badge badge-{{ $match->stage === 'wave' ? 'info' : 'primary' }}">
                                            {{ $match->stage === 'wave' ? 'Wave ' . $match->wave_number : 'Playoff' }}
                                        </span>
                                        @if ($match->best_of)
                                            <span class="badge badge-dark">BO{{ $match->best_of }}</span>
                                        @endif
                                        <small class="d-block text-muted">Ronde {{ $match->round }} &bull; M#{{ $match->match_number }}</small>
                                    </td>
                                    <td class="font-weight-semibold">
                                        {{ $match->team1->name ?? 'TBD' }} <span class="text-muted">vs</span> {{ $match->team2->name ?? ($match->status === 'bye' ? 'BYE' : 'TBD') }}
                                    </td>
                                    <td><span class="badge badge-soft-primary text-uppercase">{{ $match->status }}</span></td>
                                    <td>{{ $match->scheduled_at ? $match->scheduled_at->format('d M Y H:i') : 'Belum dijadwalkan' }}</td>
                                    <td>
                                        @if ($match->status !== 'bye')
                                            <form action="{{ route('admin.matches.schedule', $match) }}" method="POST" class="form-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="datetime-local" name="scheduled_at" class="form-control form-control-sm mr-2"
                                                       value="{{ $match->scheduled_at ? $match->scheduled_at->format('Y-m-d\TH:i') : '' }}" required>
                                                <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                                            </form>
                                        @else
                                            <span class="text-muted small">Lolos Otomatis (Bye)</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">Belum ada pertandingan. Generate bracket terlebih dahulu.</td>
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
