@extends('admin.layouts.app')

@section('title', 'Master Game')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Master Game (Mobile Legends: Bang Bang)</h4>
            <div class="page-title-right">
                @if ($games->isEmpty())
                    <a href="{{ route('admin.games.create') }}" class="btn btn-primary waves-effect waves-light">
                        <i class="mdi mdi-plus mr-1"></i> Tambah Game
                    </a>
                @else
                    <span class="badge badge-soft-info p-2">Khusus 1 Game: Mobile Legends: Bang Bang</span>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-3">Daftar Game E-Sports</h4>
                <div class="table-responsive">
                    <table class="table table-centered table-striped mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th width="60">#</th>
                                <th>Logo</th>
                                <th>Nama Game</th>
                                <th>Ukuran Tim (team_size)</th>
                                <th>Jumlah Turnamen</th>
                                <th>Jumlah Tim</th>
                                <th width="160">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($games as $game)
                                <tr>
                                    <td>{{ $games->firstItem() + $loop->index }}</td>
                                    <td>
                                        @if ($game->logo)
                                            <img src="{{ asset('storage/' . $game->logo) }}" alt="{{ $game->name }}" class="rounded" style="width: 45px; height: 45px; object-fit: cover;">
                                        @else
                                            <span class="badge badge-soft-secondary">No Logo</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="font-weight-semibold">{{ $game->name }}</div>
                                        <small class="text-muted">{{ \Illuminate\Support\Str::limit($game->description, 60) }}</small>
                                    </td>
                                    <td><span class="badge badge-soft-info">{{ $game->team_size }} Pemain / Tim</span></td>
                                    <td>{{ $game->tournaments_count }}</td>
                                    <td>{{ $game->teams_count }}</td>
                                    <td>
                                        <a href="{{ route('admin.games.edit', $game) }}" class="btn btn-sm btn-warning">
                                            <i class="feather-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('admin.games.destroy', $game) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus game ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="feather-trash-2"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">Belum ada data game.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $games->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
