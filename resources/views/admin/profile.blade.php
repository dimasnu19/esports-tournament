@extends('admin.layouts.app')

@section('title', 'Profil Admin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Pengaturan Profil Admin</h4>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-light">Kembali ke Dashboard</a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="d-flex align-items-center mb-4">
                        <img src="{{ $admin->avatarUrl() ?? asset('images/admin-avatar.jpg') }}"
                             alt="{{ $admin->name }}"
                             class="rounded-circle mr-3 border"
                             style="width: 72px; height: 72px; object-fit: cover;">
                        <div class="flex-fill">
                            <label for="avatar" class="mb-1 d-block font-weight-semibold">Foto Profil (Opsional)</label>
                            <input type="file" name="avatar" id="avatar" class="form-control-file @error('avatar') is-invalid @enderror" accept="image/*">
                            <small class="text-muted">Format JPG/PNG/WEBP maksimal 2MB.</small>
                            @error('avatar') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            @if ($admin->avatar)
                                <div class="custom-control custom-checkbox mt-1">
                                    <input type="checkbox" class="custom-control-input" id="remove_avatar" name="remove_avatar" value="1">
                                    <label class="custom-control-label small text-muted" for="remove_avatar">Hapus foto profil saat ini</label>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $admin->name) }}" placeholder="Masukkan nama admin" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nickname">Nickname / Username <span class="text-danger">*</span></label>
                                <input type="text" name="nickname" id="nickname" class="form-control @error('nickname') is-invalid @enderror"
                                       value="{{ old('nickname', $admin->nickname) }}" placeholder="Contoh: admin_panitia" required>
                                @error('nickname') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Akun <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $admin->email) }}" placeholder="admin@esports.test" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <hr>
                    <h6 class="text-muted mb-3">Ubah Password (Opsional)</h6>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="password">Password Baru</label>
                                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Kosongkan jika tidak mengubah password">
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="password_confirmation">Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                                       placeholder="Ulangi password baru">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary waves-effect waves-light">Simpan Profil Admin</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
