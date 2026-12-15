@extends('landing.layouts.app')

@section('title', 'Detail Tim: ' . $team->name . ' | Arena E-Sports')

@section('content')
    @include('landing.participant._nav', [
        'pageHeading' => $isCaptain ? 'Kelola Tim: ' . $team->name : 'Tim: ' . $team->name,
        'breadcrumbLabel' => $team->name,
    ])

    <section class="teams-section fix pb-5 position-relative">
        <div class="container pb-4">
            @include('landing.participant.teams._panel', [
                'team' => $team,
                'isCaptain' => $isCaptain,
                'isLocked' => $isLocked,
                'wonTitles' => $wonTitles,
            ])
        </div>
    </section>
@endsection
