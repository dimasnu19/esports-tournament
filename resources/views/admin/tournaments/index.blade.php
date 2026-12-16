@extends('admin.layouts.app')

@section('title', 'Manajemen Turnamen')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Manajemen Turnamen</h4>
            <div class="page-title-right">
                <a href="{{ route('admin.tournaments.create') }}" class="btn btn-primary waves-effect waves-light">
                    <i class="mdi mdi-plus mr-1"></i> Tambah Turnamen
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-3">Daftar Turnamen</h4>
                <div class="table-responsive">
                    <table class="table table-centered table-striped mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Nama Turnamen</th>
                                <th>Game</th>
                                <th>Jadwal</th>
                                <th>Kuota Tim</th>
                                <th>Status</th>
                                <th>Bracket</th>
                                <th width="220">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $statusColors = [
                                    'draft' => 'secondary',
                                    'open' => 'success',
                                    'closed' => 'warning',
                                    'ongoing' => 'primary',
                                    'completed' => 'info',
                                ];
                            @endphp
                            @forelse ($tournaments as $tournament)
                                <tr>
                                    <td>{{ $tournaments->firstItem() + $loop->index }}</td>
                                    <td>
                                        <a href="{{ route('admin.tournaments.show', $tournament) }}" class="font-weight-semibold text-body">
                                            {{ $tournament->name }}
                                        </a>
                                        @if ($tournament->isPaid())
                                            <span class="badge badge-warning text-dark ml-1">Berbayar: {{ $tournament->formattedFee() }}</span>
                                        @else
                                            <span class="badge badge-soft-success ml-1">Gratis</span>
                                        @endif
                                        <br>
                                        <small class="text-muted">
                                            {{ $tournament->prize_info ?: 'Trophy & Hadiah Utama' }}
                                        </small>
                                    </td>
                                    <td>{{ $tournament->game->name }}</td>
                                    <td>
                                        <div>Wave: {{ $tournament->start_date->format('d M Y') }}</div>
                                        @if ($tournament->playoff_date)
                                            <small class="text-primary d-block">Playoff: {{ $tournament->playoff_date->format('d M Y') }}</small>
                                        @endif
                                        <small class="text-muted">Tutup Daftar: {{ $tournament->registration_deadline->format('d M Y') }}</small>
                                    </td>
                                    <td>
                                        <span class="font-weight-semibold">{{ $tournament->approved_registrations_count }}</span> / {{ $tournament->max_teams }}
                                        <br><small class="text-muted">10 Wave &times; 10 Tim</small>
                                    </td>
                                    <td>
                                        <form action="{{ route('admin.tournaments.status', $tournament) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" class="form-control form-control-sm js-swal-status-select" data-current="{{ $tournament->status }}"
                                                    data-confirm-prefix="Ubah status turnamen {{ $tournament->name }} menjadi">
                                                @foreach (['draft' => 'Draft', 'open' => 'Open Registration', 'closed' => 'Closed Registration', 'ongoing' => 'Ongoing', 'completed' => 'Completed'] as $val => $label)
                                                    <option value="{{ $val }}" {{ $tournament->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </form>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.brackets.show', $tournament) }}" class="btn btn-sm btn-outline-primary mb-1">
                                            <i class="mdi mdi-tournament"></i> Lihat Bracket
                                        </a>
                                        @if ($tournament->matches_count > 0)
                                            <form action="{{ route('admin.tournaments.toggle-bracket', $tournament) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm {{ $tournament->is_bracket_published ? 'btn-success' : 'btn-outline-secondary' }}">
                                                    {{ $tournament->is_bracket_published ? 'Publik: ON' : 'Publik: OFF' }}
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.tournaments.show', $tournament) }}" class="btn btn-sm btn-info" title="Detail">
                                            <i class="feather-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.tournaments.edit', $tournament) }}" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="feather-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.tournaments.destroy', $tournament) }}" method="POST" class="d-inline"
                                              data-confirm="Yakin ingin menghapus turnamen ini? Seluruh pendaftaran dan bracket terkait ikut terhapus.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="feather-trash-2"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">Belum ada data turnamen.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $tournaments->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
