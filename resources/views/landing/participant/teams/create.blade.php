@extends('landing.layouts.app')

@section('title', 'Buat Tim Baru | Arena E-Sports')

@section('content')
    @include('landing.participant._nav', [
        'pageHeading' => 'Buat Tim Mobile Legends Baru',
        'breadcrumbLabel' => 'Buat Tim',
    ])

    <section class="teams-section fix pb-5 position-relative">
        <div class="container pb-4">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="details-common-box white-bg rounded-4">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                            <h5 class="text-black fw-semibold mb-0">Form Pembuatan Tim (Otomatis Menjadi Kapten)</h5>
                            <a href="{{ route('user.teams.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Kembali</a>
                        </div>

                        <form action="{{ route('user.teams.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-semibold text-black fs-14">Divisi Game</label>
                                <input type="text" class="form-control bg-gray-10" value="{{ $defaultGame->name }} (Wajib {{ $defaultGame->team_size }} pemain/tim)" readonly>
                            </div>

                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold text-black fs-14">Nama Tim <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name') }}" placeholder="Contoh: Garuda Esports ID" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="mb-4">
                                <label for="logo" class="form-label fw-semibold text-black fs-14">Logo Tim (Opsional, JPG/PNG/WEBP maks 2MB)</label>
                                <input type="file" name="logo" id="logo" class="form-control @error('logo') is-invalid @enderror" accept="image/*">
                                @error('logo') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            </div>

                            <div class="alert alert-info fs-14 mb-4">
                                <i class="fa-solid fa-crown me-1"></i>
                                Anda otomatis menjadi <strong>Kapten Tim</strong> dengan hak penuh untuk mengubah nama &amp; logo tim, menambah/mengeluarkan anggota hingga 5 pemain aktif, menyerahkan jabatan kapten, dan mendaftarkan tim ke event.
                            </div>

                            <button type="submit" class="theme-btn rounded-pill py-2 px-4 fs-14">
                                <i class="fa-solid fa-check me-1"></i> Simpan &amp; Buat Tim
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
