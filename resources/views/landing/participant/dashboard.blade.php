@extends('landing.layouts.app')

@section('title', 'Dashboard Profil | Arena E-Sports')

@section('content')
    @include('landing.participant._nav', [
        'pageHeading' => 'Dashboard Profil',
        'breadcrumbLabel' => 'Dashboard',
    ])

    <section class="teams-section fix pb-5 position-relative">
        <div class="container pb-4">
            <!-- 3 Metrik Utama Ringkas -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="bg-white border rounded-4 p-4 h-100">
                        <span class="fs-13 text-clr d-block mb-1">Tim Aktif</span>
                        <h5 class="fw-bold text-black mb-1">{{ $participantStats['team_name'] }}</h5>
                        <span class="fs-13 theme-clr fw-semibold">
                            {{ $participantStats['member_count'] }} / 5 Pemain
                            @if ($isCaptain)
                                &bull; Kapten
                            @elseif ($activeTeam)
                                &bull; Anggota
                            @endif
                        </span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="bg-white border rounded-4 p-4 h-100">
                        <span class="fs-13 text-clr d-block mb-1">Jumlah Event Diikuti</span>
                        <h3 class="fw-bold text-black mb-1">{{ $participantStats['approved_events'] ?? $participantStats['total_events'] }}</h3>
                        <span class="fs-13 text-clr">
                            Terverifikasi (dari {{ $participantStats['total_events'] }} pendaftaran)
                        </span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="bg-white border rounded-4 p-4 h-100">
                        <span class="fs-13 text-clr d-block mb-1">Title Juara</span>
                        <h3 class="fw-bold theme-clr mb-1">{{ $participantStats['total_titles'] }}</h3>
                        <span class="fs-13 text-clr">Pencapaian Juara 1, 2, atau 3</span>
                    </div>
                </div>
            </div>

            @if ($pendingInvitations->isNotEmpty())
                <div class="bg-white border border-warning rounded-4 p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold text-black mb-0">Undangan Bergabung Tim ({{ $pendingInvitations->count() }})</h6>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tim</th>
                                    <th>Kapten</th>
                                    <th class="text-end">Konfirmasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pendingInvitations as $invite)
                                    <tr>
                                        <td class="fw-semibold text-black">{{ $invite->team->name }}</td>
                                        <td class="text-clr fs-13">{{ $invite->team->captain->name }} ({{ '@' . ($invite->team->captain->nickname ?? '-') }})</td>
                                        <td class="text-end">
                                            <form action="{{ route('user.teams.respond', $invite) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="action" value="accept">
                                                <button type="submit" class="btn btn-sm btn-success rounded-pill px-3">Terima</button>
                                            </form>
                                            <form action="{{ route('user.teams.respond', $invite) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="action" value="reject">
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Tolak</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <div class="row g-4">
                <!-- Jadwal Pertandingan -->
                <div class="col-lg-7">
                    <div class="bg-white border rounded-4 p-4 h-100">
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                            <h5 class="text-black fw-semibold mb-0">Jadwal Pertandingan</h5>
                            <a href="{{ route('user.tournaments.index') }}" class="fs-13 theme-clr fw-semibold">
                                Menu Turnamen &rarr;
                            </a>
                        </div>

                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Event</th>
                                        <th>Pertandingan</th>
                                        <th>Jadwal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($upcomingMatches as $match)
                                        <tr>
                                            <td class="fw-semibold text-black">{{ $match->tournament->name ?? '-' }}</td>
                                            <td>{{ $match->team1->name ?? 'TBD' }} <span class="text-clr">vs</span> {{ $match->team2->name ?? 'TBD' }}</td>
                                            <td class="fs-13 text-clr">{{ $match->scheduled_at ? $match->scheduled_at->format('d M Y, H:i') : '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-clr py-4">
                                                Belum ada jadwal pertandingan terdekat.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Title Juara & Riwayat Singkat -->
                <div class="col-lg-5">
                    <div class="bg-white border rounded-4 p-4 h-100">
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                            <h5 class="text-black fw-semibold mb-0">Title Juara</h5>
                            <a href="{{ route('user.profile.edit') }}#riwayat" class="fs-13 theme-clr fw-semibold">
                                Riwayat Lengkap &rarr;
                            </a>
                        </div>

                        @if ($earnedTitles->isNotEmpty())
                            <div class="d-flex flex-column gap-2">
                                @foreach ($earnedTitles as $title)
                                    <div class="d-flex justify-content-between align-items-center bg-gray-10 rounded-3 px-3 py-2">
                                        <div>
                                            <span class="fw-semibold text-black fs-14 d-block">{{ $title->title }}</span>
                                            <span class="fs-12 text-clr">Tim: {{ $title->team_name }}</span>
                                        </div>
                                        <span class="badge {{ $title->placement === 1 ? 'theme-bg text-white' : 'bg-dark text-white' }} rounded-pill fs-11">
                                            Juara {{ $title->placement }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-clr fs-14 mb-0 py-3">
                                Belum ada title Juara 1, 2, atau 3 yang diraih.
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
