@extends('admin.layouts.app')

@section('title', 'Detail Tim: ' . $team->name)

@section('content')
@php
    $isCaptain = (int) $team->captain_id === (int) auth()->id();
    $maxMembers = (int) ($team->game->team_size ?? 5);
    $acceptedCount = $team->members->where('status', 'accepted')->count();
@endphp

<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Detail Tim: {{ $team->name }}</h4>
            <a href="{{ route('user.teams.index') }}" class="btn btn-light">Kembali</a>
        </div>
    </div>
</div>

@if ($isLocked)
    <div class="alert alert-warning">
        <i class="mdi mdi-lock-outline mr-1"></i>
        <strong>Roster Terkunci:</strong> Tim sedang berstatus Approved pada turnamen yang sedang berjalan (Ongoing). Anggota tidak dapat diubah atau dibubarkan.
    </div>
@endif

<div class="row">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title mb-0">Daftar Anggota &amp; Undangan ({{ $acceptedCount }}/{{ $maxMembers }} Aktif)</h4>
                    <span class="badge badge-{{ $acceptedCount === $maxMembers ? 'success' : 'warning' }}">
                        {{ $acceptedCount === $maxMembers ? 'Roster Siap Daftar' : 'Butuh ' . max(0, $maxMembers - $acceptedCount) . ' Pemain Lagi' }}
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table table-centered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Nama &amp; Nickname</th>
                                <th>Peran</th>
                                <th>Status</th>
                                @if ($isCaptain && !$isLocked)
                                    <th width="110">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($team->members as $member)
                                <tr>
                                    <td>
                                        <span class="font-weight-semibold">{{ $member->user->name }}</span>
                                        <br><small class="text-muted">{{ '@' . ($member->user->nickname ?? '-') }} | {{ $member->user->email }}</small>
                                    </td>
                                    <td>
                                        @if ((int) $member->user_id === (int) $team->captain_id)
                                            <span class="badge badge-primary">Kapten</span>
                                        @else
                                            <span class="badge badge-light">Anggota</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $member->status === 'accepted' ? 'success' : 'warning' }} text-uppercase">
                                            {{ $member->status }}
                                        </span>
                                    </td>
                                    @if ($isCaptain && !$isLocked)
                                        <td>
                                            @if ((int) $member->user_id !== (int) $team->captain_id)
                                                <form action="{{ route('user.teams.remove-member', [$team, $member]) }}" method="POST"
                                                      onsubmit="return confirm('Keluarkan/batalkan undangan pemain ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">Keluarkan</button>
                                                </form>
                                            @else
                                                <span class="text-muted small">-</span>
                                            @endif
                                        </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        @if ($isCaptain && !$isLocked)
            <div class="card mb-3">
                <div class="card-body">
                    <h4 class="card-title mb-3">Undang Anggota Baru</h4>
                    <form action="{{ route('user.teams.invite', $team) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="identifier">Email atau Nickname Peserta <span class="text-danger">*</span></label>
                            <input type="text" name="identifier" id="identifier" class="form-control @error('identifier') is-invalid @enderror"
                                   placeholder="Contoh: player_1_2 atau player1_2@esports.test" required>
                            @error('identifier') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Kirim Undangan</button>
                    </form>
                </div>
            </div>

            <div class="card border border-danger">
                <div class="card-body">
                    <h5 class="card-title text-danger">Bubarkan Tim</h5>
                    <p class="text-muted small">Membubarkan tim akan menghapus seluruh data keanggotaan tim ini.</p>
                    <form action="{{ route('user.teams.destroy', $team) }}" method="POST"
                          onsubmit="return confirm('Yakin ingin membubarkan tim {{ $team->name }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Bubarkan Tim</button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
