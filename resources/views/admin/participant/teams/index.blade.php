@extends('admin.layouts.app')

@section('title', 'Tim Saya')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Tim Saya</h4>
            @if (!$activeTeam)
                <a href="{{ route('user.teams.create') }}" class="btn btn-primary waves-effect waves-light">
                    <i class="feather-plus mr-1"></i> Buat Tim Baru
                </a>
            @endif
        </div>
    </div>
</div>

@if ($pendingInvitations->isNotEmpty())
    <div class="card mb-3 border border-warning">
        <div class="card-body">
            <h5 class="card-title text-warning mb-3"><i class="feather-mail mr-1"></i> Undangan Bergabung Tim</h5>
            <div class="table-responsive">
                <table class="table table-centered mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Nama Tim</th>
                            <th>Game</th>
                            <th>Kapten</th>
                            <th width="200">Konfirmasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pendingInvitations as $invite)
                            <tr>
                                <td class="font-weight-semibold">{{ $invite->team->name }}</td>
                                <td>{{ $invite->team->game->name ?? 'Mobile Legends: Bang Bang' }}</td>
                                <td>{{ $invite->team->captain->name }} ({{ $invite->team->captain->nickname }})</td>
                                <td>
                                    <form action="{{ route('user.teams.respond', $invite) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="action" value="accept">
                                        <button type="submit" class="btn btn-sm btn-success">Terima</button>
                                    </form>
                                    <form action="{{ route('user.teams.respond', $invite) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="action" value="reject">
                                        <button type="submit" class="btn btn-sm btn-danger">Tolak</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif

<div class="card">
    <div class="card-body">
        @if ($activeTeam)
            <div class="d-flex flex-wrap justify-content-between align-items-center">
                <div class="d-flex align-items-center mb-2 mb-md-0">
                    @if ($activeTeam->logo)
                        <img src="{{ asset('storage/' . $activeTeam->logo) }}" alt="{{ $activeTeam->name }}"
                             class="rounded mr-3" style="width: 64px; height: 64px; object-fit: cover;">
                    @else
                        <div class="rounded bg-soft-primary text-primary d-flex align-items-center justify-content-center mr-3 font-weight-bold"
                             style="width: 64px; height: 64px; font-size: 22px;">
                            {{ strtoupper(substr($activeTeam->name, 0, 2)) }}
                        </div>
                    @endif
                    <div>
                        <h4 class="mb-1">{{ $activeTeam->name }}</h4>
                        <p class="text-muted mb-0">
                            Game: <strong>{{ $activeTeam->game->name ?? 'Mobile Legends: Bang Bang' }}</strong> |
                            Kapten: <strong>{{ $activeTeam->captain->nickname ?? $activeTeam->captain->name }}</strong> |
                            Roster Aktif: <strong>{{ $activeTeam->acceptedMembers->count() }} / {{ $activeTeam->game->team_size ?? 5 }}</strong>
                        </p>
                    </div>
                </div>
                <div>
                    <a href="{{ route('user.teams.show', $activeTeam) }}" class="btn btn-primary">
                        Kelola Anggota &amp; Detail Tim
                    </a>
                </div>
            </div>
        @else
            <div class="text-center py-4">
                <i class="feather-users display-4 text-muted"></i>
                <h5 class="mt-3">Anda Belum Tergabung dalam Tim</h5>
                <p class="text-muted">Buat tim baru sebagai Kapten atau tunggu undangan dari kapten tim lain.</p>
                <a href="{{ route('user.teams.create') }}" class="btn btn-primary">Buat Tim Sekarang</a>
            </div>
        @endif
    </div>
</div>
@endsection
