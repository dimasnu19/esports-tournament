@extends('admin.layouts.app')

@section('title', 'Manajemen Artikel')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Artikel &amp; Berita</h4>
            <div class="page-title-right">
                <a href="{{ route('admin.articles.create') }}" class="btn btn-primary waves-effect waves-light">
                    <i class="mdi mdi-plus mr-1"></i> Tambah Artikel
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-3">Daftar Artikel</h4>
                <div class="table-responsive">
                    <table class="table table-centered table-striped mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th width="60">#</th>
                                <th>Thumbnail</th>
                                <th>Judul</th>
                                <th>Penulis</th>
                                <th>Status</th>
                                <th>Tanggal Publikasi</th>
                                <th width="160">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($articles as $article)
                                <tr>
                                    <td>{{ $articles->firstItem() + $loop->index }}</td>
                                    <td>
                                        @if ($article->thumbnail)
                                            <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="Thumbnail" class="rounded" style="width: 60px; height: 40px; object-fit: cover;">
                                        @else
                                            <span class="badge badge-soft-secondary">Tidak ada</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="font-weight-semibold">{{ $article->title }}</div>
                                        <small class="text-muted">{{ $article->slug }}</small>
                                    </td>
                                    <td>{{ $article->author->name ?? '-' }}</td>
                                    <td>
                                        @if ($article->is_published)
                                            <span class="badge badge-success">Published</span>
                                        @else
                                            <span class="badge badge-secondary">Draft</span>
                                        @endif
                                    </td>
                                    <td>{{ $article->published_at ? $article->published_at->format('d M Y H:i') : '-' }}</td>
                                    <td>
                                        <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-sm btn-warning">
                                            <i class="feather-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="feather-trash-2"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">Belum ada artikel yang tersimpan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $articles->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
