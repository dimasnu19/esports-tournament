@extends('admin.layouts.app')

@section('title', 'Jadwal Pertandingan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Pengaturan Jadwal Pertandingan</h4>
            <div class="page-title-right">
                <form method="GET" action="{{ route('admin.matches.index') }}" class="form-inline">
                    <select name="tournament_id" class="form-control form-control-sm" onchange="this.form.submit()">
                        @forelse ($tournaments as $t)
                            <option value="{{ $t->id }}" {{ $selectedTournament && $selectedTournament->id === $t->id ? 'selected' : '' }}>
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

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                @if ($selectedTournament)
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="card-title mb-0">Jadwal: {{ $selectedTournament->name }}</h4>
                        <a href="{{ route('admin.matches.results', ['tournament_id' => $selectedTournament->id]) }}" class="btn btn-sm btn-outline-primary">
                            Ke Input Skor
                        </a>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-centered table-striped mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Ronde / Jenis</th>
                                <th>Tim 1</th>
                                <th>Tim 2</th>
                                <th>Status</th>
                                <th>Waktu Pertandingan</th>
                                <th width="320">Atur Jadwal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($matches as $match)
                                <tr>
                                    <td>
                                        <strong>Ronde {{ $match->round }} - Match #{{ $match->match_number }}</strong>
                                        <br>
                                        <small class="text-muted text-uppercase">{{ str_replace('_', ' ', $match->match_type) }}</small>
                                    </td>
                                    <td class="font-weight-semibold">{{ $match->team1->name ?? 'TBD' }}</td>
                                    <td class="font-weight-semibold">{{ $match->team2->name ?? ($match->status === 'bye' ? 'BYE' : 'TBD') }}</td>
                                    <td>
                                        <span class="badge badge-soft-primary text-uppercase">{{ $match->status }}</span>
                                    </td>
                                    <td>
                                        {{ $match->scheduled_at ? $match->scheduled_at->format('d M Y H:i') : 'Belum dijadwalkan' }}
                                    </td>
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
                                            <span class="text-muted small">Otomatis Lolos (Bye)</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        Belum ada pertandingan. Silakan generate bracket terlebih dahulu.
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
