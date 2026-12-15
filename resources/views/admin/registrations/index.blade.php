@extends('admin.layouts.app')

@section('title', 'Pendaftaran Event')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Pendaftaran Event</h4>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.registrations.index') }}" class="form-row mb-3">
                    <div class="col-md-4 mb-2">
                        <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Cari nama event...">
                    </div>
                    <div class="col-md-3 mb-2">
                        <select name="status" class="form-control">
                            <option value="">-- Semua Status Event --</option>
                            @foreach (['draft' => 'Draft', 'open' => 'Open', 'closed' => 'Closed', 'ongoing' => 'Ongoing', 'completed' => 'Completed'] as $val => $label)
                                <option value="{{ $val }}" {{ $statusFilter === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-2">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="{{ route('admin.registrations.index') }}" class="btn btn-light ml-1">Reset</a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-centered table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Nama Event</th>
                                <th>Status Event</th>
                                <th>Biaya</th>
                                <th>Total Pendaftar</th>
                                <th>Menunggu / Disetujui</th>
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
                                        <a href="{{ route('admin.registrations.tournament', $tour) }}" class="font-weight-bold text-primary">
                                            {{ $tour->name }}
                                        </a>
                                        <small class="d-block text-muted">
                                            Mulai: {{ $tour->start_date ? $tour->start_date->format('d M Y') : '-' }}
                                        </small>
                                    </td>
                                    <td>
                                        <span class="badge badge-{{ $eventBadgeMap[$tour->status] ?? 'secondary' }} text-uppercase">
                                            {{ $tour->status }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($tour->isPaid())
                                            <span class="badge badge-dark">{{ $tour->formattedFee() }}</span>
                                        @else
                                            <span class="badge badge-soft-success">Gratis</span>
                                        @endif
                                    </td>
                                    <td class="font-weight-semibold">{{ $tour->registrations_count }} Tim</td>
                                    <td>
                                        <span class="badge badge-warning">{{ $tour->pending_count }} Pending</span>
                                        <span class="badge badge-success ml-1">{{ $tour->approved_count }} Approved</span>
                                    </td>
                                    <td class="text-right text-nowrap">
                                        <a href="{{ route('admin.registrations.tournament', $tour) }}" class="btn btn-sm btn-outline-primary">
                                            Lihat Tim Pendaftar
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">Belum ada event turnamen.</td>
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
