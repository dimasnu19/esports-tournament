@extends('admin.layouts.app')

@section('title', 'Bracket Turnamen MLBB')

@section('styles')
<style>
    /* Visual Pohon Bracket Turnamen MLBB (Pure CSS Flexbox Connector Tree) */
    .mlbb-arena-wrap {
        background: linear-gradient(145deg, #0f172a 0%, #1e293b 60%, #111827 100%);
        border-radius: 12px;
        padding: 20px;
        color: #f8fafc;
        overflow-x: auto;
        border: 1px solid rgba(245, 158, 11, 0.25);
        box-shadow: inset 0 0 40px rgba(0, 0, 0, 0.35);
    }
    .mlbb-tree {
        display: flex;
        align-items: stretch;
        min-width: max-content;
        padding-bottom: 6px;
    }
    .mlbb-col {
        display: flex;
        flex-direction: column;
        width: 248px;
        margin-right: 44px;
        flex-shrink: 0;
    }
    .mlbb-col--champion {
        width: 220px;
        margin-right: 0;
    }
    .mlbb-col-head {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(245, 158, 11, 0.35);
        border-radius: 8px;
        padding: 8px 12px;
        margin-bottom: 16px;
        text-align: center;
        min-height: 54px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .mlbb-col-head-title {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.7px;
        text-transform: uppercase;
        color: #fbbf24;
        line-height: 1.2;
    }
    .mlbb-col-head-sub {
        font-size: 11px;
        color: #cbd5e1;
        margin-top: 2px;
    }
    .mlbb-col-body {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-around;
    }
    .mlbb-pair {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-around;
        position: relative;
    }
    .mlbb-slot {
        flex: 1;
        display: flex;
        align-items: center;
        position: relative;
        padding: 8px 0;
    }
    /* Garis masuk dari ronde sebelumnya */
    .mlbb-slot.has-in::before {
        content: "";
        position: absolute;
        left: -22px;
        top: 50%;
        width: 22px;
        border-top: 2px solid rgba(245, 158, 11, 0.75);
    }
    /* Garis keluar pasangan atas (───┐) */
    .mlbb-slot--top::after {
        content: "";
        position: absolute;
        right: -22px;
        top: 50%;
        bottom: 0;
        width: 22px;
        border-top: 2px solid rgba(245, 158, 11, 0.75);
        border-right: 2px solid rgba(245, 158, 11, 0.75);
        border-top-right-radius: 6px;
    }
    /* Garis keluar pasangan bawah (───┘) */
    .mlbb-slot--bottom::after {
        content: "";
        position: absolute;
        right: -22px;
        top: 0;
        bottom: 50%;
        width: 22px;
        border-bottom: 2px solid rgba(245, 158, 11, 0.75);
        border-right: 2px solid rgba(245, 158, 11, 0.75);
        border-bottom-right-radius: 6px;
    }
    /* Garis lurus keluar dari Final menuju Champion */
    .mlbb-slot--final::after {
        content: "";
        position: absolute;
        right: -22px;
        top: 50%;
        width: 22px;
        border-top: 2px solid #fbbf24;
    }
    .mlbb-card {
        width: 100%;
        background: #1e293b;
        border: 1px solid rgba(148, 163, 184, 0.28);
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
        transition: border-color 0.2s ease, transform 0.2s ease;
    }
    .mlbb-card:hover {
        border-color: #fbbf24;
    }
    .mlbb-card--bye {
        border-style: dashed;
        border-color: rgba(148, 163, 184, 0.35);
        background: rgba(30, 41, 59, 0.72);
    }
    .mlbb-card--grandfinal {
        border-color: rgba(251, 191, 36, 0.75);
        box-shadow: 0 0 20px rgba(245, 158, 11, 0.18);
    }
    .mlbb-card-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 5px 10px;
        background: rgba(15, 23, 42, 0.75);
        font-size: 11px;
        color: #94a3b8;
        border-bottom: 1px solid rgba(148, 163, 184, 0.15);
    }
    .mlbb-bo-pill {
        background: rgba(245, 158, 11, 0.18);
        color: #fbbf24;
        border: 1px solid rgba(245, 158, 11, 0.4);
        border-radius: 4px;
        padding: 1px 6px;
        font-size: 10px;
        font-weight: 700;
    }
    .mlbb-team-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 7px 10px;
        font-size: 12.5px;
        color: #e2e8f0;
        border-bottom: 1px solid rgba(148, 163, 184, 0.12);
    }
    .mlbb-team-row:last-child {
        border-bottom: none;
    }
    .mlbb-team-row.is-winner {
        background: linear-gradient(90deg, rgba(16, 185, 129, 0.2) 0%, rgba(16, 185, 129, 0.04) 100%);
        color: #ffffff;
        font-weight: 700;
        border-left: 3px solid #10b981;
    }
    .mlbb-team-row.is-loser {
        opacity: 0.58;
    }
    .mlbb-team-info {
        display: flex;
        align-items: center;
        gap: 7px;
        min-width: 0;
        flex: 1;
    }
    .mlbb-team-tag {
        width: 22px;
        height: 22px;
        border-radius: 5px;
        background: #334155;
        color: #fbbf24;
        font-size: 10px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .mlbb-team-name {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .mlbb-team-score {
        min-width: 24px;
        height: 22px;
        border-radius: 4px;
        background: rgba(15, 23, 42, 0.75);
        color: #f8fafc;
        font-size: 12px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 6px;
        margin-left: 8px;
    }
    .mlbb-team-row.is-winner .mlbb-team-score {
        background: #10b981;
        color: #052e16;
    }
    .mlbb-card-foot {
        padding: 4px 10px;
        background: rgba(15, 23, 42, 0.45);
        font-size: 10.5px;
        color: #94a3b8;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .mlbb-champion-box {
        width: 100%;
        background: linear-gradient(145deg, rgba(245, 158, 11, 0.22) 0%, rgba(15, 23, 42, 0.92) 100%);
        border: 2px solid #fbbf24;
        border-radius: 10px;
        padding: 16px 12px;
        text-align: center;
        box-shadow: 0 0 24px rgba(245, 158, 11, 0.22);
    }
    .mlbb-third-wrap {
        margin-top: 18px;
        padding-top: 16px;
        border-top: 1px dashed rgba(148, 163, 184, 0.25);
        display: flex;
        justify-content: flex-end;
    }
    .mlbb-third-box {
        width: 280px;
    }
</style>
@endsection

@section('content')
@php
    $resolveMlbbRoundTitle = function (int $round, int $totalRounds, bool $isWave = false): string {
        if ($round >= $totalRounds) {
            return $isWave ? 'Final Wave (Tiket Playoff)' : 'Grand Final';
        }
        $diff = $totalRounds - $round;
        return match ($diff) {
            1 => 'Semifinal',
            2 => 'Quarterfinal (8 Besar)',
            3 => 'Play-In (16 Besar)',
            default => 'Eliminasi R' . $round,
        };
    };

    $resolvePlayoffBo = function (int $round, int $totalRounds, string $matchType, ?int $dbBestOf): string {
        if (!empty($dbBestOf)) {
            return 'BO' . (int) $dbBestOf;
        }
        if ($matchType === 'final') {
            return 'BO7';
        }
        if ($matchType === 'third_place' || $round === $totalRounds - 1) {
            return 'BO5';
        }
        return 'BO3';
    };
@endphp

<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Bracket Turnamen Mobile Legends: Bang Bang</h4>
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
                            Status: <span class="badge badge-primary text-uppercase">{{ $tournament->status }}</span> |
                            Tim Approved: <strong>{{ $approvedCount }} / {{ $tournament->max_teams }}</strong> |
                            Publikasi:
                            <span class="badge badge-{{ $tournament->is_bracket_published ? 'success' : 'secondary' }}">
                                {{ $tournament->is_bracket_published ? 'Dipublikasikan' : 'Tersembunyi' }}
                            </span>
                        </p>
                    </div>
                    <div class="mt-2 mt-md-0">
                        @if ($waveGroups->isEmpty() && $regularRounds->isEmpty() && !$finalMatch)
                            <form action="{{ route('admin.brackets.generate-waves', $tournament) }}" method="POST" class="d-inline mr-1"
                                  onsubmit="return confirm('Generate bracket kualifikasi 10 Wave (BO1) untuk {{ $tournament->name }}?')">
                                @csrf
                                <button type="submit" class="btn btn-info waves-effect waves-light">
                                    <i class="mdi mdi-layers-outline mr-1"></i> Generate 10 Wave (BO1)
                                </button>
                            </form>
                            <form action="{{ route('admin.brackets.generate', $tournament) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Generate bracket Single Elimination langsung untuk {{ $tournament->name }}?')">
                                @csrf
                                <button type="submit" class="btn btn-primary waves-effect waves-light">
                                    <i class="mdi mdi-tournament mr-1"></i> Generate Bracket
                                </button>
                            </form>
                        @else
                            @if ($waveGroups->isNotEmpty() && $regularRounds->isEmpty() && !$finalMatch)
                                <form action="{{ route('admin.brackets.generate-playoff', $tournament) }}" method="POST" class="d-inline mr-1"
                                      onsubmit="return confirm('Generate bracket Playoff (BO3 / SF BO5 / Final BO7) dari pemenang Wave?')">
                                    @csrf
                                    <button type="submit" class="btn btn-primary waves-effect waves-light">
                                        <i class="mdi mdi-trophy-outline mr-1"></i> Generate Playoff ({{ $waveWinnersCount }} Juara Wave)
                                    </button>
                                </form>
                            @endif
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

    {{-- BAGIAN 1: POHON BRACKET 10 WAVE (BO1) --}}
    @if ($waveGroups->isNotEmpty())
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="card-title mb-1">Babak Kualifikasi 10 Wave (Single Elimination &bull; BO1)</h5>
                        <small class="text-muted">Setiap Wave berisi maksimal 10 tim &bull; Juara masing-masing Wave meraih 1 Tiket Playoff</small>
                    </div>
                    <span class="badge badge-info p-2">
                        Tiket Playoff Terkumpul: {{ $waveWinnersCount }} / {{ $waveGroups->count() }} Wave
                    </span>
                </div>

                <ul class="nav nav-pills mb-3" role="tablist">
                    @foreach ($waveGroups as $waveNum => $wMatches)
                        @php
                            $wFinalTab = $wMatches->firstWhere('match_type', 'final');
                        @endphp
                        <li class="nav-item mr-1 mb-1">
                            <a class="nav-link {{ $loop->first ? 'active' : '' }}"
                               data-toggle="pill"
                               href="#admin-wave-{{ $waveNum }}"
                               role="tab">
                                Wave {{ $waveNum }}
                                @if ($wFinalTab && $wFinalTab->winner)
                                    <i class="mdi mdi-check-circle text-warning ml-1"></i>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>

                <div class="tab-content">
                    @foreach ($waveGroups as $waveNum => $wMatches)
                        @php
                            $waveRounds = $wMatches->sortBy('match_number')->groupBy('round')->sortKeys();
                            $maxWaveRound = (int) $waveRounds->keys()->max();
                            $waveRoundKeys = $waveRounds->keys()->values();
                            $waveFinalMatch = $wMatches->firstWhere('match_type', 'final');
                        @endphp
                        <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="admin-wave-{{ $waveNum }}" role="tabpanel">
                            <div class="mlbb-arena-wrap">
                                <div class="mlbb-tree">
                                    @foreach ($waveRoundKeys as $rIdx => $roundNum)
                                        @php
                                            $rMatches = $waveRounds->get($roundNum)->sortBy('match_number')->values();
                                            $hasPrev = $rIdx > 0;
                                            $hasNext = $rIdx < ($waveRoundKeys->count() - 1);
                                            $rTitle = $resolveMlbbRoundTitle((int) $roundNum, $maxWaveRound, true);
                                        @endphp
                                        <div class="mlbb-col">
                                            <div class="mlbb-col-head">
                                                <div class="mlbb-col-head-title">{{ $rTitle }}</div>
                                                <div class="mlbb-col-head-sub">Wave {{ $waveNum }} &bull; Best of 1 (BO1)</div>
                                            </div>
                                            <div class="mlbb-col-body">
                                                @if ($hasNext && $rMatches->count() >= 2)
                                                    @foreach ($rMatches->chunk(2) as $pair)
                                                        @php $pairItems = $pair->values(); @endphp
                                                        <div class="mlbb-pair">
                                                            @foreach ($pairItems as $pIdx => $m)
                                                                @php
                                                                    $slotConn = $pIdx === 0 ? 'mlbb-slot--top' : 'mlbb-slot--bottom';
                                                                    $t1Win = $m->winner_id && (int) $m->winner_id === (int) $m->team1_id;
                                                                    $t2Win = $m->winner_id && (int) $m->winner_id === (int) $m->team2_id;
                                                                    $t1Name = $m->team1->name ?? 'TBD';
                                                                    $t2Name = $m->team2->name ?? ($m->status === 'bye' ? 'DIRECT SEED (BYE)' : 'TBD');
                                                                @endphp
                                                                <div class="mlbb-slot {{ $hasPrev ? 'has-in' : '' }} {{ $slotConn }}">
                                                                    <div class="mlbb-card {{ $m->status === 'bye' ? 'mlbb-card--bye' : '' }}">
                                                                        <div class="mlbb-card-meta">
                                                                            <span>W{{ $waveNum }} &bull; M#{{ $m->match_number }}</span>
                                                                            <span class="mlbb-bo-pill">BO1</span>
                                                                        </div>
                                                                        <div class="mlbb-team-row {{ $t1Win ? 'is-winner' : ($t2Win ? 'is-loser' : '') }}">
                                                                            <div class="mlbb-team-info">
                                                                                <span class="mlbb-team-tag">{{ strtoupper(substr($t1Name, 0, 2)) }}</span>
                                                                                <span class="mlbb-team-name">{{ $t1Name }}</span>
                                                                            </div>
                                                                            <span class="mlbb-team-score">{{ $m->status === 'bye' && $t1Win ? 'SEED' : ($m->score1 ?? '-') }}</span>
                                                                        </div>
                                                                        <div class="mlbb-team-row {{ $t2Win ? 'is-winner' : ($t1Win ? 'is-loser' : '') }}">
                                                                            <div class="mlbb-team-info">
                                                                                <span class="mlbb-team-tag">{{ $m->status === 'bye' ? 'BY' : strtoupper(substr($t2Name, 0, 2)) }}</span>
                                                                                <span class="mlbb-team-name">{{ $t2Name }}</span>
                                                                            </div>
                                                                            <span class="mlbb-team-score">{{ $m->status === 'bye' ? '-' : ($m->score2 ?? '-') }}</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endforeach
                                                @else
                                                    @foreach ($rMatches as $m)
                                                        @php
                                                            $t1Win = $m->winner_id && (int) $m->winner_id === (int) $m->team1_id;
                                                            $t2Win = $m->winner_id && (int) $m->winner_id === (int) $m->team2_id;
                                                            $t1Name = $m->team1->name ?? 'TBD';
                                                            $t2Name = $m->team2->name ?? ($m->status === 'bye' ? 'DIRECT SEED (BYE)' : 'TBD');
                                                        @endphp
                                                        <div class="mlbb-slot {{ $hasPrev ? 'has-in' : '' }} mlbb-slot--final">
                                                            <div class="mlbb-card mlbb-card--grandfinal">
                                                                <div class="mlbb-card-meta">
                                                                    <span>FINAL WAVE {{ $waveNum }}</span>
                                                                    <span class="mlbb-bo-pill">BO1</span>
                                                                </div>
                                                                <div class="mlbb-team-row {{ $t1Win ? 'is-winner' : ($t2Win ? 'is-loser' : '') }}">
                                                                    <div class="mlbb-team-info">
                                                                        <span class="mlbb-team-tag">{{ strtoupper(substr($t1Name, 0, 2)) }}</span>
                                                                        <span class="mlbb-team-name">{{ $t1Name }}</span>
                                                                    </div>
                                                                    <span class="mlbb-team-score">{{ $m->status === 'bye' && $t1Win ? 'SEED' : ($m->score1 ?? '-') }}</span>
                                                                </div>
                                                                <div class="mlbb-team-row {{ $t2Win ? 'is-winner' : ($t1Win ? 'is-loser' : '') }}">
                                                                    <div class="mlbb-team-info">
                                                                        <span class="mlbb-team-tag">{{ $m->status === 'bye' ? 'BY' : strtoupper(substr($t2Name, 0, 2)) }}</span>
                                                                        <span class="mlbb-team-name">{{ $t2Name }}</span>
                                                                    </div>
                                                                    <span class="mlbb-team-score">{{ $m->status === 'bye' ? '-' : ($m->score2 ?? '-') }}</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach

                                    {{-- Kolom Pemegang Tiket Playoff Wave --}}
                                    <div class="mlbb-col mlbb-col--champion">
                                        <div class="mlbb-col-head">
                                            <div class="mlbb-col-head-title">TIKET PLAYOFF</div>
                                            <div class="mlbb-col-head-sub">Juara Wave {{ $waveNum }}</div>
                                        </div>
                                        <div class="mlbb-col-body">
                                            <div class="mlbb-slot has-in">
                                                <div class="mlbb-champion-box">
                                                    <i class="mdi mdi-ticket-confirmation text-warning" style="font-size: 28px;"></i>
                                                    <div class="small text-uppercase text-warning font-weight-bold mt-1">Lolos Playoff</div>
                                                    <div class="h6 text-white font-weight-bold mb-0 mt-1">
                                                        {{ $waveFinalMatch?->winner?->name ?? 'Menunggu Juara Wave' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    {{-- BAGIAN 2: POHON BRACKET PLAYOFF UTAMA (BO3 -> BO5 -> BO7) --}}
    @if ($waveGroups->isEmpty() && $regularRounds->isEmpty() && !$finalMatch)
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="mdi mdi-tournament display-4 text-muted"></i>
                <h5 class="mt-3">Bracket Belum Di-generate</h5>
                <p class="text-muted mb-0">
                    Pastikan status turnamen sudah <strong>Closed Registration</strong> dan minimal terdapat <strong>{{ max(4, $tournament->min_teams) }} tim Approved</strong>, lalu klik tombol <strong>Generate 10 Wave (BO1)</strong> atau <strong>Generate Bracket</strong>.
                </p>
            </div>
        </div>
    @elseif ($regularRounds->isNotEmpty() || $finalMatch)
        @php
            $playoffTreeRounds = collect();
            foreach ($regularRounds->sortKeys() as $rNum => $rCol) {
                $playoffTreeRounds->put((int) $rNum, $rCol->sortBy('match_number')->values());
            }
            if ($finalMatch) {
                $playoffTreeRounds->put((int) $finalMatch->round, collect([$finalMatch]));
            }
            $playoffTreeRounds = $playoffTreeRounds->sortKeys();
            $maxPlayoffRound = (int) $playoffTreeRounds->keys()->max();
            $playoffRoundKeys = $playoffTreeRounds->keys()->values();
        @endphp

        <div class="card">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="card-title mb-1">Pohon Bracket Babak Playoff Mobile Legends</h5>
                        <small class="text-muted">
                            Alur Resmi Turnamen MLBB: Play-In / Quarterfinal (BO3) &rarr; Semifinal &amp; Perebutan Juara 3 (BO5) &rarr; Grand Final (BO7)
                        </small>
                    </div>
                    <span class="badge badge-warning text-dark p-2">
                        <i class="mdi mdi-trophy mr-1"></i> Juara 1: {{ $finalMatch?->winner?->name ?? 'Belum Ditentukan' }}
                    </span>
                </div>

                <div class="mlbb-arena-wrap">
                    <div class="mlbb-tree">
                        @foreach ($playoffRoundKeys as $rIdx => $roundNum)
                            @php
                                $rMatches = $playoffTreeRounds->get($roundNum);
                                $hasPrev = $rIdx > 0;
                                $hasNext = $rIdx < ($playoffRoundKeys->count() - 1);
                                $sampleMatch = $rMatches->first();
                                $rTitle = $resolveMlbbRoundTitle((int) $roundNum, $maxPlayoffRound, false);
                                $rBo = $resolvePlayoffBo((int) $roundNum, $maxPlayoffRound, $sampleMatch->match_type ?? 'regular', $sampleMatch->best_of ?? null);
                            @endphp
                            <div class="mlbb-col">
                                <div class="mlbb-col-head">
                                    <div class="mlbb-col-head-title">{{ $rTitle }}</div>
                                    <div class="mlbb-col-head-sub">Skema {{ $rBo }}</div>
                                </div>
                                <div class="mlbb-col-body">
                                    @if ($hasNext && $rMatches->count() >= 2)
                                        @foreach ($rMatches->chunk(2) as $pair)
                                            @php $pairItems = $pair->values(); @endphp
                                            <div class="mlbb-pair">
                                                @foreach ($pairItems as $pIdx => $m)
                                                    @php
                                                        $slotConn = $pIdx === 0 ? 'mlbb-slot--top' : 'mlbb-slot--bottom';
                                                        $mBo = $resolvePlayoffBo((int) $roundNum, $maxPlayoffRound, $m->match_type, $m->best_of);
                                                        $t1Win = $m->winner_id && (int) $m->winner_id === (int) $m->team1_id;
                                                        $t2Win = $m->winner_id && (int) $m->winner_id === (int) $m->team2_id;
                                                        $t1Name = $m->team1->name ?? 'TBD';
                                                        $t2Name = $m->team2->name ?? ($m->status === 'bye' ? 'DIRECT SEED (BYE)' : 'TBD');
                                                    @endphp
                                                    <div class="mlbb-slot {{ $hasPrev ? 'has-in' : '' }} {{ $slotConn }}">
                                                        <div class="mlbb-card {{ $m->status === 'bye' ? 'mlbb-card--bye' : '' }}">
                                                            <div class="mlbb-card-meta">
                                                                <span>Match #{{ $m->match_number }} &bull; {{ strtoupper($m->status) }}</span>
                                                                <span class="mlbb-bo-pill">{{ $mBo }}</span>
                                                            </div>
                                                            <div class="mlbb-team-row {{ $t1Win ? 'is-winner' : ($t2Win ? 'is-loser' : '') }}">
                                                                <div class="mlbb-team-info">
                                                                    <span class="mlbb-team-tag">{{ strtoupper(substr($t1Name, 0, 2)) }}</span>
                                                                    <span class="mlbb-team-name">{{ $t1Name }}</span>
                                                                </div>
                                                                <span class="mlbb-team-score">{{ $m->status === 'bye' && $t1Win ? 'SEED' : ($m->status === 'walkover' && $t1Win ? 'WO' : ($m->score1 ?? '-')) }}</span>
                                                            </div>
                                                            <div class="mlbb-team-row {{ $t2Win ? 'is-winner' : ($t1Win ? 'is-loser' : '') }}">
                                                                <div class="mlbb-team-info">
                                                                    <span class="mlbb-team-tag">{{ $m->status === 'bye' ? 'BY' : strtoupper(substr($t2Name, 0, 2)) }}</span>
                                                                    <span class="mlbb-team-name">{{ $t2Name }}</span>
                                                                </div>
                                                                <span class="mlbb-team-score">{{ $m->status === 'bye' ? '-' : ($m->status === 'walkover' && $t2Win ? 'WO' : ($m->score2 ?? '-')) }}</span>
                                                            </div>
                                                            @if ($m->scheduled_at)
                                                                <div class="mlbb-card-foot">
                                                                    <span><i class="feather-clock mr-1"></i>{{ $m->scheduled_at->format('d M Y, H:i') }}</span>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endforeach
                                    @else
                                        @foreach ($rMatches as $m)
                                            @php
                                                $mBo = $resolvePlayoffBo((int) $roundNum, $maxPlayoffRound, $m->match_type, $m->best_of);
                                                $t1Win = $m->winner_id && (int) $m->winner_id === (int) $m->team1_id;
                                                $t2Win = $m->winner_id && (int) $m->winner_id === (int) $m->team2_id;
                                                $t1Name = $m->team1->name ?? 'Pemenang SF 1';
                                                $t2Name = $m->team2->name ?? 'Pemenang SF 2';
                                            @endphp
                                            <div class="mlbb-slot {{ $hasPrev ? 'has-in' : '' }} mlbb-slot--final">
                                                <div class="mlbb-card mlbb-card--grandfinal">
                                                    <div class="mlbb-card-meta">
                                                        <span class="text-warning font-weight-bold"><i class="mdi mdi-trophy mr-1"></i>GRAND FINAL</span>
                                                        <span class="mlbb-bo-pill">{{ $mBo }}</span>
                                                    </div>
                                                    <div class="mlbb-team-row {{ $t1Win ? 'is-winner' : ($t2Win ? 'is-loser' : '') }}">
                                                        <div class="mlbb-team-info">
                                                            <span class="mlbb-team-tag">{{ strtoupper(substr($t1Name, 0, 2)) }}</span>
                                                            <span class="mlbb-team-name">{{ $t1Name }}</span>
                                                        </div>
                                                        <span class="mlbb-team-score">{{ $m->score1 ?? '-' }}</span>
                                                    </div>
                                                    <div class="mlbb-team-row {{ $t2Win ? 'is-winner' : ($t1Win ? 'is-loser' : '') }}">
                                                        <div class="mlbb-team-info">
                                                            <span class="mlbb-team-tag">{{ strtoupper(substr($t2Name, 0, 2)) }}</span>
                                                            <span class="mlbb-team-name">{{ $t2Name }}</span>
                                                        </div>
                                                        <span class="mlbb-team-score">{{ $m->score2 ?? '-' }}</span>
                                                    </div>
                                                    @if ($m->scheduled_at)
                                                        <div class="mlbb-card-foot">
                                                            <span><i class="feather-clock mr-1"></i>{{ $m->scheduled_at->format('d M Y, H:i') }}</span>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        @endforeach

                        {{-- Kolom Champion / Juara 1 --}}
                        <div class="mlbb-col mlbb-col--champion">
                            <div class="mlbb-col-head">
                                <div class="mlbb-col-head-title">CHAMPION</div>
                                <div class="mlbb-col-head-sub">Juara 1 Event MLBB</div>
                            </div>
                            <div class="mlbb-col-body">
                                <div class="mlbb-slot has-in">
                                    <div class="mlbb-champion-box">
                                        <i class="mdi mdi-trophy-award text-warning" style="font-size: 34px;"></i>
                                        <div class="small text-uppercase text-warning font-weight-bold mt-1">Title Juara 1</div>
                                        <div class="h5 text-white font-weight-bold mb-1 mt-1">
                                            {{ $finalMatch?->winner?->name ?? 'TBD' }}
                                        </div>
                                        <small class="text-light opacity-75">{{ $tournament->name }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Kartu Perebutan Juara 3 (3rd Place Match - BO5) --}}
                    @if ($thirdPlaceMatch)
                        @php
                            $tpBo = $resolvePlayoffBo((int) $thirdPlaceMatch->round, $maxPlayoffRound, 'third_place', $thirdPlaceMatch->best_of);
                            $tp1Win = $thirdPlaceMatch->winner_id && (int) $thirdPlaceMatch->winner_id === (int) $thirdPlaceMatch->team1_id;
                            $tp2Win = $thirdPlaceMatch->winner_id && (int) $thirdPlaceMatch->winner_id === (int) $thirdPlaceMatch->team2_id;
                            $tp1Name = $thirdPlaceMatch->team1->name ?? 'Kalah Semifinal 1';
                            $tp2Name = $thirdPlaceMatch->team2->name ?? 'Kalah Semifinal 2';
                        @endphp
                        <div class="mlbb-third-wrap">
                            <div class="mlbb-third-box">
                                <div class="mlbb-card">
                                    <div class="mlbb-card-meta">
                                        <span class="text-info font-weight-bold"><i class="mdi mdi-medal mr-1"></i>3RD PLACE MATCH (JUARA 3)</span>
                                        <span class="mlbb-bo-pill">{{ $tpBo }}</span>
                                    </div>
                                    <div class="mlbb-team-row {{ $tp1Win ? 'is-winner' : ($tp2Win ? 'is-loser' : '') }}">
                                        <div class="mlbb-team-info">
                                            <span class="mlbb-team-tag">{{ strtoupper(substr($tp1Name, 0, 2)) }}</span>
                                            <span class="mlbb-team-name">{{ $tp1Name }}</span>
                                        </div>
                                        <span class="mlbb-team-score">{{ $thirdPlaceMatch->score1 ?? '-' }}</span>
                                    </div>
                                    <div class="mlbb-team-row {{ $tp2Win ? 'is-winner' : ($tp1Win ? 'is-loser' : '') }}">
                                        <div class="mlbb-team-info">
                                            <span class="mlbb-team-tag">{{ strtoupper(substr($tp2Name, 0, 2)) }}</span>
                                            <span class="mlbb-team-name">{{ $tp2Name }}</span>
                                        </div>
                                        <span class="mlbb-team-score">{{ $thirdPlaceMatch->score2 ?? '-' }}</span>
                                    </div>
                                    @if ($thirdPlaceMatch->scheduled_at)
                                        <div class="mlbb-card-foot">
                                            <span><i class="feather-clock mr-1"></i>{{ $thirdPlaceMatch->scheduled_at->format('d M Y, H:i') }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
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
