@extends('landing.layouts.app')

@section('title', 'Pembayaran Midtrans Sandbox | Arena E-Sports')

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
                    <span class="badge bg-warning text-dark me-2">MIDTRANS SANDBOX</span>
                    <strong>Payment Gateway Midtrans</strong> &mdash; Transaksi diproses melalui server Midtrans Sandbox menggunakan Snap.
                </div>
                <span class="badge {{ $statusBadge }} text-uppercase px-3 py-2 mt-2 mt-md-0">
                    STATUS: {{ $payment->status }}
                </span>
            </div>

            @if (!$isMidtransConfigured && $payment->status !== 'paid')
                <div class="alert alert-danger rounded-3 mb-4">
                    <strong>Konfigurasi Midtrans Belum Lengkap:</strong>
                    Silakan isi <code>MIDTRANS_SERVER_KEY</code> (dan <code>MIDTRANS_CLIENT_KEY</code> jika menggunakan Snap popup) pada file <code>.env</code> terlebih dahulu.
                </div>
            @endif

            <div class="row g-4">
                <!-- Kolom Kiri: Detail Invoice & Info Transaksi Midtrans -->
                <div class="col-lg-6">
                    <div class="details-common-box white-bg rounded-4 h-100">
                        <div class="d-flex justify-content-between align-items-start mb-3 pb-2 border-bottom">
                            <div>
                                <span class="fs-12 text-uppercase text-clr d-block">Nomor Invoice (Order ID)</span>
                                <h4 class="theme-clr fw-bold mb-0">{{ $payment->invoice_code }}</h4>
                            </div>
                            <a href="{{ route('user.tournaments.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                Kembali ke Turnamen
                            </a>
                        </div>

                        <div class="bg-gray-10 rounded-3 p-3 mb-3">
                            <table class="table table-sm table-borderless mb-0">
                                <tr>
                                    <th width="165" class="text-clr fw-normal">Event Turnamen</th>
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
                                    <th class="text-clr fw-normal">Metode Pembayaran</th>
                                    <td class="text-black">{{ $payment->methodLabel() }}</td>
                                </tr>
                                @if ($payment->va_number)
                                    <tr>
                                        <th class="text-clr fw-normal">Nomor VA / Kode Bayar</th>
                                        <td><code class="fs-14 fw-semibold">{{ $payment->va_number }}</code></td>
                                    </tr>
                                @endif
                                @if ($payment->sandbox_reference)
                                    <tr>
                                        <th class="text-clr fw-normal">ID Transaksi Midtrans</th>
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
                    </div>
                </div>

                <!-- Kolom Kanan: Checkout & Status Midtrans Snap -->
                <div class="col-lg-6">
                    @if ($payment->status === 'paid')
                        <div class="details-common-box white-bg rounded-4 border border-success h-100">
                            <div class="text-center py-3">
                                <i class="fa-solid fa-circle-check text-success fs-40 mb-2"></i>
                                <h4 class="text-success fw-bold mb-2">Pembayaran Lunas (Terverifikasi Midtrans)</h4>
                                <p class="text-clr fs-14 mb-3">
                                    Pembayaran untuk <strong>{{ $payment->team->name }}</strong> pada event <strong>{{ $payment->tournament->name }}</strong> telah dikonfirmasi oleh Midtrans.
                                    Panitia kini dapat menyetujui (<em>Approve</em>) pendaftaran tim Anda ke Wave pilihan.
                                </p>
                                <div class="d-flex flex-wrap justify-content-center gap-2 mb-3">
                                    <a href="{{ route('user.tournaments.index') }}" class="btn btn-success rounded-pill px-4">
                                        Kembali ke Menu Turnamen
                                    </a>
                                </div>
                            </div>

                            @if (!empty($payment->payload))
                                <hr>
                                <h6 class="fw-bold text-black mb-2">Log Transaksi Midtrans:</h6>
                                <pre class="bg-dark text-light p-3 rounded fs-12 mb-0" style="max-height: 220px; overflow: auto;">{{ json_encode($payment->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                            @endif
                        </div>
                    @else
                        <div class="details-common-box white-bg rounded-4 mb-4">
                            <span class="badge bg-primary mb-2">MIDTRANS SNAP CHECKOUT</span>
                            <h5 class="text-black fw-semibold mb-2">1. Proses Pembayaran via Midtrans</h5>
                            <p class="text-clr fs-14 mb-3">
                                Pilih metode pembayaran (QRIS, Virtual Account BCA/BRI/BNI/Mandiri, GoPay, ShopeePay, Kartu) langsung melalui halaman Midtrans Snap Sandbox.
                            </p>

                            @if ($isCaptain)
                                @if ($payment->snap_token && !in_array($payment->status, ['failed', 'expired'], true))
                                    <div class="d-grid gap-2">
                                        @if ($hasClientKey)
                                            <button type="button" id="midtrans-pay-btn"
                                                class="theme-btn rounded-pill w-100 justify-content-center py-2 fs-15">
                                                <i class="fa-solid fa-credit-card me-2"></i> Bayar Sekarang (Midtrans Snap)
                                            </button>
                                        @endif

                                        @if ($payment->snap_redirect_url)
                                            <a href="{{ $payment->snap_redirect_url }}" target="_blank" rel="noopener noreferrer"
                                                class="btn {{ $hasClientKey ? 'btn-outline-primary' : 'btn-primary' }} rounded-pill w-100 py-2 fw-semibold">
                                                <i class="fa-solid fa-arrow-up-right-from-square me-1"></i>
                                                Buka Halaman Pembayaran Midtrans
                                            </a>
                                        @endif
                                    </div>
                                @else
                                    <form action="{{ route('user.payments.checkout', $payment) }}" method="POST">
                                        @csrf
                                        @if (in_array($payment->status, ['failed', 'expired'], true))
                                            <input type="hidden" name="force_new" value="1">
                                        @endif
                                        <button type="submit" class="theme-btn rounded-pill w-100 justify-content-center py-2 fs-15"
                                            {{ !$isMidtransConfigured ? 'disabled' : '' }}>
                                            <i class="fa-solid fa-credit-card me-2"></i>
                                            {{ in_array($payment->status, ['failed', 'expired'], true) ? 'Buat Sesi Pembayaran Midtrans Baru' : 'Buat Sesi Pembayaran Midtrans' }}
                                        </button>
                                    </form>
                                @endif
                            @else
                                <p class="text-clr fs-14 mb-0">Hanya kapten tim yang dapat memproses pembayaran Midtrans.</p>
                            @endif
                        </div>

                        @if ($isCaptain)
                            <div class="details-common-box white-bg rounded-4 border border-info">
                                <span class="badge bg-info text-dark mb-2">SINKRONISASI STATUS MIDTRANS</span>
                                <h5 class="text-black fw-semibold mb-2">2. Cek Status Pembayaran Terbaru</h5>
                                <p class="text-clr fs-13 mb-3">
                                    Setelah menyelesaikan pembayaran pada jendela Midtrans (atau jika webhook belum masuk di localhost), klik tombol di bawah untuk mengambil status transaksi terbaru langsung dari API Midtrans.
                                </p>

                                <form id="midtrans-sync-form" action="{{ route('user.payments.sync', $payment) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-dark rounded-pill w-100 fw-semibold"
                                        {{ !$isMidtransConfigured ? 'disabled' : '' }}>
                                        <i class="fa-solid fa-rotate me-1"></i> Cek Status Pembayaran di Midtrans
                                    </button>
                                </form>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </section>

    @if ($isCaptain && $hasClientKey && $payment->snap_token && $payment->status !== 'paid')
        <script src="{{ $snapScriptUrl }}" data-client-key="{{ $clientKey }}"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const payButton = document.getElementById('midtrans-pay-btn');
                const syncForm = document.getElementById('midtrans-sync-form');
                if (!payButton || typeof window.snap === 'undefined') {
                    return;
                }

                payButton.addEventListener('click', function () {
                    window.snap.pay(@json($payment->snap_token), {
                        onSuccess: function () {
                            if (syncForm) syncForm.submit();
                        },
                        onPending: function () {
                            if (syncForm) syncForm.submit();
                        },
                        onError: function () {
                            if (syncForm) syncForm.submit();
                        },
                        onClose: function () {
                            // Pengguna menutup popup tanpa menyelesaikan pembayaran
                        }
                    });
                });
            });
        </script>
    @endif
@endsection
