@extends('admin.layouts.app')

@section('title', 'Buat Tim Baru')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Buat Tim Baru</h4>
            <a href="{{ route('user.teams.index') }}" class="btn btn-light">Kembali</a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('user.teams.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        <label>Divisi Game</label>
                        <input type="text" class="form-control" value="{{ $defaultGame->name }} (Wajib {{ $defaultGame->team_size }} pemain/tim)" readonly>
                    </div>

                    <div class="form-group">
                        <label for="name">Nama Tim <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}" placeholder="Contoh: Garuda Esports ID" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="logo">Logo Tim (Opsional)</label>
                        <input type="file" name="logo" id="logo" class="form-control-file @error('logo') is-invalid @enderror" accept="image/*">
                        @error('logo') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="alert alert-info">
                        Anda otomatis menjadi <strong>Kapten Tim</strong>. Undang 4 pemain terdaftar lainnya sehingga total anggota aktif menjadi 5 pemain sebelum mendaftar event.
                    </div>

                    <button type="submit" class="btn btn-primary waves-effect waves-light">Simpan &amp; Buat Tim</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
