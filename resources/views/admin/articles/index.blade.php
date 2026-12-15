@extends('admin.layouts.app')

@section('title', 'Manajemen Artikel')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0 font-size-18">Artikel, Role MLBB &amp; Sponsor Event</h4>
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
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                    <h4 class="card-title mb-2 mb-md-0">Daftar Konten &amp; Berita</h4>
                    <div class="btn-group btn-group-sm">
                        <a href="{{ route('admin.articles.index') }}" class="btn {{ empty($category) ? 'btn-primary' : 'btn-outline-secondary' }}">Semua</a>
                        <a href="{{ route('admin.articles.index', ['category' => 'news']) }}" class="btn {{ $category === 'news' ? 'btn-primary' : 'btn-outline-secondary' }}">Berita</a>
                        <a href="{{ route('admin.articles.index', ['category' => 'role']) }}" class="btn {{ $category === 'role' ? 'btn-primary' : 'btn-outline-secondary' }}">Role MLBB</a>
                        <a href="{{ route('admin.articles.index', ['category' => 'sponsor']) }}" class="btn {{ $category === 'sponsor' ? 'btn-primary' : 'btn-outline-secondary' }}">Sponsor Event</a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-centered table-striped mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th width="50">#</th>
                                <th>Kategori</th>
                                <th>Thumbnail</th>
                                <th>Judul &amp; Label</th>
                                <th>Penulis</th>
                                <th>Status</th>
                                <th>Tanggal Publikasi</th>
                                <th width="190">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $catMap = [
                                    'news' => ['label' => 'Berita', 'badge' => 'info'],
                                    'role' => ['label' => 'Role MLBB', 'badge' => 'primary'],
                                    'sponsor' => ['label' => 'Sponsor', 'badge' => 'warning'],
                                ];
                            @endphp
                            @forelse ($articles as $article)
                                @php
                                    $catMeta = $catMap[$article->category ?? 'news'] ?? $catMap['news'];
                                @endphp
                                <tr>
                                    <td>{{ $articles->firstItem() + $loop->index }}</td>
                                    <td>
                                        <span class="badge badge-{{ $catMeta['badge'] }}">{{ $catMeta['label'] }}</span>
                                    </td>
                                    <td>
                                        @if ($article->thumbnail)
                                            <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="Thumbnail" class="rounded" style="width: 60px; height: 40px; object-fit: cover;">
                                        @else
                                            <span class="badge badge-soft-secondary">Default</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="font-weight-semibold">{{ $article->title }}</div>
                                        @if ($article->badge_label)
                                            <small class="text-primary d-block">{{ $article->badge_label }}</small>
                                        @endif
                                        @if ($article->cta_text)
                                            <small class="text-muted">{{ \Illuminate\Support\Str::limit($article->cta_text, 48) }}</small>
                                        @else
                                            <small class="text-muted">{{ $article->slug }}</small>
                                        @endif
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
                                    <td class="text-nowrap">
                                        <a href="{{ route('admin.articles.show', $article) }}" class="btn btn-sm btn-info" title="Detail">
                                            <i class="feather-eye"></i> Show
                                        </a>
                                        <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-sm btn-warning" title="Edit">
                                            <i class="feather-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                <i class="feather-trash-2"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">Belum ada artikel yang tersimpan.</td>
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
