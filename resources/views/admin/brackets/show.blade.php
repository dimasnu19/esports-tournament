@extends('admin.layouts.app')

@section('title', 'Bracket Turnamen')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Bracket Single Elimination</h4>
            <div class="page-title-right">
                <form method="GET" class="form-inline" onsubmit="if(this.tournament.value) window.location='{{ url('/admin/brackets') }}/' + this.tournament.value; return false;">
                    <select name="tournament" class="form-control form-control-sm mr-2" onchange="if(this.value) window.location='{{ url('/admin/brackets') }}/' + this.value;">
                        @forelse ($tournaments as $t)
                            <option value="{{ $t->id }}" {{ $tournament && $tournament->id === $t->id ? 'selected' : '' }}>
                                {{ $t->name }} ({{ strtoupper($t->status) }})
                            </option>
                        @empty
                            <option value="">Belum ada turnamen</option>
                        @endforelse
                    </select>
                </form>
            </div>
        </div>
    </div>
</div>

@if ($tournament)
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1">{{ $tournament->name }}</h5>
                        <p class="text-muted mb-0">
                            Game: <strong>{{ $tournament->game->name }}</strong> |
                            Status Turnamen: <span class="badge badge-primary text-uppercase">{{ $tournament->status }}</span> |
                            Tim Approved: <strong>{{ $approvedCount }}</strong> (Min: {{ max(4, $tournament->min_teams) }}) |
                            Publikasi:
                            <span class="badge badge-{{ $tournament->is_bracket_published ? 'success' : 'secondary' }}">
                                {{ $tournament->is_bracket_published ? 'Dipublikasikan' : 'Tersembunyi' }}
                            </span>
                        </p>
                    </div>
                    <div class="mt-2 mt-md-0">
                        @if ($regularRounds->isEmpty() && !$finalMatch)
                            <form action="{{ route('admin.brackets.generate', $tournament) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Generate bracket Single Elimination untuk {{ $tournament->name }}?')">
                                @csrf
                                <button type="submit" class="btn btn-primary waves-effect waves-light">
                                    <i class="mdi mdi-tournament mr-1"></i> Generate Bracket
                                </button>
                            </form>
                        @else
                            <form action="{{ route('admin.brackets.publish', $tournament) }}" method="POST" class="d-inline mr-1">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn {{ $tournament->is_bracket_published ? 'btn-warning' : 'btn-success' }}">
                                    {{ $tournament->is_bracket_published ? 'Sembunyikan Bracket' : 'Publikasikan Bracket' }}
                                </button>
                            </form>
                            <a href="{{ route('admin.matches.index', ['tournament_id' => $tournament->id]) }}" class="btn btn-outline-primary mr-1">
                                Atur Jadwal
                            </a>
                            <a href="{{ route('admin.matches.results', ['tournament_id' => $tournament->id]) }}" class="btn btn-outline-info">
                                Input Skor
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($regularRounds->isEmpty() && !$finalMatch)
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="mdi mdi-tournament display-4 text-muted"></i>
                <h5 class="mt-3">Bracket Belum Di-generate</h5>
                <p class="text-muted mb-0">
                    Pastikan status turnamen sudah <strong>Closed Registration</strong> dan minimal terdapat <strong>{{ max(4, $tournament->min_teams) }} tim Approved</strong>, lalu klik tombol <strong>Generate Bracket</strong>.
                </p>
            </div>
        </div>
    @else
        <!-- Visualisasi Bracket Per Ronde -->
        <div class="row flex-nowrap overflow-auto pb-3">
            @foreach ($regularRounds as $roundNumber => $matches)
                @php
                    $roundTitle = 'Ronde ' . $roundNumber;
                    if ($finalMatch && $roundNumber == $finalMatch->round - 1) {
                        $roundTitle = 'Semifinal (Ronde ' . $roundNumber . ')';
                    }
                @endphp
                <div class="col-md-4 col-lg-3" style="min-width: 280px;">
                    <div class="card bg-light">
                        <div class="card-header bg-primary text-white py-2">
                            <strong>{{ $roundTitle }}</strong>
                        </div>
                        <div class="card-body p-2">
                            @foreach ($matches as $match)
                                <div class="card mb-2 border">
                                    <div class="card-body p-2">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <small class="text-muted font-weight-semibold">Match #{{ $match->match_number }}</small>
                                            <span class="badge badge-soft-secondary text-uppercase">{{ $match->status }}</span>
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center py-1 px-2 rounded {{ $match->winner_id && $match->winner_id === $match->team1_id ? 'bg-soft-success font-weight-bold' : '' }}">
                                            <span>{{ $match->team1->name ?? 'TBD' }}</span>
                                            <span>{{ $match->score1 ?? '-' }}</span>
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center py-1 px-2 rounded {{ $match->winner_id && $match->winner_id === $match->team2_id ? 'bg-soft-success font-weight-bold' : '' }}">
                                            <span>{{ $match->team2->name ?? ($match->status === 'bye' ? 'BYE' : 'TBD') }}</span>
                                            <span>{{ $match->score2 ?? '-' }}</span>
                                        </div>

                                        @if ($match->scheduled_at)
                                            <div class="mt-1">
                                                <small class="text-muted"><i class="feather-clock"></i> {{ $match->scheduled_at->format('d M Y H:i') }}</small>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Final & Perebutan Juara 3 -->
            <div class="col-md-4 col-lg-3" style="min-width: 300px;">
                @if ($finalMatch)
                    <div class="card bg-light mb-3">
                        <div class="card-header bg-warning text-dark py-2">
                            <strong><i class="mdi mdi-trophy mr-1"></i> FINAL (Juara 1 &amp; 2)</strong>
                        </div>
                        <div class="card-body p-2">
                            <div class="card mb-0 border border-warning">
                                <div class="card-body p-2">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <small class="text-muted font-weight-semibold">Final Match</small>
                                        <span class="badge badge-soft-warning text-uppercase">{{ $finalMatch->status }}</span>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center py-1 px-2 rounded {{ $finalMatch->winner_id && $finalMatch->winner_id === $finalMatch->team1_id ? 'bg-soft-success font-weight-bold' : '' }}">
                                        <span>{{ $finalMatch->team1->name ?? 'Pemenang SF 1' }}</span>
                                        <span>{{ $finalMatch->score1 ?? '-' }}</span>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center py-1 px-2 rounded {{ $finalMatch->winner_id && $finalMatch->winner_id === $finalMatch->team2_id ? 'bg-soft-success font-weight-bold' : '' }}">
                                        <span>{{ $finalMatch->team2->name ?? 'Pemenang SF 2' }}</span>
                                        <span>{{ $finalMatch->score2 ?? '-' }}</span>
                                    </div>

                                    @if ($finalMatch->scheduled_at)
                                        <div class="mt-1">
                                            <small class="text-muted"><i class="feather-clock"></i> {{ $finalMatch->scheduled_at->format('d M Y H:i') }}</small>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($thirdPlaceMatch)
                    <div class="card bg-light">
                        <div class="card-header bg-secondary text-white py-2">
                            <strong><i class="mdi mdi-medal mr-1"></i> Perebutan Juara 3</strong>
                        </div>
                        <div class="card-body p-2">
                            <div class="card mb-0 border">
                                <div class="card-body p-2">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <small class="text-muted font-weight-semibold">3rd Place Match</small>
                                        <span class="badge badge-soft-secondary text-uppercase">{{ $thirdPlaceMatch->status }}</span>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center py-1 px-2 rounded {{ $thirdPlaceMatch->winner_id && $thirdPlaceMatch->winner_id === $thirdPlaceMatch->team1_id ? 'bg-soft-success font-weight-bold' : '' }}">
                                        <span>{{ $thirdPlaceMatch->team1->name ?? 'Kalah SF 1' }}</span>
                                        <span>{{ $thirdPlaceMatch->score1 ?? '-' }}</span>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center py-1 px-2 rounded {{ $thirdPlaceMatch->winner_id && $thirdPlaceMatch->winner_id === $thirdPlaceMatch->team2_id ? 'bg-soft-success font-weight-bold' : '' }}">
                                        <span>{{ $thirdPlaceMatch->team2->name ?? 'Kalah SF 2' }}</span>
                                        <span>{{ $thirdPlaceMatch->score2 ?? '-' }}</span>
                                    </div>

                                    @if ($thirdPlaceMatch->scheduled_at)
                                        <div class="mt-1">
                                            <small class="text-muted"><i class="feather-clock"></i> {{ $thirdPlaceMatch->scheduled_at->format('d M Y H:i') }}</small>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif
@else
    <div class="card">
        <div class="card-body text-center py-5">
            <p class="text-muted mb-0">Belum ada turnamen yang dibuat.</p>
        </div>
    </div>
@endif
@endsection
