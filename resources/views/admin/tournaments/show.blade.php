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
                        <th>Tanggal Mulai</th>
                        <td>{{ $tournament->start_date->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <th>Kuota Tim</th>
                        <td>Min {{ $tournament->min_teams }} / Max {{ $tournament->max_teams }}</td>
                    </tr>
                    <tr>
                        <th>Biaya Pendaftaran</th>
                        <td>Gratis (Rp0)</td>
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
                                <th>Anggota Aktif</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($tournament->registrations as $reg)
                                <tr>
                                    <td class="font-weight-semibold">{{ $reg->team->name }}</td>
                                    <td>{{ $reg->team->captain->name }}</td>
                                    <td>{{ $reg->team->acceptedMembers->count() }} / {{ $tournament->game->team_size }}</td>
                                    <td><span class="badge badge-soft-primary text-uppercase">{{ $reg->status }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">Belum ada tim yang mendaftar.</td>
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
