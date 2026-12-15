@extends('admin.layouts.app')

@section('title', 'Status Pendaftaran')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Status Pendaftaran Turnamen</h4>
            <a href="{{ route('history') }}" class="btn btn-outline-primary btn-sm">
                <i class="mdi mdi-medal mr-1"></i> Lihat Riwayat &amp; Title
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-centered table-striped mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>Event / Turnamen</th>
                        <th>Tim</th>
                        <th>Wave</th>
                        <th>Status Pendaftaran</th>
                        <th>Catatan Panitia</th>
                        <th>Tanggal Daftar</th>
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
                            <td>
                                <a href="{{ route('tournaments.show', $reg->tournament->id) }}" target="_blank" class="font-weight-semibold">
                                    {{ $reg->tournament->name }}
                                </a>
                                <br><small class="text-muted">Status Event: {{ strtoupper($reg->tournament->status) }}</small>
                            </td>
                            <td class="font-weight-semibold">{{ $reg->team->name }}</td>
                            <td>
                                @if ($reg->wave_number)
                                    <span class="badge badge-soft-info">Wave {{ $reg->wave_number }}</span>
                                @else
                                    <span class="text-muted">Auto</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-{{ $badgeMap[$reg->status] ?? 'secondary' }} text-uppercase">
                                    {{ $reg->status }}
                                </span>
                            </td>
                            <td>{{ $reg->admin_note ?: '-' }}</td>
                            <td>{{ $reg->created_at?->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada pendaftaran turnamen untuk tim Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $registrations->links() }}
        </div>
    </div>
</div>
@endsection
