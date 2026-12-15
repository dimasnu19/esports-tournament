@extends('admin.layouts.app')

@section('title', 'Edit Turnamen')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Edit Turnamen</h4>
            <div class="page-title-right">
                <a href="{{ route('admin.tournaments.index') }}" class="btn btn-light">Kembali</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-9">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.tournaments.update', $tournament) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">Nama Turnamen <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $tournament->name) }}" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Game</label>
                                <input type="hidden" name="game_id" value="{{ $defaultGame->id }}">
                                <input type="text" class="form-control" value="{{ $defaultGame->name }} ({{ $defaultGame->team_size }} pemain/tim)" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="registration_deadline">Batas Pendaftaran <span class="text-danger">*</span></label>
                                <input type="date" name="registration_deadline" id="registration_deadline" class="form-control @error('registration_deadline') is-invalid @enderror"
                                       value="{{ old('registration_deadline', $tournament->registration_deadline->format('Y-m-d')) }}" required>
                                @error('registration_deadline') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="start_date">Tanggal Mulai Wave <span class="text-danger">*</span></label>
                                <input type="date" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror"
                                       value="{{ old('start_date', $tournament->start_date->format('Y-m-d')) }}" required>
                                @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="playoff_date">Tanggal Playoff (Jeda 1 Hari)</label>
                                <input type="date" name="playoff_date" id="playoff_date" class="form-control @error('playoff_date') is-invalid @enderror"
                                       value="{{ old('playoff_date', $tournament->playoff_date?->format('Y-m-d')) }}">
                                @error('playoff_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="min_teams">Minimal Tim <span class="text-danger">*</span></label>
                                <input type="number" name="min_teams" id="min_teams" class="form-control @error('min_teams') is-invalid @enderror"
                                       value="{{ old('min_teams', $tournament->min_teams) }}" min="4" required>
                                @error('min_teams') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="max_teams">Maksimal Tim <span class="text-danger">*</span></label>
                                <input type="number" name="max_teams" id="max_teams" class="form-control @error('max_teams') is-invalid @enderror"
                                       value="{{ old('max_teams', $tournament->max_teams) }}" min="4" required>
                                @error('max_teams') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="status">Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                    @foreach (['draft' => 'Draft', 'open' => 'Open Registration', 'closed' => 'Closed Registration', 'ongoing' => 'Ongoing', 'completed' => 'Completed'] as $val => $label)
                                        <option value="{{ $val }}" {{ old('status', $tournament->status) === $val ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="prize_info">Informasi Hadiah (Opsional)</label>
                        <input type="text" name="prize_info" id="prize_info" class="form-control @error('prize_info') is-invalid @enderror"
                               value="{{ old('prize_info', $tournament->prize_info) }}">
                        @error('prize_info') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="description">Deskripsi &amp; Peraturan</label>
                        <textarea name="description" id="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $tournament->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary waves-effect waves-light">Update Turnamen</button>
                    <a href="{{ route('admin.tournaments.index') }}" class="btn btn-secondary ml-2">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
