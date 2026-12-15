@extends('landing.layouts.app')

@section('title', 'Detail Tim: ' . $team->name . ' | Arena E-Sports')
@section('page_heading', $isCaptain ? 'Kelola Tim: ' . $team->name : 'Tim: ' . $team->name)
@section('breadcrumb_label', $team->name)

@section('content')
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
