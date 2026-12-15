@extends('landing.layouts.app')

@section('title', 'Payment Gateway Simulator Sandbox | Arena E-Sports')

@section('content')
    @php
        $statusBadge = match ($payment->status) {
            'paid' => 'bg-success',
            'pending' => 'bg-info text-dark',
            'failed' => 'bg-danger',
            'expired' => 'bg-secondary',
            default => 'bg-warning text-dark',
        };
    @endphp

    @include('landing.participant._nav', [
        'pageHeading' => 'Pembayaran Pendaftaran Event',
        'breadcrumbLabel' => $payment->invoice_code,
    ])

    <section class="teams-section fix pb-5 position-relative">
        <div class="container pb-4">
            <div class="alert alert-dark rounded-3 d-flex flex-wrap justify-content-between align-items-center mb-4">
                <div>
                    <span class="badge bg-warning text-dark me-2">SANDBOX MODE</span>
                    <strong>Lingkungan Simulasi Payment Gateway</strong> &mdash; Tidak memotong saldo atau uang asli. Gunakan panel simulator untuk menguji status <code>PAID</code>, <code>FAILED</code>, atau <code>EXPIRED</code>.
                </div>
                <span class="badge {{ $statusBadge }} text-uppercase px-3 py-2 mt-2 mt-md-0">
                    STATUS: {{ $payment->status }}
                </span>
            </div>

            <div class="row g-4">
                <!-- Kolom Kiri: Invoice & Virtual Account / QRIS Sandbox -->
                <div class="col-lg-6">
                    <div class="details-common-box white-bg rounded-4 h-100">
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-2 border-bottom">
                            <div>
                                <span class="fs-12 text-uppercase text-clr d-block">Nomor Invoice</span>
                                <h4 class="theme-clr fw-bold mb-0">{{ $payment->invoice_code }}</h4>
                            </div>
                            <a href="{{ route('user.tournaments.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                Kembali ke Turnamen
                            </a>
                        </div>

                        <div class="bg-gray-10 rounded-3 p-3 mb-3">
                            <table class="table table-sm table-borderless mb-0">
                                <tr>
                                    <th width="160" class="text-clr fw-normal">Event Turnamen</th>
                                    <td class="fw-semibold text-black">{{ $payment->tournament->name }}</td>
                                </tr>
                                <tr>
                                    <th class="text-clr fw-normal">Tim Pendaftar</th>
                                    <td class="text-black">{{ $payment->team->name }} (Kapten: {{ $payment->team->captain->name }})</td>
                                </tr>
                                <tr>
                                    <th class="text-clr fw-normal">Slot Wave</th>
                                    <td class="text-black">{{ $payment->registration?->wave_number ? 'Wave ' . $payment->registration->wave_number : 'Auto Wave' }}</td>
                                </tr>
                                <tr>
                                    <th class="text-clr fw-normal">Total Tagihan</th>
                                    <td class="fs-20 fw-bold text-black">{{ $payment->formattedAmount() }}</td>
                                </tr>
                                <tr>
                                    <th class="text-clr fw-normal">Metode Dipilih</th>
                                    <td class="text-black">{{ $payment->methodLabel() }}</td>
                                </tr>
                                @if ($payment->sandbox_reference)
                                    <tr>
                                        <th class="text-clr fw-normal">Ref Transaksi</th>
                                        <td><code>{{ $payment->sandbox_reference }}</code></td>
                                    </tr>
                                @endif
                                @if ($payment->paid_at)
                                    <tr>
                                        <th class="text-clr fw-normal">Waktu Lunas</th>
                                        <td class="text-success fw-semibold">{{ $payment->paid_at->format('d M Y H:i:s') }}</td>
                                    </tr>
                                @elseif ($payment->expired_at)
                                    <tr>
                                        <th class="text-clr fw-normal">Batas Bayar</th>
                                        <td class="text-black">{{ $payment->expired_at->format('d M Y H:i') }}</td>
                                    </tr>
                                @endif
                            </table>
                        </div>

                        @if ($payment->va_number && $payment->status !== 'paid')
                            <div class="border rounded-3 p-3 text-center bg-gray-10">
                                @if ($payment->payment_method === 'qris')
                                    <span class="badge bg-info text-dark mb-2">SIMULASI QRIS SANDBOX</span>
                                    <div class="my-2 d-flex justify-content-center">
                                        <svg width="148" height="148" viewBox="0 0 148 148" xmlns="http://www.w3.org/2000/svg" class="border bg-white p-2 rounded">
                                            <rect width="148" height="148" fill="#ffffff"/>
                                            <rect x="8" y="8" width="36" height="36" fill="none" stroke="#111827" stroke-width="6"/>
                                            <rect x="18" y="18" width="16" height="16" fill="#111827"/>
                                            <rect x="104" y="8" width="36" height="36" fill="none" stroke="#111827" stroke-width="6"/>
                                            <rect x="114" y="18" width="16" height="16" fill="#111827"/>
                                            <rect x="8" y="104" width="36" height="36" fill="none" stroke="#111827" stroke-width="6"/>
                                            <rect x="18" y="114" width="16" height="16" fill="#111827"/>
                                            <rect x="56" y="12" width="10" height="10" fill="#111827"/>
                                            <rect x="72" y="12" width="12" height="10" fill="#111827"/>
                                            <rect x="56" y="30" width="18" height="10" fill="#111827"/>
                                            <rect x="82" y="28" width="10" height="16" fill="#111827"/>
                                            <rect x="12" y="58" width="14" height="12" fill="#111827"/>
                                            <rect x="34" y="58" width="16" height="10" fill="#111827"/>
                                            <rect x="58" y="54" width="28" height="28" fill="#f59e0b" rx="4"/>
                                            <rect x="94" y="58" width="18" height="12" fill="#111827"/>
                                            <rect x="120" y="58" width="16" height="16" fill="#111827"/>
                                            <rect x="12" y="78" width="22" height="12" fill="#111827"/>
                                            <rect x="44" y="86" width="14" height="10" fill="#111827"/>
                                            <rect x="96" y="84" width="12" height="18" fill="#111827"/>
                                            <rect x="116" y="86" width="20" height="12" fill="#111827"/>
                                            <rect x="58" y="102" width="12" height="16" fill="#111827"/>
                                            <rect x="78" y="102" width="20" height="10" fill="#111827"/>
                                            <rect x="106" y="110" width="16" height="14" fill="#111827"/>
                                            <rect x="58" y="126" width="32" height="12" fill="#111827"/>
                                            <rect x="124" y="124" width="14" height="14" fill="#111827"/>
                                        </svg>
                                    </div>
                                    <span class="fs-12 text-clr d-block">Payload QRIS: <code>{{ \Illuminate\Support\Str::limit($payment->va_number, 38) }}</code></span>
                                @else
                                    <span class="badge bg-primary mb-2">{{ strtoupper($payment->methodLabel()) }}</span>
                                    <div class="fs-24 fw-bold text-black mb-1" style="letter-spacing: 1px;">
                                        {{ $payment->va_number }}
                                    </div>
                                    <span class="fs-12 text-clr">Nomor Virtual Account / Kode Bayar Simulasi Sandbox</span>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Kolom Kanan: Pilih Metode & Panel Simulator Payment Gateway -->
                <div class="col-lg-6">
                    @if ($payment->status === 'paid')
                        <div class="details-common-box white-bg rounded-4 border border-success h-100">
                            <div class="text-center py-3">
                                <i class="fa-solid fa-circle-check text-success fs-40 mb-2"></i>
                                <h4 class="text-success fw-bold mb-2">Pembayaran Lunas (Terverifikasi Sandbox)</h4>
                                <p class="text-clr fs-14 mb-3">
                                    Pembayaran untuk <strong>{{ $payment->team->name }}</strong> pada event <strong>{{ $payment->tournament->name }}</strong> telah selesai.
                                    Panitia kini dapat menyetujui (<em>Approve</em>) pendaftaran tim Anda ke Wave pilihan.
                                </p>
                                <div class="d-flex flex-wrap justify-content-center gap-2 mb-3">
                                    <a href="{{ route('user.tournaments.index') }}" class="btn btn-success rounded-pill px-4">
                                        Kembali ke Menu Turnamen
                                    </a>
                                    @if ($isCaptain)
                                        <form action="{{ route('user.payments.simulate', $payment) }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="outcome" value="reset">
                                            <button type="submit" class="btn btn-outline-secondary rounded-pill px-3"
                                                    onclick="return confirm('Reset status pembayaran ini untuk uji ulang di Sandbox?')">
                                                Reset Uji Coba
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                            @if (!empty($payment->payload))
                                <hr>
                                <h6 class="fw-bold text-black mb-2">Log Webhook Callback Sandbox:</h6>
                                <pre class="bg-dark text-light p-3 rounded fs-12 mb-0" style="max-height: 220px; overflow: auto;">{{ json_encode($payment->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                            @endif
                        </div>
                    @else
                        <div class="details-common-box white-bg rounded-4 mb-4">
                            <h5 class="text-black fw-semibold mb-3">1. Pilih Metode Pembayaran Sandbox</h5>
                            @if ($isCaptain)
                                <form action="{{ route('user.payments.checkout', $payment) }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <select name="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                                            @foreach ($methods as $key => $meta)
                                                <option value="{{ $key }}" {{ ($payment->payment_method ?? 'qris') === $key ? 'selected' : '' }}>
                                                    {{ $meta['label'] }} ({{ $meta['fee_note'] }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('payment_method') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <button type="submit" class="theme-btn rounded-pill w-100 justify-content-center py-2 fs-14">
                                        <i class="fa-solid fa-qrcode me-1"></i>
                                        {{ $payment->va_number ? 'Perbarui Metode & Kode Bayar Sandbox' : 'Buat Kode Bayar Sandbox' }}
                                    </button>
                                </form>
                            @else
                                <p class="text-clr fs-14 mb-0">Hanya kapten tim yang dapat memilih metode dan menjalankan simulasi pembayaran.</p>
                            @endif
                        </div>

                        @if ($isCaptain)
                            <div class="details-common-box white-bg rounded-4 border border-warning">
                                <span class="badge bg-warning text-dark mb-2">SIMULATOR WEBHOOK PAYMENT GATEWAY</span>
                                <h5 class="text-black fw-semibold mb-2">2. Uji Respon Pembayaran Sandbox</h5>
                                <p class="text-clr fs-13 mb-3">
                                    Klik salah satu tombol di bawah untuk mensimulasikan callback dari server payment gateway ke aplikasi secara instan:
                                </p>

                                <div class="d-grid gap-2">
                                    <form action="{{ route('user.payments.simulate', $payment) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="outcome" value="paid">
                                        <button type="submit" class="btn btn-success rounded-pill w-100 fw-bold">
                                            <i class="fa-solid fa-circle-check me-1"></i> Simulasi Bayar Sukses (Settlement / PAID)
                                        </button>
                                    </form>

                                    <div class="row g-2">
                                        <div class="col-6">
                                            <form action="{{ route('user.payments.simulate', $payment) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="outcome" value="failed">
                                                <button type="submit" class="btn btn-outline-danger rounded-pill w-100 btn-sm">
                                                    Simulasi Gagal (Failed)
                                                </button>
                                            </form>
                                        </div>
                                        <div class="col-6">
                                            <form action="{{ route('user.payments.simulate', $payment) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="outcome" value="expired">
                                                <button type="submit" class="btn btn-outline-secondary rounded-pill w-100 btn-sm">
                                                    Simulasi Kedaluwarsa
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
