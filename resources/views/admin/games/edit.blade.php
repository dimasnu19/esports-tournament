@extends('admin.layouts.app')

@section('title', 'Edit Game')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Edit Master Game</h4>
            <div class="page-title-right">
                <a href="{{ route('admin.games.index') }}" class="btn btn-light">Kembali</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.games.update', $game) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="name">Nama Game <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $game->name) }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="team_size">Jumlah Anggota Wajib per Tim (team_size) <span class="text-danger">*</span></label>
                        <input type="number" name="team_size" id="team_size" class="form-control @error('team_size') is-invalid @enderror"
                               value="{{ old('team_size', $game->team_size) }}" min="1" max="20" required>
                        @error('team_size') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="description">Deskripsi (Opsional)</label>
                        <textarea name="description" id="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $game->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group mb-4">
                        <label for="logo">Ganti Logo Game (Opsional)</label>
                        @if ($game->logo)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $game->logo) }}" alt="{{ $game->name }}" class="rounded" style="max-height: 80px;">
                            </div>
                        @endif
                        <input type="file" name="logo" id="logo" class="form-control-file @error('logo') is-invalid @enderror" accept="image/*">
                        @error('logo') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary waves-effect waves-light">Update Game</button>
                    <a href="{{ route('admin.games.index') }}" class="btn btn-secondary ml-2">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
