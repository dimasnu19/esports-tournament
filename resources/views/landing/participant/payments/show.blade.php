@extends('landing.layouts.app')

@section('title', 'Pembayaran Pendaftaran | Arena E-Sports')
@section('page_heading', 'Pembayaran Pendaftaran')
@section('breadcrumb_label', $payment->invoice_code)

@section('content')
    @php
        $statusMeta = match ($payment->status) {
            'paid' => ['label' => 'Lunas', 'class' => 'bg-success text-white', 'icon' => 'fa-circle-check'],
            'pending' => ['label' => 'Menunggu Pembayaran', 'class' => 'bg-info text-dark', 'icon' => 'fa-clock'],
            'failed' => ['label' => 'Gagal / Dibatalkan', 'class' => 'bg-danger text-white', 'icon' => 'fa-circle-xmark'],
            'expired' => ['label' => 'Kedaluwarsa', 'class' => 'bg-secondary text-white', 'icon' => 'fa-hourglass-end'],
            default => ['label' => 'Belum Dibayar', 'class' => 'bg-warning text-dark', 'icon' => 'fa-receipt'],
        };
    @endphp

    <section class="teams-section fix pb-5 position-relative">
        <div class="container pb-4">
            <!-- Header Status Pembayaran -->
            <div class="bg-white border rounded-4 p-4 mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-gray-10 d-flex align-items-center justify-content-center"
                            style="width: 46px; height: 46px; flex-shrink: 0;">
                            <i class="fa-solid fa-shield-halved theme-clr fs-18"></i>
                        </div>
                        <div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <h6 class="fw-bold text-black mb-0">Pembayaran Biaya Pendaftaran Turnamen</h6>
                                @if ($payment->payment_gateway === 'midtrans_sandbox' || !config('services.midtrans.is_production'))
                                    <span class="badge bg-light text-dark border rounded-pill fs-11">Midtrans Sandbox</span>
                                @else
                                    <span class="badge bg-light text-dark border rounded-pill fs-11">Midtrans</span>
                                @endif
                            </div>
                            <p class="text-clr fs-13 mb-0">
                                Transaksi diproses secara aman melalui sistem pembayaran Midtrans.
                            </p>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <span class="text-clr fs-13">Status:</span>
                        <span class="badge {{ $statusMeta['class'] }} rounded-pill px-3 py-2 fs-12 fw-semibold">
                            <i class="fa-solid {{ $statusMeta['icon'] }} me-1"></i> {{ $statusMeta['label'] }}
                        </span>
                    </div>
                </div>
            </div>

            @if (!$isMidtransConfigured && $payment->status !== 'paid')
                <div class="alert alert-danger rounded-4 mb-4">
                    <strong>Konfigurasi Midtrans Belum Lengkap:</strong>
                    Silakan lengkapi <code>MIDTRANS_SERVER_KEY</code> dan <code>MIDTRANS_CLIENT_KEY</code> pada file <code>.env</code> terlebih dahulu.
                </div>
            @endif

            <div class="row g-4">
                <!-- Kolom Kiri: Ringkasan Tagihan -->
                <div class="col-lg-6">
                    <div class="bg-white border rounded-4 p-4 h-100">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3 pb-3 border-bottom">
                            <div>
                                <span class="fs-12 text-uppercase text-clr d-block mb-1">Nomor Invoice</span>
                                <h5 class="theme-clr fw-bold mb-0">{{ $payment->invoice_code }}</h5>
                            </div>
                            <a href="{{ route('user.tournaments.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                            </a>
                        </div>

                        <div class="bg-gray-10 rounded-3 p-3">
                            <table class="table table-sm table-borderless align-middle mb-0">
                                <tr>
                                    <th width="165" class="text-clr fw-normal py-2">Event Turnamen</th>
                                    <td class="fw-semibold text-black py-2">{{ $payment->tournament->name }}</td>
                                </tr>
                                <tr>
                                    <th class="text-clr fw-normal py-2">Tim Pendaftar</th>
                                    <td class="text-black py-2">{{ $payment->team->name }} &bull; Kapten: {{ $payment->team->captain->name }}</td>
                                </tr>
                                <tr>
                                    <th class="text-clr fw-normal py-2">Slot Wave</th>
                                    <td class="text-black py-2">{{ $payment->registration?->wave_number ? 'Wave ' . $payment->registration->wave_number : 'Penempatan Otomatis' }}</td>
                                </tr>
                                <tr>
                                    <th class="text-clr fw-normal py-2">Total Tagihan</th>
                                    <td class="fs-18 fw-bold text-black py-2">{{ $payment->formattedAmount() }}</td>
                                </tr>
                                <tr>
                                    <th class="text-clr fw-normal py-2">Metode Pembayaran</th>
                                    <td class="text-black py-2">{{ $payment->methodLabel() }}</td>
                                </tr>
                                @if ($payment->va_number)
                                    <tr>
                                        <th class="text-clr fw-normal py-2">Nomor VA / Kode Bayar</th>
                                        <td class="py-2"><code class="fs-14 fw-semibold">{{ $payment->va_number }}</code></td>
                                    </tr>
                                @endif
                                @if ($payment->sandbox_reference)
                                    <tr>
                                        <th class="text-clr fw-normal py-2">ID Transaksi</th>
                                        <td class="py-2"><code class="fs-13">{{ $payment->sandbox_reference }}</code></td>
                                    </tr>
                                @endif
                                @if ($payment->paid_at)
                                    <tr>
                                        <th class="text-clr fw-normal py-2">Waktu Pelunasan</th>
                                        <td class="text-success fw-semibold py-2">{{ $payment->paid_at->format('d M Y, H:i:s') }} WIB</td>
                                    </tr>
                                @elseif ($payment->expired_at)
                                    <tr>
                                        <th class="text-clr fw-normal py-2">Batas Pembayaran</th>
                                        <td class="text-black py-2">{{ $payment->expired_at->format('d M Y, H:i') }} WIB</td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Status Pelunasan / Checkout Midtrans -->
                <div class="col-lg-6">
                    @if ($payment->status === 'paid')
                        <div class="bg-white border rounded-4 p-4 h-100 d-flex flex-column justify-content-between">
                            <div class="text-center py-4 px-2">
                                <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3"
                                    style="width: 68px; height: 68px;">
                                    <i class="fa-solid fa-circle-check text-success fs-32"></i>
                                </div>
                                <h5 class="text-black fw-bold mb-2">Pembayaran Telah Dikonfirmasi</h5>
                                <p class="text-clr fs-14 mb-4">
                                    Tagihan pendaftaran tim <strong>{{ $payment->team->name }}</strong> pada turnamen
                                    <strong>{{ $payment->tournament->name }}</strong> telah lunas. Pendaftaran Anda sedang dalam antrean verifikasi panitia.
                                </p>

                                <div class="bg-gray-10 rounded-3 p-3 text-start mb-4">
                                    <div class="d-flex justify-content-between align-items-center py-1 fs-13">
                                        <span class="text-clr">Status Pendaftaran</span>
                                        <span class="fw-semibold text-black">
                                            {{ $payment->registration?->status === 'approved' ? 'Disetujui Panitia' : 'Menunggu Verifikasi Panitia' }}
                                        </span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center py-1 fs-13">
                                        <span class="text-clr">Metode</span>
                                        <span class="fw-semibold text-black">{{ $payment->methodLabel() }}</span>
                                    </div>
                                    @if ($payment->paid_at)
                                        <div class="d-flex justify-content-between align-items-center py-1 fs-13">
                                            <span class="text-clr">Tanggal Lunas</span>
                                            <span class="fw-semibold text-black">{{ $payment->paid_at->format('d M Y, H:i') }} WIB</span>
                                        </div>
                                    @endif
                                </div>

                                <a href="{{ route('user.tournaments.index') }}" class="theme-btn rounded-pill px-4 py-2 fs-14">
                                    Kembali ke Menu Turnamen
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="bg-white border rounded-4 p-4 h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="mb-3 pb-3 border-bottom">
                                    <span class="fs-12 text-uppercase text-clr d-block mb-1">Metode Pembayaran Online</span>
                                    <h5 class="text-black fw-bold mb-1">Selesaikan Pembayaran via Midtrans</h5>
                                    <p class="text-clr fs-14 mb-0">
                                        Mendukung QRIS, Virtual Account (BCA, BRI, BNI, Mandiri), e-Wallet (GoPay, ShopeePay), dan Kartu Kredit/Debit.
                                    </p>
                                </div>

                                @if ($isCaptain)
                                    @if ($payment->snap_token && !in_array($payment->status, ['failed', 'expired'], true))
                                        <div class="d-grid gap-2 mb-4">
                                            @if ($hasClientKey)
                                                <button type="button" id="midtrans-pay-btn"
                                                    class="theme-btn rounded-pill w-100 justify-content-center py-2 fs-15">
                                                    <i class="fa-solid fa-credit-card me-2"></i> Bayar Sekarang
                                                </button>
                                            @endif

                                            @if ($payment->snap_redirect_url)
                                                <a href="{{ $payment->snap_redirect_url }}" target="_blank" rel="noopener noreferrer"
                                                    class="btn {{ $hasClientKey ? 'btn-outline-secondary' : 'theme-btn' }} rounded-pill w-100 py-2 fs-14 fw-semibold">
                                                    <i class="fa-solid fa-arrow-up-right-from-square me-1"></i>
                                                    Buka Halaman Pembayaran di Tab Baru
                                                </a>
                                            @endif
                                        </div>
                                    @else
                                        <form action="{{ route('user.payments.checkout', $payment) }}" method="POST" class="mb-4">
                                            @csrf
                                            @if (in_array($payment->status, ['failed', 'expired'], true))
                                                <input type="hidden" name="force_new" value="1">
                                            @endif
                                            <button type="submit" class="theme-btn rounded-pill w-100 justify-content-center py-2 fs-15"
                                                {{ !$isMidtransConfigured ? 'disabled' : '' }}>
                                                <i class="fa-solid fa-credit-card me-2"></i>
                                                {{ in_array($payment->status, ['failed', 'expired'], true) ? 'Buat Sesi Pembayaran Baru' : 'Lanjutkan ke Pembayaran' }}
                                            </button>
                                        </form>
                                    @endif
                                @else
                                    <div class="bg-gray-10 rounded-3 p-3 mb-4">
                                        <p class="text-clr fs-14 mb-0">
                                            <i class="fa-solid fa-circle-info me-1"></i>
                                            Hanya kapten tim yang memiliki wewenang untuk memproses pembayaran pendaftaran.
                                        </p>
                                    </div>
                                @endif
                            </div>

                            @if ($isCaptain)
                                <div class="bg-gray-10 rounded-3 p-3">
                                    <div class="d-flex flex-column gap-2">
                                        <div>
                                            <h6 class="text-black fw-semibold mb-1 fs-14">Verifikasi Status Transaksi</h6>
                                            <p class="text-clr fs-13 mb-0">
                                                Sudah menyelesaikan pembayaran di jendela Midtrans? Klik tombol di bawah untuk memperbarui status tagihan.
                                            </p>
                                        </div>
                                        <form id="midtrans-sync-form" action="{{ route('user.payments.sync', $payment) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-dark rounded-pill w-100 fs-14 fw-semibold"
                                                {{ !$isMidtransConfigured ? 'disabled' : '' }}>
                                                <i class="fa-solid fa-rotate me-1"></i> Perbarui Status Pembayaran
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        </div>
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
