@extends('admin.layouts.app')

@section('title', 'Tambah Artikel')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Tambah Artikel Baru</h4>
            <div class="page-title-right">
                <a href="{{ route('admin.articles.index') }}" class="btn btn-light">Kembali</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-9">
        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="title">Judul Artikel <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}" placeholder="Masukkan judul artikel" required>
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="content">Konten Artikel <span class="text-danger">*</span></label>
                        <textarea name="content" id="content" rows="8" class="form-control @error('content') is-invalid @enderror"
                                  placeholder="Tulis isi artikel atau pengumuman turnamen..." required>{{ old('content') }}</textarea>
                        @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="thumbnail">Gambar Thumbnail (Opsional)</label>
                        <input type="file" name="thumbnail" id="thumbnail" class="form-control-file @error('thumbnail') is-invalid @enderror" accept="image/*">
                        <small class="form-text text-muted">Format JPG/PNG/WEBP maksimal 2MB.</small>
                        @error('thumbnail') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group mb-4">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="is_published" name="is_published" value="1" {{ old('is_published', true) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="is_published">Publikasikan langsung ke Landing Page</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary waves-effect waves-light">Simpan Artikel</button>
                    <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary ml-2">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
