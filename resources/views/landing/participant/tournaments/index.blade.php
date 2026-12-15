@extends('landing.layouts.app')

@section('title', 'Turnamen | Arena E-Sports')

@section('content')
    @include('landing.participant._nav', [
        'pageHeading' => 'Turnamen Diikuti & Jadwal Berlangsung',
        'breadcrumbLabel' => 'Turnamen',
    ])

    <section class="teams-section fix pb-5 position-relative">
        <div class="container pb-4">
            <div class="bg-white border rounded-4 p-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 pb-2 border-bottom">
                    <div>
                        <h5 class="text-black fw-semibold mb-0">Turnamen yang Diikuti &amp; Sedang Berlangsung</h5>
                        <span class="fs-13 text-clr">Daftar event yang diikuti beserta status pendaftaran dan jadwal pertandingan tim Anda</span>
                    </div>
                    <a href="{{ route('tournaments') }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                        Lihat Halaman Event
                    </a>
                </div>

                @if ($myRegistrations->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Event Turnamen</th>
                                    <th>Wave</th>
                                    <th>Status Daftar</th>
                                    <th>Jadwal Mulai</th>
                                    <th class="text-end">Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $regBadgeMap = [
                                        'pending' => 'bg-warning text-dark',
                                        'approved' => 'bg-success',
                                        'rejected' => 'bg-danger',
                                        'disqualified' => 'bg-dark',
                                    ];
                                @endphp
                                @foreach ($myRegistrations as $reg)
                                    <tr>
                                        <td>
                                            <a href="{{ route('tournaments.show', $reg->tournament->id) }}" class="fw-semibold text-black link-effect">
                                                {{ $reg->tournament->name }}
                                            </a>
                                            <span class="fs-12 text-clr d-block">
                                                Status Event: {{ strtoupper($reg->tournament->status) }}
                                                @if ($reg->admin_note) &bull; {{ \Illuminate\Support\Str::limit($reg->admin_note, 60) }} @endif
                                            </span>
                                        </td>
                                        <td class="fs-13">
                                            {{ $reg->wave_number ? 'Wave ' . $reg->wave_number : 'Auto' }}
                                        </td>
                                        <td>
                                            <span class="badge {{ $regBadgeMap[$reg->status] ?? 'bg-secondary' }} rounded-pill text-uppercase fs-11">
                                                {{ $reg->status }}
                                            </span>
                                        </td>
                                        <td class="fs-13 text-clr">
                                            {{ $reg->tournament->start_date ? $reg->tournament->start_date->format('d M Y') : '-' }}
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('tournaments.show', $reg->tournament->id) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                                                Bracket
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-clr fs-14 mb-0 py-4 text-center">
                        Belum ada turnamen yang diikuti tim Anda saat ini.
                    </p>
                @endif

                @if ($activeMatches->isNotEmpty())
                    <div class="mt-4 pt-3 border-top">
                        <h6 class="fw-semibold text-black mb-3">Jadwal Pertandingan Turnamen Berlangsung</h6>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Event</th>
                                        <th>Tahap</th>
                                        <th>Pertandingan</th>
                                        <th>Skor</th>
                                        <th>Jadwal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($activeMatches as $am)
                                        <tr>
                                            <td class="fw-semibold text-black">{{ $am->tournament->name ?? '-' }}</td>
                                            <td class="fs-12 text-clr">
                                                {{ $am->wave_number ? 'Wave ' . $am->wave_number : 'Playoff R' . $am->round }}
                                                (BO{{ $am->best_of ?? 1 }})
                                            </td>
                                            <td class="fs-13">
                                                {{ $am->team1->name ?? 'TBD' }} <span class="text-clr">vs</span> {{ $am->team2->name ?? 'BYE' }}
                                            </td>
                                            <td class="fw-bold theme-clr fs-13">{{ $am->score1 ?? '-' }} : {{ $am->score2 ?? '-' }}</td>
                                            <td class="fs-12 text-clr">{{ $am->scheduled_at ? $am->scheduled_at->format('d M Y, H:i') : 'Menunggu Jadwal' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
