@extends('admin.layouts.app')

@section('title', 'Tambah Artikel')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Tambah Artikel / Konten Baru</h4>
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
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="title">Judul Artikel / Banner <span class="text-danger">*</span></label>
                                <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
                                       value="{{ old('title') }}" placeholder="Masukkan judul artikel, role MLBB, atau sponsor" required>
                                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="category">Kategori Konten</label>
                                <select name="category" id="category" class="form-control @error('category') is-invalid @enderror">
                                    <option value="news" {{ old('category', 'news') === 'news' ? 'selected' : '' }}>Artikel &amp; Berita</option>
                                    <option value="role" {{ old('category') === 'role' ? 'selected' : '' }}>Role MLBB</option>
                                    <option value="sponsor" {{ old('category') === 'sponsor' ? 'selected' : '' }}>Sponsor Event</option>
                                </select>
                                @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="badge_label">Badge / Label Singkat (Opsional)</label>
                                <input type="text" name="badge_label" id="badge_label" class="form-control @error('badge_label') is-invalid @enderror"
                                       value="{{ old('badge_label') }}" placeholder="Contoh: DANA x Warkopoli">
                                @error('badge_label') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="cta_text">Subjudul / Teks CTA (Opsional)</label>
                                <input type="text" name="cta_text" id="cta_text" class="form-control @error('cta_text') is-invalid @enderror"
                                       value="{{ old('cta_text') }}" placeholder="Contoh: Daftar & Bayar Praktis">
                                @error('cta_text') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="external_url">URL Kunjungi Sponsor (Opsional)</label>
                                <input type="url" name="external_url" id="external_url" class="form-control @error('external_url') is-invalid @enderror"
                                       value="{{ old('external_url') }}" placeholder="https://contoh.com">
                                @error('external_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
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
