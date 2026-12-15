@extends('admin.layouts.app')

@section('title', 'Tim & Blacklist')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <div>
                <h4 class="mb-1 font-size-18">Tim &amp; Blacklist</h4>
                <small class="text-muted">Klik nama event untuk melihat keseluruhan tim pendaftar dan mengelola blacklist berbasis laporan aduan.</small>
            </div>
            <div class="page-title-right">
                <form action="{{ route('admin.teams.index') }}" method="GET" class="form-inline">
                    <input type="text" name="q" class="form-control form-control-sm mr-2" value="{{ $search }}" placeholder="Cari nama event...">
                    <button type="submit" class="btn btn-sm btn-primary">Cari</button>
                    @if ($search)
                        <a href="{{ route('admin.teams.index') }}" class="btn btn-sm btn-light ml-1">Reset</a>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-centered table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Nama Event</th>
                                <th>Jumlah Pendaftar</th>
                                <th>Status Event</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $eventBadgeMap = [
                                    'draft' => 'secondary',
                                    'open' => 'success',
                                    'closed' => 'warning',
                                    'ongoing' => 'primary',
                                    'completed' => 'dark',
                                ];
                            @endphp
                            @forelse ($tournaments as $tour)
                                <tr>
                                    <td>{{ $tournaments->firstItem() + $loop->index }}</td>
                                    <td>
                                        <a href="{{ route('admin.teams.tournament', $tour) }}" class="font-weight-bold text-primary">
                                            {{ $tour->name }}
                                        </a>
                                        <small class="d-block text-muted">
                                            Mulai: {{ $tour->start_date ? $tour->start_date->format('d M Y') : '-' }}
                                        </small>
                                    </td>
                                    <td>
                                        <span class="font-weight-semibold">{{ $tour->registrations_count }} Tim Pendaftar</span>
                                        @if ($tour->active_blacklists_count > 0)
                                            <span class="badge badge-danger ml-2">Ada Blacklist Event</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $eventBadgeMap[$tour->status] ?? 'secondary' }} text-uppercase">
                                            {{ $tour->status }}
                                        </span>
                                    </td>
                                    <td class="text-right text-nowrap">
                                        <a href="{{ route('admin.teams.tournament', $tour) }}" class="btn btn-sm btn-outline-primary">
                                            Lihat Tim Pendaftar
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Belum ada event turnamen.</td>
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
