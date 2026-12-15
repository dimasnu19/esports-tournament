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

                <div class="alert alert-light border py-2 mb-3 small text-muted">
                    <i class="mdi mdi-information-outline mr-1 text-primary"></i>
                    Panitia memiliki kewenangan penuh untuk menyetujui (<strong>Terima</strong>) tim ke Wave mana pun meskipun kuota 10 tim per Wave belum penuh (maks. 10 tim/Wave).
                </div>

                <div class="table-responsive">
                    <table class="table table-centered table-striped mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Turnamen &amp; Pembayaran</th>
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
                                        <small class="text-muted">
                                            {{ $reg->tournament->game->name }} | Status: {{ strtoupper($reg->tournament->status) }}
                                        </small>
                                        <div class="mt-1">
                                            @if ($reg->tournament->isPaid())
                                                @php
                                                    $pay = $reg->payment;
                                                    $payBadge = match ($pay->status ?? 'unpaid') {
                                                        'paid' => 'success',
                                                        'pending' => 'info',
                                                        'failed', 'expired' => 'danger',
                                                        default => 'warning',
                                                    };
                                                @endphp
                                                <span class="badge badge-dark">Berbayar: {{ $reg->tournament->formattedFee() }}</span>
                                                <span class="badge badge-{{ $payBadge }} text-uppercase">
                                                    {{ $pay ? $pay->status : 'UNPAID' }}
                                                </span>
                                                @if ($pay)
                                                    <small class="d-block text-muted">Inv: {{ $pay->invoice_code }}</small>
                                                @endif
                                            @else
                                                <span class="badge badge-soft-success">Event Gratis (Rp0)</span>
                                            @endif
                                        </div>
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
                                        @if ($reg->wave_number)
                                            <br><span class="badge badge-soft-info mt-1">Wave {{ $reg->wave_number }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $reg->admin_note ?: '-' }}</td>
                                    <td class="text-nowrap">
                                        {{-- Tombol 1: Terima (+ Pilih Wave) --}}
                                        <form action="{{ route('admin.registrations.approve', $reg) }}" method="POST" class="d-inline-flex align-items-center mb-1">
                                            @csrf
                                            @method('PATCH')
                                            <select name="wave_number" class="form-control form-control-sm mr-1" style="width: 118px;" title="Pilih Wave (otomatis jika kosong)">
                                                <option value="">Auto Wave</option>
                                                @for ($w = 1; $w <= 10; $w++)
                                                    @php
                                                        $wFill = $reg->tournament->approvedRegistrations()->where('wave_number', $w)->count();
                                                    @endphp
                                                    <option value="{{ $w }}" {{ (int) $reg->wave_number === $w ? 'selected' : '' }}>
                                                        Wave {{ $w }} ({{ $wFill }}/10)
                                                    </option>
                                                @endfor
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-success"
                                                    onclick="return confirm('Terima pendaftaran tim {{ $reg->team->name }}?')">
                                                Terima
                                            </button>
                                        </form>

                                        {{-- Tombol 2: Tolak atau Diskualifikasi --}}
                                        <button type="button" class="btn btn-sm btn-warning text-white mb-1"
                                                data-toggle="modal" data-target="#evalModal{{ $reg->id }}">
                                            Tolak / DQ
                                        </button>

                                        {{-- Tombol 3: Batal (hapus pendaftaran) --}}
                                        <form action="{{ route('admin.registrations.destroy', $reg) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger mb-1"
                                                    onclick="return confirm('Batalkan dan hapus pendaftaran tim {{ $reg->team->name }}?')">
                                                Batal
                                            </button>
                                        </form>

                                        {{-- Modal Tolak atau Diskualifikasi --}}
                                        <div class="modal fade text-wrap" id="evalModal{{ $reg->id }}" tabindex="-1" role="dialog">
                                            <div class="modal-dialog" role="document">
                                                <form action="{{ route('admin.registrations.reject-or-dq', $reg) }}" method="POST" class="modal-content">
                                                    @csrf
                                                    @method('PATCH')
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Tolak / Diskualifikasi: {{ $reg->team->name }}</h5>
                                                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="form-group">
                                                            <label>Pilih Tindakan <span class="text-danger">*</span></label>
                                                            <select name="action" class="form-control" required>
                                                                <option value="rejected" {{ $reg->status !== 'approved' ? 'selected' : '' }}>
                                                                    Tolak Pendaftaran (Rejected)
                                                                </option>
                                                                <option value="disqualified" {{ $reg->status === 'approved' ? 'selected' : '' }}>
                                                                    Diskualifikasi Tim (Disqualified)
                                                                </option>
                                                            </select>
                                                        </div>
                                                        <p class="text-warning small mb-2">
                                                            <i class="mdi mdi-alert-outline"></i>
                                                            Jika memilih Diskualifikasi saat turnamen Ongoing, pertandingan aktif tim ini otomatis dimenangkan lawan secara Walkover (WO).
                                                        </p>
                                                        <div class="form-group mb-0">
                                                            <label>Alasan / Catatan Admin</label>
                                                            <textarea name="admin_note" rows="3" class="form-control" placeholder="Wajib diisi jika menolak pendaftaran...">{{ $reg->admin_note }}</textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                                        <button type="submit" class="btn btn-danger">Simpan Tindakan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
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
