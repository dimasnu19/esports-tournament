@extends('admin.layouts.app')

@section('title', 'Detail Partisipan Tim: ' . $registration->team->name)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-1 font-size-18">Partisipan Tim: {{ $registration->team->name }}</h4>
                <small class="text-muted">Event: {{ $registration->tournament->name }}</small>
            </div>
            <div class="page-title-right">
                <a href="{{ route('admin.registrations.tournament', $registration->tournament) }}" class="btn btn-light">
                    Kembali ke Tim Pendaftar
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3">Ringkasan Pendaftaran</h5>

                <table class="table table-sm table-borderless mb-3">
                    <tr>
                        <th width="150" class="text-muted">Nama Tim</th>
                        <td class="font-weight-semibold">{{ $registration->team->name }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Event</th>
                        <td>{{ $registration->tournament->name }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Kapten Tim</th>
                        <td>{{ $registration->team->captain->name }} ({{ '@' . ($registration->team->captain->nickname ?? '-') }})</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Wave</th>
                        <td>{{ $registration->wave_number ? 'Wave ' . $registration->wave_number : 'Auto Wave' }}</td>
                    </tr>
                    <tr>
                        <th class="text-muted">Status Daftar</th>
                        <td>
                            <span class="badge badge-primary text-uppercase">{{ $registration->status }}</span>
                        </td>
                    </tr>
                    <tr>
                        <th class="text-muted">Pembayaran</th>
                        <td>
                            @if ($registration->tournament->isPaid())
                                {{ strtoupper($registration->payment?->status ?? 'UNPAID') }}
                                @if ($registration->payment)
                                    <small class="text-muted d-block">{{ $registration->payment->invoice_code }}</small>
                                @endif
                            @else
                                Gratis (Rp0)
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th class="text-muted">Catatan Admin</th>
                        <td>{{ $registration->admin_note ?: '-' }}</td>
                    </tr>
                </table>

                <hr>
                <form action="{{ route('admin.registrations.approve', $registration) }}" method="POST" class="d-flex align-items-center mb-2">
                    @csrf
                    @method('PATCH')
                    <select name="wave_number" class="form-control form-control-sm mr-2">
                        <option value="">Auto Wave</option>
                        @for ($w = 1; $w <= 10; $w++)
                            <option value="{{ $w }}" {{ (int) $registration->wave_number === $w ? 'selected' : '' }}>Wave {{ $w }}</option>
                        @endfor
                    </select>
                    <button type="submit" class="btn btn-sm btn-success text-nowrap">Terima Pendaftaran</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3">
                    Daftar Pemain yang Berpartisipasi ({{ $registration->team->acceptedMembers->count() }}/{{ $registration->tournament->game->team_size ?? 5 }})
                </h5>

                <div class="table-responsive">
                    <table class="table table-centered table-striped mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Nama Pemain</th>
                                <th>Nickname In-Game</th>
                                <th>Email Akun</th>
                                <th>Peran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($registration->team->acceptedMembers as $member)
                                @php
                                    $player = $member->user;
                                    $isCaptain = (int) $registration->team->captain_id === (int) $player->id;
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="font-weight-semibold">{{ $player->name }}</td>
                                    <td>{{ $player->nickname ? '@' . $player->nickname : '-' }}</td>
                                    <td>{{ $player->email }}</td>
                                    <td>
                                        @if ($isCaptain)
                                            <span class="badge badge-dark">Kapten Tim</span>
                                        @else
                                            <span class="badge badge-soft-secondary">Anggota</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Belum ada anggota aktif pada tim ini.</td>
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
