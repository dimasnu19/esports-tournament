@extends('admin.layouts.app')

@section('title', 'Evaluasi Tim & Blacklist')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Evaluasi Tim &amp; Blacklist</h4>
            <div class="page-title-right">
                <form action="{{ route('admin.teams.index') }}" method="GET" class="form-inline">
                    <input type="text" name="q" class="form-control form-control-sm mr-2" value="{{ $search }}" placeholder="Cari nama tim / kapten...">
                    <button type="submit" class="btn btn-sm btn-primary">Cari</button>
                    @if ($search)
                        <a href="{{ route('admin.teams.index') }}" class="btn btn-sm btn-light ml-1">Reset</a>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Daftar Tim -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-3">Daftar Tim Diterima &amp; Evaluasi Blacklist</h4>
                <div class="table-responsive">
                    <table class="table table-centered table-striped mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Nama Tim</th>
                                <th>Game</th>
                                <th>Turnamen Diterima</th>
                                <th>Kapten</th>
                                <th>Anggota Aktif</th>
                                <th>Status Blacklist</th>
                                <th>Alasan</th>
                                <th width="180">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($teams as $team)
                                <tr>
                                    <td>{{ $teams->firstItem() + $loop->index }}</td>
                                    <td class="font-weight-semibold">{{ $team->name }}</td>
                                    <td>{{ $team->game->name }}</td>
                                    <td>
                                        @forelse ($team->registrations as $approvedReg)
                                            <span class="badge badge-soft-primary">{{ $approvedReg->tournament->name }}</span>
                                        @empty
                                            <span class="text-muted">-</span>
                                        @endforelse
                                    </td>
                                    <td>{{ $team->captain->name }} ({{ $team->captain->nickname }})</td>
                                    <td>
                                        {{ $team->acceptedMembers->count() }} / {{ $team->game->team_size }}
                                        <br>
                                        <small class="text-muted">
                                            {{ $team->acceptedMembers->map(fn($m) => $m->user->nickname ?? $m->user->name)->implode(', ') }}
                                        </small>
                                    </td>
                                    <td>
                                        @if ($team->is_blacklisted)
                                            <span class="badge badge-danger">BLACKLISTED</span>
                                        @else
                                            <span class="badge badge-success">AKTIF</span>
                                        @endif
                                    </td>
                                    <td>{{ $team->blacklist_reason ?: '-' }}</td>
                                    <td>
                                        @if ($team->is_blacklisted)
                                            <form action="{{ route('admin.teams.blacklist', $team) }}" method="POST"
                                                  onsubmit="return confirm('Cabut status blacklist tim ini?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-success">Unblacklist</button>
                                            </form>
                                        @else
                                            <button type="button" class="btn btn-sm btn-danger"
                                                    data-toggle="modal" data-target="#blacklistTeamModal{{ $team->id }}">
                                                Blacklist Tim
                                            </button>

                                            <!-- Modal Blacklist Tim -->
                                            <div class="modal fade" id="blacklistTeamModal{{ $team->id }}" tabindex="-1" role="dialog">
                                                <div class="modal-dialog" role="document">
                                                    <form action="{{ route('admin.teams.blacklist', $team) }}" method="POST" class="modal-content">
                                                        @csrf
                                                        @method('PATCH')
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Blacklist Tim: {{ $team->name }}</h5>
                                                            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="form-group mb-0">
                                                                <label>Alasan Blacklist <span class="text-danger">*</span></label>
                                                                <textarea name="blacklist_reason" rows="3" class="form-control" required placeholder="Masukkan alasan pelanggaran tim..."></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-danger">Konfirmasi Blacklist</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">Belum ada tim yang diterima.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    {{ $teams->appends(['q' => $search])->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
