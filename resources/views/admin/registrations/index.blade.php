@extends('admin.layouts.app')

@section('title', 'Pendaftaran & Diskualifikasi')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Verifikasi Pendaftaran &amp; Diskualifikasi</h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.registrations.index') }}" class="form-row mb-3">
                    <div class="col-md-4 mb-2">
                        <select name="tournament_id" class="form-control">
                            <option value="">-- Semua Turnamen --</option>
                            @foreach ($tournaments as $t)
                                <option value="{{ $t->id }}" {{ (string)$tournamentId === (string)$t->id ? 'selected' : '' }}>
                                    {{ $t->name }} ({{ strtoupper($t->status) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-2">
                        <select name="status" class="form-control">
                            <option value="">-- Semua Status --</option>
                            @foreach (['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected', 'disqualified' => 'Disqualified'] as $val => $label)
                                <option value="{{ $val }}" {{ $status === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-2">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="{{ route('admin.registrations.index') }}" class="btn btn-light ml-1">Reset</a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-centered table-striped mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Turnamen</th>
                                <th>Tim &amp; Susunan Anggota</th>
                                <th>Status</th>
                                <th>Catatan Admin</th>
                                <th width="260">Aksi Evaluasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $badgeMap = [
                                    'pending' => 'warning',
                                    'approved' => 'success',
                                    'rejected' => 'danger',
                                    'disqualified' => 'dark',
                                ];
                            @endphp
                            @forelse ($registrations as $reg)
                                <tr>
                                    <td>{{ $registrations->firstItem() + $loop->index }}</td>
                                    <td>
                                        <div class="font-weight-semibold">{{ $reg->tournament->name }}</div>
                                        <small class="text-muted">{{ $reg->tournament->game->name }} | Status: {{ strtoupper($reg->tournament->status) }}</small>
                                    </td>
                                    <td>
                                        <div class="font-weight-semibold">
                                            {{ $reg->team->name }}
                                            @if ($reg->team->is_blacklisted)
                                                <span class="badge badge-danger ml-1">Blacklist</span>
                                            @endif
                                        </div>
                                        <small class="text-muted">
                                            Kapten: {{ $reg->team->captain->name }} ({{ $reg->team->captain->nickname }})<br>
                                            Roster ({{ $reg->team->acceptedMembers->count() }}/{{ $reg->tournament->game->team_size }}):
                                            {{ $reg->team->acceptedMembers->map(fn($m) => $m->user->nickname ?? $m->user->name)->implode(', ') }}
                                        </small>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $badgeMap[$reg->status] ?? 'secondary' }} text-uppercase">
                                            {{ $reg->status }}
                                        </span>
                                    </td>
                                    <td>{{ $reg->admin_note ?: '-' }}</td>
                                    <td>
                                        @if ($reg->status === 'pending' || $reg->status === 'rejected')
                                            <form action="{{ route('admin.registrations.approve', $reg) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-success mb-1"
                                                        onclick="return confirm('Setujui pendaftaran tim {{ $reg->team->name }}?')">
                                                    Approve
                                                </button>
                                            </form>
                                        @endif

                                        @if ($reg->status === 'pending')
                                            <button type="button" class="btn btn-sm btn-danger mb-1"
                                                    data-toggle="modal" data-target="#rejectModal{{ $reg->id }}">
                                                Reject
                                            </button>

                                            <div class="modal fade" id="rejectModal{{ $reg->id }}" tabindex="-1" role="dialog">
                                                <div class="modal-dialog" role="document">
                                                    <form action="{{ route('admin.registrations.reject', $reg) }}" method="POST" class="modal-content">
                                                        @csrf
                                                        @method('PATCH')
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Tolak Pendaftaran: {{ $reg->team->name }}</h5>
                                                            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="form-group mb-0">
                                                                <label>Alasan Penolakan <span class="text-danger">*</span></label>
                                                                <textarea name="admin_note" rows="3" class="form-control" required placeholder="Contoh: Anggota tim belum memenuhi kuota..."></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-danger">Tolak Pendaftaran</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        @endif

                                        @if ($reg->status === 'approved')
                                            <button type="button" class="btn btn-sm btn-dark mb-1"
                                                    data-toggle="modal" data-target="#dqModal{{ $reg->id }}">
                                                Diskualifikasi (DQ)
                                            </button>

                                            <div class="modal fade" id="dqModal{{ $reg->id }}" tabindex="-1" role="dialog">
                                                <div class="modal-dialog" role="document">
                                                    <form action="{{ route('admin.registrations.disqualify', $reg) }}" method="POST" class="modal-content">
                                                        @csrf
                                                        @method('PATCH')
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Diskualifikasi Tim: {{ $reg->team->name }}</h5>
                                                            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p class="text-warning small mb-2">
                                                                <i class="mdi mdi-alert-outline"></i>
                                                                Jika turnamen sedang berjalan (Ongoing), pertandingan aktif tim ini otomatis dimenangkan lawan secara Walkover (WO).
                                                            </p>
                                                            <div class="form-group mb-0">
                                                                <label>Alasan Diskualifikasi</label>
                                                                <textarea name="admin_note" rows="3" class="form-control" placeholder="Alasan diskualifikasi..."></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-dark">Konfirmasi Diskualifikasi</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Belum ada data pendaftaran.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $registrations->appends(['tournament_id' => $tournamentId, 'status' => $status])->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
