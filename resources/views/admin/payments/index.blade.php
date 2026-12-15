@extends('admin.layouts.app')

@section('title', 'Pembayaran')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Pembayaran Event Turnamen</h4>
            <div class="page-title-right">
                <a href="{{ route('admin.registrations.index') }}" class="btn btn-sm btn-outline-primary">
                    Menu Pendaftaran
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Ringkasan Pembayaran -->
<div class="row">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-uppercase font-size-12 text-muted mb-2">Total Pemasukan (Lunas)</h6>
                <span class="h4 text-success mb-0">Rp {{ number_format($summary['total_paid_amount'], 0, ',', '.') }}</span>
                <small class="text-muted d-block mt-1">Pembayaran terkonfirmasi</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-uppercase font-size-12 text-muted mb-2">Transaksi Lunas</h6>
                <span class="h4 mb-0">{{ $summary['paid_count'] }}</span>
                <small class="text-muted d-block mt-1">Siap diverifikasi panitia</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-uppercase font-size-12 text-muted mb-2">Menunggu Pembayaran</h6>
                <span class="h4 text-warning mb-0">{{ $summary['pending_count'] }}</span>
                <small class="text-muted d-block mt-1">Unpaid / Pending</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-uppercase font-size-12 text-muted mb-2">Gagal / Kedaluwarsa</h6>
                <span class="h4 text-danger mb-0">{{ $summary['failed_count'] }}</span>
                <small class="text-muted d-block mt-1">Failed / Expired</small>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.payments.index') }}" class="form-row mb-3">
            <div class="col-md-4 mb-2">
                <select name="tournament_id" class="form-control">
                    <option value="">-- Semua Event Berbayar --</option>
                    @foreach ($tournaments as $t)
                        <option value="{{ $t->id }}" {{ (string) $tournamentId === (string) $t->id ? 'selected' : '' }}>
                            {{ $t->name }} ({{ $t->formattedFee() }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 mb-2">
                <select name="status" class="form-control">
                    <option value="">-- Semua Status --</option>
                    @foreach (['unpaid' => 'Unpaid (Belum Bayar)', 'pending' => 'Pending (Menunggu)', 'paid' => 'Paid (Lunas)', 'failed' => 'Failed (Gagal)', 'expired' => 'Expired (Kedaluwarsa)'] as $val => $lbl)
                        <option value="{{ $val }}" {{ $status === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 mb-2">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('admin.payments.index') }}" class="btn btn-light ml-1">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-centered table-striped mb-0">
                <thead class="thead-light">
                    <tr>
                        <th>Invoice &amp; ID Transaksi</th>
                        <th>Event &amp; Tim</th>
                        <th>Metode</th>
                        <th>Nominal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $statusBadge = [
                            'paid' => ['class' => 'success', 'label' => 'Lunas (Paid)'],
                            'pending' => ['class' => 'info', 'label' => 'Menunggu (Pending)'],
                            'unpaid' => ['class' => 'warning', 'label' => 'Belum Bayar (Unpaid)'],
                            'failed' => ['class' => 'danger', 'label' => 'Gagal (Failed)'],
                            'expired' => ['class' => 'secondary', 'label' => 'Kedaluwarsa (Expired)'],
                        ];
                    @endphp
                    @forelse ($payments as $pay)
                        @php
                            $st = $statusBadge[$pay->status] ?? ['class' => 'secondary', 'label' => strtoupper($pay->status)];
                        @endphp
                        <tr>
                            <td>
                                <span class="font-weight-bold text-primary">{{ $pay->invoice_code }}</span>
                                <small class="d-block text-muted">
                                    Trx ID: {{ $pay->sandbox_reference ?: '-' }}
                                </small>
                                @if ($pay->paid_at)
                                    <small class="text-success d-block">Lunas: {{ $pay->paid_at->format('d M Y H:i') }}</small>
                                @endif
                            </td>
                            <td>
                                <div class="font-weight-semibold">{{ $pay->tournament->name }}</div>
                                <small class="text-muted">
                                    Tim: <strong>{{ $pay->team->name }}</strong> ({{ $pay->team->captain->name }})
                                </small>
                            </td>
                            <td>
                                <div>{{ $pay->methodLabel() }}</div>
                                @if ($pay->va_number)
                                    <small class="text-muted">VA/Kode: {{ \Illuminate\Support\Str::limit($pay->va_number, 20) }}</small>
                                @endif
                            </td>
                            <td class="font-weight-bold">{{ $pay->formattedAmount() }}</td>
                            <td>
                                <span class="badge badge-{{ $st['class'] }} px-2 py-1">
                                    {{ $st['label'] }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Belum ada transaksi pembayaran event berbayar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $payments->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>
@endsection
