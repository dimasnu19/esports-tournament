@extends('admin.layouts.app')

@section('title', 'Input Skor & Hasil')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Input Skor &amp; Hasil Pertandingan</h4>
            <div class="page-title-right">
                <form method="GET" action="{{ route('admin.matches.results') }}" class="form-inline">
                    <select name="tournament_id" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
                        @forelse ($tournaments as $t)
                            <option value="{{ $t->id }}" {{ $selectedTournament && $selectedTournament->id === $t->id ? 'selected' : '' }}>
                                {{ $t->name }} ({{ strtoupper($t->status) }})
                            </option>
                        @empty
                            <option value="">Belum ada turnamen</option>
                        @endforelse
                    </select>
                    <select name="stage" class="form-control form-control-sm" onchange="this.form.submit()">
                        <option value="">Semua Fase</option>
                        <option value="wave" {{ ($stageFilter ?? '') === 'wave' ? 'selected' : '' }}>Babak 10 Wave (BO1)</option>
                        <option value="playoff" {{ ($stageFilter ?? '') === 'playoff' ? 'selected' : '' }}>Babak Playoff (BO3/BO5/BO7)</option>
                    </select>
                </form>
            </div>
        </div>
    </div>
</div>

@if ($podium)
    <div class="row mb-3">
        <div class="col-md-4">
            <div class="card border border-warning">
                <div class="card-body text-center">
                    <span class="badge badge-warning mb-2">JUARA 1</span>
                    <h4 class="mb-0">{{ $podium['first']->name ?? '-' }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border border-secondary">
                <div class="card-body text-center">
                    <span class="badge badge-secondary mb-2">JUARA 2</span>
                    <h4 class="mb-0">{{ $podium['second']->name ?? '-' }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border border-info">
                <div class="card-body text-center">
                    <span class="badge badge-info mb-2">JUARA 3</span>
                    <h4 class="mb-0">{{ $podium['third']->name ?? 'Menunggu Perebutan Juara 3' }}</h4>
                </div>
            </div>
        </div>
    </div>
@endif

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                @if ($selectedTournament)
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="card-title mb-0">Hasil Pertandingan: {{ $selectedTournament->name }}</h4>
                        <a href="{{ route('admin.brackets.show', $selectedTournament) }}" class="btn btn-sm btn-outline-primary">
                            Lihat Bracket
                        </a>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-centered table-striped mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Ronde / Jenis</th>
                                <th>Tim 1 vs Tim 2</th>
                                <th>Status</th>
                                <th>Pemenang</th>
                                <th width="340">Input Skor (Single Elimination)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($matches as $match)
                                <tr>
                                    <td>
                                        @if ($match->stage === 'wave')
                                            <span class="badge badge-info mb-1">Wave {{ $match->wave_number }}</span>
                                        @else
                                            <span class="badge badge-primary mb-1">Playoff</span>
                                        @endif
                                        @if ($match->best_of)
                                            <span class="badge badge-dark mb-1">BO{{ $match->best_of }}</span>
                                        @endif
                                        <br>
                                        <strong>Ronde {{ $match->round }} - Match #{{ $match->match_number }}</strong>
                                        <br>
                                        <small class="text-muted text-uppercase">{{ str_replace('_', ' ', $match->match_type) }}</small>
                                    </td>
                                    <td>
                                        <span class="font-weight-semibold">{{ $match->team1->name ?? 'TBD' }}</span>
                                        <span class="mx-1 text-muted">vs</span>
                                        <span class="font-weight-semibold">{{ $match->team2->name ?? ($match->status === 'bye' ? 'BYE' : 'TBD') }}</span>
                                        @if ($match->scheduled_at)
                                            <br><small class="text-muted">{{ $match->scheduled_at->format('d M Y H:i') }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-soft-primary text-uppercase">{{ $match->status }}</span>
                                    </td>
                                    <td>
                                        @if ($match->winner)
                                            <span class="badge badge-success">{{ $match->winner->name }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($match->team1_id && $match->team2_id && !in_array($match->status, ['bye', 'walkover'], true))
                                            @php
                                                $winTarget = $match->best_of ? (int) ceil(((int) $match->best_of) / 2) : null;
                                            @endphp
                                            <form action="{{ route('admin.matches.score', $match) }}" method="POST" class="form-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="number" name="score1" min="0" @if($winTarget) max="{{ $winTarget }}" @endif class="form-control form-control-sm mr-1" style="width: 68px;"
                                                       value="{{ $match->score1 }}" placeholder="Skor 1" required>
                                                <span class="mx-1">-</span>
                                                <input type="number" name="score2" min="0" @if($winTarget) max="{{ $winTarget }}" @endif class="form-control form-control-sm mx-1" style="width: 68px;"
                                                       value="{{ $match->score2 }}" placeholder="Skor 2" required>
                                                <button type="submit" class="btn btn-sm btn-success ml-1">Simpan</button>
                                            </form>
                                            @if ($winTarget)
                                                <small class="text-muted d-block mt-1">Target BO{{ $match->best_of }}: Pemenang wajib skor <strong>{{ $winTarget }}</strong></small>
                                            @endif
                                        @elseif ($match->status === 'bye')
                                            <span class="text-muted small">Otomatis Lolos (Bye)</span>
                                        @elseif ($match->status === 'walkover')
                                            <span class="text-danger small">Menang Walkover (WO)</span>
                                        @else
                                            <span class="text-muted small">Menunggu tim dari ronde sebelumnya</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        Belum ada pertandingan untuk turnamen ini.
                                    </td>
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
