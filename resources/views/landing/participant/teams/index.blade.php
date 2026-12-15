@extends('landing.layouts.app')

@section('title', 'Kelola Tim | Arena E-Sports')

@section('content')
    @include('landing.participant._nav', [
        'pageHeading' => $isCaptain ? 'Kelola Tim (Kapten)' : 'Tim Saya',
        'breadcrumbLabel' => 'Kelola Tim',
    ])

    <section class="teams-section fix pb-5 position-relative">
        <div class="container pb-4">
            @if ($pendingInvitations->isNotEmpty())
                <div class="bg-white border border-warning rounded-4 p-4 mb-4">
                    <h6 class="text-black fw-semibold mb-3">Undangan Bergabung Tim</h6>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Tim</th>
                                    <th>Kapten</th>
                                    <th class="text-end">Konfirmasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pendingInvitations as $invite)
                                    <tr>
                                        <td class="fw-semibold text-black">{{ $invite->team->name }}</td>
                                        <td class="fs-13 text-clr">{{ $invite->team->captain->name }} ({{ '@' . ($invite->team->captain->nickname ?? '-') }})</td>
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

            @if ($activeTeam)
                @include('landing.participant.teams._panel', [
                    'team' => $activeTeam,
                    'isCaptain' => $isCaptain,
                    'isLocked' => $isLocked,
                    'wonTitles' => $wonTitles,
                ])
            @else
                <div class="bg-white border rounded-4 p-5 text-center">
                    <h5 class="text-black fw-semibold mb-2">Anda Belum Tergabung dalam Tim</h5>
                    <p class="text-clr fs-14 mb-4">Buat tim baru sebagai Kapten Tim (5 pemain) untuk mendaftar event Mobile Legends.</p>
                    <a href="{{ route('user.teams.create') }}" class="theme-btn rounded-pill py-2 px-4 fs-14">
                        Buat Tim Baru
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection
