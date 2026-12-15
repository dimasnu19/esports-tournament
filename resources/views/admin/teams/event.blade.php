@extends('admin.layouts.app')

@section('title', 'Tim & Blacklist: ' . $tournament->name)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-1 font-size-18">Tim Pendaftar &amp; Blacklist: {{ $tournament->name }}</h4>
                <small class="text-muted">Isi laporan aduan dan pilih tingkat peringatan untuk mengaktifkan tombol Blacklist pada event ini.</small>
            </div>
            <div class="page-title-right d-flex align-items-center">
                <form action="{{ route('admin.teams.tournament', $tournament) }}" method="GET" class="form-inline mr-2">
                    <input type="text" name="q" class="form-control form-control-sm mr-2" value="{{ $search }}" placeholder="Cari nama tim / kapten...">
                    <button type="submit" class="btn btn-sm btn-primary">Cari</button>
                    @if ($search)
                        <a href="{{ route('admin.teams.tournament', $tournament) }}" class="btn btn-sm btn-light ml-1">Reset</a>
                    @endif
                </form>
                <a href="{{ route('admin.teams.index') }}" class="btn btn-sm btn-light">Kembali ke Daftar Event</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-centered table-striped mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Nama Tim</th>
                                <th>Kapten &amp; Roster</th>
                                <th>Status Pendaftaran</th>
                                <th>Status Blacklist Event</th>
                                <th>Laporan Aduan &amp; Peringatan</th>
                                <th width="190" class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $regBadgeMap = [
                                    'pending' => 'warning',
                                    'approved' => 'success',
                                    'rejected' => 'danger',
                                    'disqualified' => 'dark',
                                ];
                            @endphp
                            @forelse ($registrations as $reg)
                                @php
                                    $team = $reg->team;
                                    $teamBlacklists = $activeBlacklists->get($team->id, collect());
                                    $latestBlacklist = $teamBlacklists->first();
                                    $severityMeta = $latestBlacklist ? $latestBlacklist->severityMeta() : null;
                                @endphp
                                <tr>
                                    <td>{{ $registrations->firstItem() + $loop->index }}</td>
                                    <td class="font-weight-semibold">{{ $team->name }}</td>
                                    <td>
                                        <div>{{ $team->captain->name }} ({{ '@' . ($team->captain->nickname ?? '-') }})</div>
                                        <small class="text-muted">
                                            {{ $team->acceptedMembers->count() }}/{{ $tournament->game->team_size ?? 5 }} Pemain:
                                            {{ $team->acceptedMembers->map(fn ($m) => $m->user->nickname ?? $m->user->name)->implode(', ') }}
                                        </small>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $regBadgeMap[$reg->status] ?? 'secondary' }} text-uppercase">
                                            {{ $reg->status }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($latestBlacklist)
                                            <span class="badge badge-{{ $severityMeta['badge'] ?? 'danger' }}">
                                                BLACKLIST &bull; {{ $severityMeta['short'] ?? strtoupper($latestBlacklist->severity_level) }}
                                            </span>
                                        @else
                                            <span class="badge badge-soft-success">Aman / Aktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($latestBlacklist)
                                            <div class="small font-weight-semibold text-dark">{{ $latestBlacklist->complaint_report }}</div>
                                            <small class="text-muted d-block">
                                                {{ $teamBlacklists->count() }} akun tim diblokir pada event ini
                                            </small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-right text-nowrap">
                                        @if ($latestBlacklist)
                                            <form action="{{ route('admin.teams.event.unblacklist', [$tournament, $team]) }}" method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Cabut status blacklist tim {{ $team->name }} pada event ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-success">Cabut Blacklist</button>
                                            </form>
                                        @else
                                            <button type="button" class="btn btn-sm btn-danger"
                                                    data-toggle="modal" data-target="#eventBlacklistModal{{ $team->id }}">
                                                Blacklist
                                            </button>

                                            <!-- Modal Laporan Aduan & Blacklist Event -->
                                            <div class="modal fade text-left text-wrap" id="eventBlacklistModal{{ $team->id }}" tabindex="-1" role="dialog">
                                                <div class="modal-dialog" role="document">
                                                    <form action="{{ route('admin.teams.event.blacklist', [$tournament, $team]) }}" method="POST" class="modal-content event-blacklist-form">
                                                        @csrf
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Laporan Aduan &amp; Blacklist: {{ $team->name }}</h5>
                                                            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="alert alert-light border small text-muted mb-3">
                                                                Tombol <strong>Aktifkan Blacklist</strong> hanya akan aktif setelah Anda mengisi laporan aduan. Akun peserta tim ini tidak dapat mendaftar pada event <strong>{{ $tournament->name }}</strong> dan akan menerima peringatan sesuai tingkatannya.
                                                            </div>

                                                            <div class="form-group">
                                                                <label>Tingkat Peringatan <span class="text-danger">*</span></label>
                                                                <select name="severity_level" class="form-control js-severity-input" required>
                                                                    <option value="">-- Pilih Tingkat Peringatan --</option>
                                                                    @foreach ($severityOptions as $key => $opt)
                                                                        <option value="{{ $key }}">{{ $opt['label'] }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>

                                                            <div class="form-group mb-0">
                                                                <label>Laporan Aduan <span class="text-danger">*</span></label>
                                                                <textarea name="complaint_report" rows="4" class="form-control js-complaint-input" required minlength="5" placeholder="Tuliskan detail laporan aduan / pelanggaran tim..."></textarea>
                                                                <small class="text-muted">Minimal 5 karakter untuk mengaktifkan tombol Blacklist.</small>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-danger js-blacklist-submit" disabled>
                                                                Aktifkan Blacklist
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">Belum ada tim yang mendaftar pada event ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $registrations->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.event-blacklist-form').forEach(function (form) {
        const severityInput = form.querySelector('.js-severity-input');
        const complaintInput = form.querySelector('.js-complaint-input');
        const submitButton = form.querySelector('.js-blacklist-submit');

        if (!severityInput || !complaintInput || !submitButton) {
            return;
        }

        const toggleButton = function () {
            const hasSeverity = severityInput.value.trim() !== '';
            const hasComplaint = complaintInput.value.trim().length >= 5;
            submitButton.disabled = !(hasSeverity && hasComplaint);
        };

        severityInput.addEventListener('change', toggleButton);
        complaintInput.addEventListener('input', toggleButton);
        toggleButton();
    });
});
</script>
@endsection
